<?php

use Livewire\Volt\Component;
use App\Models\Permiso;
use App\Models\Funcionario;
use Illuminate\Support\Facades\Auth;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public string $funcionario_id = '';
    public string $tipo_permiso = '';
    public $fecha_inicio;
    public $fecha_fin;
    public string $descripcion = '';
    public array $funcionarioOptions = [];
    public bool $isUsuario = false;

    public function rules(): array
    {
        return [
            'funcionario_id' => 'required|exists:funcionarios,id',
            'tipo_permiso' => 'required|string|max:60',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'descripcion' => 'nullable|string',
        ];
    }

    public function mount(): void
    {
        // Determinar si el usuario autenticado es rol Usuario
        $this->isUsuario = Auth::user()->isUsuario();
        if ($this->isUsuario) {
            // Prellenar con su propio funcionario y deshabilitar selección
            $user = Auth::user();
            $func = $user->funcionario;
            $this->funcionario_id = $func->id;
            $this->funcionarioOptions = [
                ['id' => $func->id, 'name' => $func->nombre_completo]
            ];
        } else {
            // Opciones para todos los funcionarios activos
            $this->funcionarioOptions = $this->getFuncionarios()
                ->map(fn($u) => ['id' => $u->id, 'name' => $u->nombre_completo])
                ->toArray();
        }
    }

    public function save(): void
    {
        $this->validate();
        Permiso::create([
            'funcionario_id' => $this->funcionario_id,
            'tipo_permiso' => $this->tipo_permiso,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'descripcion' => $this->descripcion,
        ]);
        $this->success('Permiso solicitado correctamente.', position: 'toast-bottom');
        $this->redirectRoute('permisos.index');
    }

    public function getFuncionarios()
    {
        return Funcionario::where('estado_funcionario', 'ACTIVO')->get();
    }
    
    public function search(string $term)
    {
        $results = Funcionario::where('estado_funcionario', 'ACTIVO')
            ->where(function ($q) use ($term) {
                $q->where('primer_nombre', 'like', "%{$term}%")
                  ->orWhere('primer_apellido', 'like', "%{$term}%")
                  ->orWhere('numero_carnet', 'like', "%{$term}%");
            })->get()
            ->map(fn($u) => ['id' => $u->id, 'name' => $u->nombre_completo])
            ->toArray();
        $this->funcionarioOptions = $results;
    }
}; ?>

<div>
    <x-header title="Nueva Solicitud de Permiso" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/permisos" icon="o-arrow-left" />
        </x-slot:actions>
    </x-header>

    <x-form wire:submit="save">
        <x-card title="Datos de Permiso" shadow separator>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="lg:col-span-2">
                    <x-choices
                        label="Funcionario"
                        wire:model="funcionario_id"
                        wire:search="search"
                        :options="$funcionarioOptions"
                        option-value="id"
                        option-label="name"
                        placeholder="Seleccione un funcionario..."
                        searchable
                        single
                        required
                        :disabled="$isUsuario"
                    />
                </div>
                <div class="lg:col-span-1">
                    <x-input label="Tipo de Permiso" wire:model="tipo_permiso" required />
                </div>
                <div class="lg:col-span-1">
                    <x-input
                        type="date"
                        label="Fecha Inicio"
                        wire:model="fecha_inicio"
                        required
                    />
                </div>
                <div class="lg:col-span-1">
                    <x-input
                        type="date"
                        label="Fecha Fin"
                        wire:model="fecha_fin"
                        required
                    />
                </div>
                <div class="lg:col-span-2">
                    <x-textarea label="Descripción" wire:model="descripcion" rows="4" />
                </div>
            </div>
            <x-slot:actions>
                <x-button label="Cancelar" link="/permisos" />
                <x-button label="Solicitar Permiso" type="submit" class="btn-primary" icon="o-paper-airplane" />
            </x-slot:actions>
        </x-card>
    </x-form>
</div>
