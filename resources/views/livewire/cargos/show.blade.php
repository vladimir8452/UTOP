<?php

use Livewire\Volt\Component;
use App\Models\Cargo;
use App\Models\Funcionario;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public Cargo $cargo;
    public string $search = '';
    public int $perPage = 10;

    public array $headers = [
        ['key' => 'id', 'label' => '#', 'class' => 'w-16'],
        ['key' => 'nombre_completo', 'label' => 'Funcionario', 'class' => 'w-64'],
        ['key' => 'numero_carnet', 'label' => 'Carnet', 'class' => 'w-32'],
        ['key' => 'tipo_area', 'label' => 'Tipo de Área', 'class' => 'w-32'],
        ['key' => 'estado_funcionario', 'label' => 'Estado', 'class' => 'w-24'],
        ['key' => 'fecha_asignacion', 'label' => 'Fecha Asignación', 'class' => 'w-40']
    ];

    public function mount(Cargo $cargo): void
    {
        $this->cargo = $cargo;
    }

    public function funcionarios()
    {
        return $this->cargo->funcionarios()
            ->when($this->search, function ($query) {
                $query->where('primer_nombre', 'like', "%{$this->search}%")
                      ->orWhere('primer_apellido', 'like', "%{$this->search}%")
                      ->orWhere('numero_carnet', 'like', "%{$this->search}%");
            })
            ->orderBy('primer_nombre')
            ->paginate($this->perPage);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Cargo: {{ $this->cargo->nombre_cargo }}" separator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Buscar funcionarios..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Editar" link="/cargos/{{ $this->cargo->id }}/edit" icon="o-pencil" class="btn-primary" />
            <x-button label="Volver" link="/cargos" icon="o-arrow-left" class="btn-outline" />
        </x-slot:actions>
    </x-header>

    <!-- INFORMACIÓN DEL CARGO -->
    <x-card title="Información del Cargo" class="mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $this->cargo->nombre_cargo }}</h3>
                <p class="text-gray-600">{{ $this->cargo->descripcion ?: 'Sin descripción' }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <x-stat 
                    title="Funcionarios Asignados" 
                    value="{{ $this->cargo->funcionarios()->count() }}" 
                    icon="o-user-group" 
                    color="text-primary" 
                />
                <x-stat 
                    title="Fecha de Creación" 
                    value="{{ $this->cargo->created_at->format('d/m/Y') }}" 
                    icon="o-calendar" 
                    color="text-info" 
                />
            </div>
        </div>
    </x-card>

    <!-- FUNCIONARIOS ASIGNADOS -->
    <x-card title="Funcionarios Asignados">
        @if($this->funcionarios()->count() > 0)
            <x-table :headers="$headers" :rows="$this->funcionarios()" with-pagination>
                @scope('cell_nombre_completo', $funcionario)
                    <div class="flex items-center gap-3">
                        @if($funcionario->foto_perfil)
                            <x-avatar image="{{ Storage::url($funcionario->foto_perfil) }}" class="!w-8 !h-8" />
                        @else
                            <x-avatar label="{{ substr($funcionario->primer_nombre, 0, 1) }}{{ substr($funcionario->primer_apellido, 0, 1) }}" class="!w-8 !h-8" />
                        @endif
                        <div>
                            <div class="font-semibold">{{ $funcionario->nombre_completo }}</div>
                            <div class="text-sm text-gray-500">{{ $funcionario->correo_electronico }}</div>
                        </div>
                    </div>
                @endscope
                
                @scope('cell_tipo_area', $funcionario)
                    <x-badge value="{{ $funcionario->pivot->tipo_area ?: 'No especificado' }}" class="badge-outline" />
                @endscope
                
                @scope('cell_estado_funcionario', $funcionario)
                    <x-badge 
                        value="{{ $funcionario->estado_funcionario }}" 
                        class="{{ $funcionario->estado_funcionario === 'ACTIVO' ? 'badge-success' : 'badge-error' }}" 
                    />
                @endscope
                
                @scope('cell_fecha_asignacion', $funcionario)
                    <span class="text-sm text-gray-500">
                        {{ $funcionario->pivot->created_at ? $funcionario->pivot->created_at->format('d/m/Y H:i') : 'N/A' }}
                    </span>
                @endscope

                @scope('actions', $funcionario)
                    <div class="flex gap-2">
                        <x-button icon="o-eye" link="/funcionarios/{{ $funcionario->id }}/show" spinner class="btn-ghost btn-sm" />
                        <x-button icon="o-pencil" link="/asignaciones/{{ $funcionario->id }}/{{ $this->cargo->id }}/edit" spinner class="btn-ghost btn-sm" />
                    </div>
                @endscope
            </x-table>
        @else
            <div class="text-center py-8">
                <x-icon name="o-user-group" class="w-16 h-16 mx-auto text-gray-300 mb-4" />
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay funcionarios asignados</h3>
                <p class="text-gray-500 mb-4">Este cargo aún no tiene funcionarios asignados.</p>
                <x-button label="Asignar Funcionario" link="/asignaciones/create" icon="o-plus" class="btn-primary" />
            </div>
        @endif
    </x-card>
</div>
