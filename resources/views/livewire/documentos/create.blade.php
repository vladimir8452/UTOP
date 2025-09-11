<?php

use Livewire\Volt\Component;
use App\Models\Documento;
use App\Models\Funcionario;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use Mary\Traits\Toast;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    use WithFileUploads, WithMediaSync, Toast;

    public string $funcionario_id = '';
    public array $funcionarioOptions = [];
    public bool $isUsuario = false;

    // Archivos temporales
    public array $foto_perfil_files = [];
    public array $memorandum_destino_files = [];
    public array $formulario_av04_files = [];
    public array $ubicacion_domicilio_files = [];

    // Librerías (metadatos de cada imagen)
    public Collection $foto_perfil_library;
    public Collection $memorandum_destino_library;
    public Collection $formulario_av04_library;
    public Collection $ubicacion_domicilio_library;

    public function mount(): void
    {
        // Detect if logged user is Usuario
        $this->isUsuario = Auth::user()?->isUsuario() ?? false;
        // Auto-select funcionario for Usuario role
        if ($this->isUsuario) {
            $this->funcionario_id = Auth::user()->funcionario_id;
        }

        $this->funcionarioOptions = Funcionario::where('estado_funcionario', 'ACTIVO')
            ->orderBy('primer_nombre')
            ->orderBy('primer_apellido')
            ->get()
            ->map(fn($f) => [
                'id' => $f->id,
                'name' => $f->nombre_completo . ' - ' . $f->numero_carnet,
                'avatar' => $f->foto_perfil ? Storage::url($f->foto_perfil) : null
            ])
            ->toArray();

        // Inicializar librerías vacías
        $this->foto_perfil_library = new Collection();
        $this->memorandum_destino_library = new Collection();
        $this->formulario_av04_library = new Collection();
        $this->ubicacion_domicilio_library = new Collection();
    }

    /**
     * Filtrar opciones de funcionarios según el término de búsqueda.
     */
    public function search(string $term): void
    {
        $term = trim($term);
        $this->funcionarioOptions = Funcionario::where('estado_funcionario', 'ACTIVO')
            ->when($term, fn($q) => $q->where(function ($sub) use ($term) {
                $sub->where('primer_nombre', 'like', "%{$term}%")
                    ->orWhere('primer_apellido', 'like', "%{$term}%")
                    ->orWhere('numero_carnet', 'like', "%{$term}%");
            }))
            ->orderBy('primer_nombre')
            ->orderBy('primer_apellido')
            ->get()
            ->map(fn($f) => [
                'id' => $f->id,
                'name' => $f->nombre_completo . ' - ' . $f->numero_carnet,
                'avatar' => $f->foto_perfil ? Storage::url($f->foto_perfil) : null
            ])
            ->toArray();
    }


    public function rules(): array
    {
        return [
            'funcionario_id' => 'required|exists:funcionarios,id',
            'foto_perfil_files' => 'array|max:1',
            'foto_perfil_files.*' => 'image|max:5120',
            'memorandum_destino_files' => 'array|max:1',
            'memorandum_destino_files.*' => 'image|max:5120',
            'formulario_av04_files' => 'array|max:1',
            'formulario_av04_files.*' => 'image|max:5120',
            'ubicacion_domicilio_files' => 'array|max:1',
            'ubicacion_domicilio_files.*' => 'image|max:5120',
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Verificar límite total de archivos por funcionario
        $total = count($this->foto_perfil_files)
            + count($this->memorandum_destino_files)
            + count($this->formulario_av04_files)
            + count($this->ubicacion_domicilio_files);
        if ($total > 4) {
            $this->addError('','Solo puedes subir un máximo de 4 archivos en total.');
            return;
        }

        $id = $this->funcionario_id;

        // Subir cada imagen y sincronizar
        $this->saveDocumento($id, 'foto_perfil', 'Foto de perfil');
        $this->saveDocumento($id, 'memorandum_destino', 'Memorándum de destino');
        $this->saveDocumento($id, 'formulario_av04', 'Formulario AV04');
        $this->saveDocumento($id, 'ubicacion_domicilio', 'Ubicación de domicilio');

        $this->success('Las 4 fotos se subieron correctamente.', position: 'toast-bottom');
        $this->redirectRoute('documentos.index');
    }

    private function saveDocumento($funcionario_id, $field, $tipo)
    {
        // Obtener archivos temporales para este campo
        $files = $this->{$field . '_files'};
        if (!empty($files)) {
            foreach ($files as $file) {
                // Almacenar cada archivo en storage/public/documentos/{id_funcionario}
                $path = $file->store("documentos/{$funcionario_id}", 'public');
                // Crear registro en la base de datos
                Documento::create([
                    'funcionario_id' => $funcionario_id,
                    'tipo_documento' => $tipo,
                    'ruta' => $path,
                    'aprobado' => false,
                ]);
            }
        }
    }
};
?>

<div>
    <x-header title="Subir Documentos del Funcionario" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/documentos" icon="o-arrow-left" />
        </x-slot:actions>
    </x-header>

    <x-form wire:submit="save">
        <x-card title="Datos del Documento" shadow separator>
            <div class="grid grid-cols-1 gap-6">

                <!-- Funcionario -->
                <x-choices
                    label="Funcionario"
                    wire:model="funcionario_id"
                    wire:search="search"
                    :options="$funcionarioOptions"
                    option-value="id"
                    option-label="name"
                    option-avatar="avatar"
                    placeholder="Seleccione un funcionario..."
                    searchable
                    single
                    required
                    :disabled="$isUsuario"
                />

                <!-- Available uploads count and field status -->
                <div class="mb-4 p-4 bg-gray-100 rounded">
                    <p class="font-semibold">Archivos disponibles para subir: {{ 4 - (count($foto_perfil_files)
                        + count($memorandum_destino_files)
                        + count($formulario_av04_files)
                        + count($ubicacion_domicilio_files)) }} de 4</p>
                    <ul class="list-disc list-inside text-sm mt-2">
                        <li>Foto de perfil: {{ count($foto_perfil_files) ? 'Seleccionado' : 'Sin seleccionar' }}</li>
                        <li>Memorándum de destino: {{ count($memorandum_destino_files) ? 'Seleccionado' : 'Sin seleccionar' }}</li>
                        <li>Formulario AV04: {{ count($formulario_av04_files) ? 'Seleccionado' : 'Sin seleccionar' }}</li>
                        <li>Ubicación de domicilio: {{ count($ubicacion_domicilio_files) ? 'Seleccionado' : 'Sin seleccionar' }}</li>
                    </ul>
                </div>

                <!-- Foto de perfil -->
                <x-image-library
                    wire:model="foto_perfil_files"
                    wire:library="foto_perfil_library"
                    :preview="$foto_perfil_library"
                    label="Foto de perfil"
                    hint="Máx 5MB"
                    change-text="Cambiar"
                    remove-text="Eliminar"
                    add-files-text="Subir foto"
                />

                <!-- Memorándum de destino -->
                <x-image-library
                    wire:model="memorandum_destino_files"
                    wire:library="memorandum_destino_library"
                    :preview="$memorandum_destino_library"
                    label="Memorándum de destino"
                    hint="Máx 5MB"
                />

                <!-- Formulario AV04 -->
                <x-image-library
                    wire:model="formulario_av04_files"
                    wire:library="formulario_av04_library"
                    :preview="$formulario_av04_library"
                    label="Formulario AV04"
                    hint="Máx 5MB"
                />

                <!-- Ubicación de domicilio -->
                <x-image-library
                    wire:model="ubicacion_domicilio_files"
                    wire:library="ubicacion_domicilio_library"
                    :preview="$ubicacion_domicilio_library"
                    label="Ubicación de domicilio"
                    hint="Máx 5MB"
                    max-files="1"
                />
            </div>

            <x-slot:actions>
                <x-button label="Cancelar" link="/documentos" />
                <x-button
                    label="Subir"
                    type="submit"
                    class="btn-primary"
                    icon="o-arrow-up-tray"
                    :disabled="(
                        count($foto_perfil_files)
                        + count($memorandum_destino_files)
                        + count($formulario_av04_files)
                        + count($ubicacion_domicilio_files)
                    ) < 1"
                />
            </x-slot:actions>
        </x-card>
    </x-form>
</div>
