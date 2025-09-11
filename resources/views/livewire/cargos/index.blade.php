<?php

use Livewire\Volt\Component;
use App\Models\Cargo;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast;

    public string $search = '';
    public bool $drawer = false;
    public array $sortBy = ['column' => 'nombre_cargo', 'direction' => 'asc'];
    public int $perPage = 10;
    
    public array $headers = [
        ['key' => 'id', 'label' => '#', 'class' => 'w-16'],
        ['key' => 'nombre_cargo', 'label' => 'Nombre del Cargo', 'class' => 'w-64'],
        ['key' => 'descripcion', 'label' => 'Descripción', 'class' => 'w-96'],
        ['key' => 'funcionarios_count', 'label' => 'Funcionarios Asignados', 'class' => 'w-32'],
        ['key' => 'created_at', 'label' => 'Fecha Creación', 'class' => 'w-40']
    ];

    // Limpiar búsqueda
    public function clear(): void
    {
        $this->reset();
        $this->success('Filtros limpiados.', position: 'toast-bottom');
    }

    // Restablecer paginación al actualizar la búsqueda
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    // Obtener cargos
    public function cargos(): LengthAwarePaginator
    {
        return Cargo::query()
            ->withCount('funcionarios')
            ->when($this->search, function ($query) {
                $query->where('nombre_cargo', 'like', "%{$this->search}%")
                      ->orWhere('descripcion', 'like', "%{$this->search}%");
            })
            ->orderBy(...array_values($this->sortBy))
            ->paginate($this->perPage);
    }

    // Eliminar cargo
    public function delete(Cargo $cargo): void
    {
        if ($cargo->funcionarios()->count() > 0) {
            $this->error('No se puede eliminar el cargo porque tiene funcionarios asignados.', position: 'toast-bottom');
            return;
        }

        $cargo->delete();
        $this->success("Cargo '{$cargo->nombre_cargo}' eliminado correctamente.", position: 'toast-bottom');
    }

    // Confirmar eliminación
    public function confirmDelete(Cargo $cargo): void
    {
        $this->warning(
            "¿Estás seguro de eliminar el cargo '{$cargo->nombre_cargo}'?", 
            'Esta acción no se puede deshacer.', 
            'toast-bottom',
            [
                'confirm' => [
                    'text' => 'Eliminar',
                    'icon' => 'o-trash',
                    'class' => 'btn-error',
                    'method' => 'delete',
                    'params' => ['cargo' => $cargo->id]
                ],
                'cancel' => [
                    'text' => 'Cancelar',
                    'icon' => 'o-x-mark'
                ]
            ]
        );
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Gestión de Cargos" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Buscar cargos..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Filtros" @click="$wire.drawer = true" responsive icon="o-funnel" />
            <x-button label="Crear Cargo" link="/cargos/create" responsive icon="o-plus" class="btn-primary" />
        </x-slot:actions>
    </x-header>

    <!-- TABLE -->
    <x-card>
        <x-table :headers="$headers" :rows="$this->cargos()" :sort-by="$sortBy" with-pagination>
            @scope('cell_nombre_cargo', $cargo)
                <div class="font-semibold ">{{ $cargo->nombre_cargo }}</div>
            @endscope
            
            @scope('cell_descripcion', $cargo)
                <div class="text-sm text-gray-600">
                    {{ Str::limit($cargo->descripcion, 80) }}
                </div>
            @endscope
            
            @scope('cell_funcionarios_count', $cargo)
                <x-badge value="{{ $cargo->funcionarios_count }}" class="badge-primary" />
            @endscope
            
            @scope('cell_created_at', $cargo)
                <span class="text-sm text-gray-500">
                    {{ $cargo->created_at->format('d/m/Y H:i') }}
                </span>
            @endscope

            @scope('actions', $cargo)
                <div class="flex gap-2">
                    <x-button icon="o-eye" link="/cargos/{{ $cargo->id }}/show" spinner class="btn-ghost btn-sm" />
                    <x-button icon="o-pencil" link="/cargos/{{ $cargo->id }}/edit" spinner class="btn-ghost btn-sm" />
                    <x-button icon="o-trash" wire:click="confirmDelete({{ $cargo->id }})" spinner class="btn-ghost btn-sm text-red-500" />
                </div>
            @endscope
        </x-table>
    </x-card>

    <!-- FILTER DRAWER -->
    <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
        <x-input label="Buscar" wire:model.live.debounce="search" placeholder="Nombre del cargo..." />
        
        <x-slot:actions>
            <x-button label="Limpiar" icon="o-x-mark" wire:click="clear" spinner />
            <x-button label="Cerrar" @click="$wire.drawer = false" />
        </x-slot:actions>
    </x-drawer>
</div>
