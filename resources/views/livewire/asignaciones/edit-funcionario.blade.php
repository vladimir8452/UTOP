<?php

use Livewire\Volt\Component;
use App\Models\Funcionario;
use App\Models\Cargo;
use App\Models\FuncionarioCargo;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Funcionario $funcionario;
    public Cargo $cargo;
    public FuncionarioCargo $asignacion;
    public string $cargo_id = '';
    public string $tipo_area = '';

    public function rules(): array
    {
        return [
            'cargo_id' => 'required|exists:cargos,id',
            'tipo_area' => 'nullable|string|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'cargo_id.required' => 'Debe seleccionar un cargo.',
            'cargo_id.exists' => 'El cargo seleccionado no existe.'
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Verificar que no exista ya la asignación (excepto la actual)
        $existeAsignacion = FuncionarioCargo::where('funcionario_id', $this->funcionario->id)
            ->where('cargo_id', $this->cargo_id)
            ->where('id', '!=', $this->asignacion->id)
            ->exists();

        if ($existeAsignacion) {
            $this->error('El funcionario ya está asignado a este cargo.', position: 'toast-bottom');
            return;
        }

        $this->asignacion->update([
            'cargo_id' => $this->cargo_id,
            'tipo_area' => $this->tipo_area ?: null
        ]);

        $cargoNuevo = Cargo::find($this->cargo_id);

        $this->success("Asignación actualizada correctamente. Cargo: '{$cargoNuevo->nombre_cargo}'.", position: 'toast-bottom');
        $this->redirect("/funcionarios/{$this->funcionario->id}/show");
    }

    public function getCargos()
    {
        // Obtener todos los cargos excepto los ya asignados a este funcionario (excepto el actual)
        $cargosAsignados = $this->funcionario->cargos()
            ->where('cargos.id', '!=', $this->cargo->id)
            ->pluck('cargos.id');
        
        return Cargo::whereNotIn('id', $cargosAsignados)
            ->orderBy('nombre_cargo')
            ->get();
    }

    public function mount(Funcionario $funcionario, Cargo $cargo): void
    {
        $this->funcionario = $funcionario;
        $this->cargo = $cargo;
        
        // Buscar la asignación específica
        $this->asignacion = FuncionarioCargo::where('funcionario_id', $this->funcionario->id)
            ->where('cargo_id', $this->cargo->id)
            ->firstOrFail();
            
        $this->cargo_id = (string) $this->cargo->id;
        $this->tipo_area = $this->asignacion->tipo_area ?? '';
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Editar Asignación de {{ $funcionario->nombre_completo }}" separator>
        <x-slot:actions>
            <x-button label="Volver al Funcionario" link="/funcionarios/{{ $funcionario->id }}/show" icon="o-arrow-left" class="btn-outline" />
        </x-slot:actions>
    </x-header>

    <!-- INFORMACIÓN DEL FUNCIONARIO -->
    <x-card title="Información del Funcionario" class="mb-6">
        <div class="flex items-center gap-4">
            @if($funcionario->foto_perfil)
                <x-avatar image="{{ Storage::url($funcionario->foto_perfil) }}" class="!w-16 !h-16" />
            @else
                <x-avatar label="{{ substr($funcionario->primer_nombre, 0, 1) }}{{ substr($funcionario->primer_apellido, 0, 1) }}" class="!w-16 !h-16" />
            @endif
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $funcionario->nombre_completo }}</h3>
                <p class="text-gray-600">{{ $funcionario->numero_carnet }} - {{ $funcionario->grado_jerarquico }}</p>
                <p class="text-sm text-gray-500">{{ $funcionario->correo_electronico }}</p>
            </div>
        </div>
    </x-card>

    <!-- FORM -->
    <x-form wire:submit="save">
        <x-card title="Editar Asignación de Cargo" shadow separator>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="lg:col-span-1">
                    <x-select
                        label="Cargo"
                        wire:model="cargo_id"
                        :options="$this->getCargos()"
                        option-value="id"
                        option-label="nombre_cargo"
                        placeholder="Seleccione un cargo..."
                        required
                        hint="Puede cambiar a otro cargo disponible"
                    />
                </div>
                
                <div class="lg:col-span-1">
                    <x-input 
                        label="Tipo de Área" 
                        wire:model="tipo_area" 
                        placeholder="Ej: Administrativa, Operativa, Técnica..." 
                        hint="Opcional: Especifica el tipo de área de trabajo"
                    />
                </div>
            </div>

            <x-slot:actions>
                <x-button label="Cancelar" link="/funcionarios/{{ $funcionario->id }}/show" />
                <x-button label="Actualizar Asignación" type="submit" icon="o-check" spinner="save" class="btn-primary" />
            </x-slot:actions>
        </x-card>
    </x-form>

    <!-- INFORMACIÓN DE LA ASIGNACIÓN -->
    <x-card title="Información de la Asignación" class="mt-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <x-stat 
                title="Cargo Actual" 
                value="{{ $cargo->nombre_cargo }}" 
                icon="o-briefcase" 
                color="text-primary" 
            />
            <x-stat 
                title="Fecha de Asignación" 
                value="{{ $asignacion->created_at->format('d/m/Y H:i') }}" 
                icon="o-calendar" 
                color="text-info" 
            />
            <x-stat 
                title="Última Actualización" 
                value="{{ $asignacion->updated_at->format('d/m/Y H:i') }}" 
                icon="o-clock" 
                color="text-warning" 
            />
        </div>
    </x-card>

    <!-- OTROS CARGOS DEL FUNCIONARIO -->
    @if($funcionario->cargos->where('id', '!=', $cargo->id)->count() > 0)
        <x-card title="Otros Cargos del Funcionario" class="mt-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($funcionario->cargos->where('id', '!=', $cargo->id) as $otroCargo)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">{{ $otroCargo->nombre_cargo }}</h4>
                        <p class="text-sm text-gray-600 mb-2">{{ Str::limit($otroCargo->descripcion, 60) }}</p>
                        @if($otroCargo->pivot->tipo_area)
                            <x-badge value="{{ $otroCargo->pivot->tipo_area }}" class="badge-outline" />
                        @endif
                        <p class="text-xs text-gray-500 mt-2">
                            Asignado: {{ $otroCargo->pivot->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif
</div>
