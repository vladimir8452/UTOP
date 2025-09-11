<?php

use Livewire\Volt\Component;
use App\Models\Funcionario;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast;

    public string $search = '';
    public bool $drawer = false;
    public array $sortBy = ['column' => 'primer_nombre', 'direction' => 'asc'];

    // Definir los headers aquí en lugar de en un método
    public int $perPage = 10;
    public array $headers = [['key' => 'id', 'label' => '#', 'class' => 'w-16'], ['key' => 'foto_perfil', 'label' => 'Foto', 'class' => 'w-16'], ['key' => 'nombre_completo', 'label' => 'Nombre Completo', 'class' => 'w-64'], ['key' => 'numero_carnet', 'label' => 'Carnet', 'class' => 'w-32'], ['key' => 'grado_jerarquico', 'label' => 'Grado Jerárquico', 'class' => 'w-48'], ['key' => 'estado_funcionario', 'label' => 'Estado', 'class' => 'w-24']];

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

    // Obtener funcionarios - Cambiamos el tipo de retorno a LengthAwarePaginator
    public function funcionarios(): LengthAwarePaginator
    {
        return Funcionario::query()
            ->when($this->search, function ($query) {
                // Filtrar por estado si la búsqueda es "activo" o "inactivo"
                $term = strtolower(trim($this->search));
                if ($term === 'activo') {
                    $query->where('estado_funcionario', 'ACTIVO');
                } elseif ($term === 'inactivo') {
                    $query->where('estado_funcionario', '!=', 'ACTIVO');
                } else {
                    $query
                        ->where('primer_nombre', 'like', "%{$this->search}%")
                        ->orWhere('primer_apellido', 'like', "%{$this->search}%")
                        ->orWhere('numero_carnet', 'like', "%{$this->search}%")
                        ->orWhere('grado_jerarquico', 'like', "%{$this->search}%")
                        ->orWhere('correo_electronico', 'like', "%{$this->search}%");
                }
            })
            ->orderBy(...array_values($this->sortBy))
            ->paginate($this->perPage);
    }

    /**
     * Cierra el drawer y resetea la paginación al aplicar filtros
     */
    public function applyFilters(): void
    {
        $this->resetPage();
        $this->drawer = false;
    }
}; ?>

<div>
    <x-header title="Funcionarios" separator progress-indicator subtitle="Gestión completa de funcionarios">
        <x-slot:actions>
            <x-button label="Nuevo Funcionario" link="/funcionarios/create" icon="o-plus" class="btn-primary" />
        </x-slot:actions>
    </x-header>

    <x-card>
        <div class="flex justify-between items-center mb-4">
            <x-input placeholder="Buscar..." wire:model.live.debounce="search" icon="o-magnifying-glass" class="w-1/2" />
            <div>
                <x-button icon="o-funnel" @click="$wire.drawer = true" responsive class="btn-ghost" />
                <x-button icon="o-arrow-path" wire:click="clear" responsive class="btn-ghost" />
            </div>
        </div>

        <x-table :headers="$headers" :rows="$this->funcionarios()" :sort-by="$sortBy" link="funcionarios/{id}/show" per-page="perPage"
            :per-page-values="[10, 20, 50]">
            @scope('cell_id', $funcionario)
                <strong>{{ $funcionario->id }}</strong>
            @endscope
            @scope('cell_foto_perfil', $funcionario)
                <img src="{{ asset($funcionario->foto_perfil) }}" alt="Foto" class="h-8 w-8 rounded-full" />
            @endscope
            @scope('cell_nombre_completo', $funcionario)
                <div class="flex items-center gap-3">
                    <div>
                        <div class="font-bold">{{ $funcionario->primer_nombre }} {{ $funcionario->primer_apellido }}</div>
                        <div class="text-sm text-gray-500">{{ $funcionario->correo_electronico }}</div>
                    </div>
                </div>
            @endscope



            @scope('cell_estado_funcionario', $funcionario)
                {{-- Mostrar el estado dinámicamente --}}
                <x-badge :value="$funcionario->estado_funcionario" class="bg-gray-300 dark:bg-gray-600" />
            @endscope
        </x-table>
    </x-card>

    <x-drawer wire:model="drawer" title="Filtros" right with-close-button class="lg:w-1/3">
        <div class="grid gap-5">
            <x-input label="Buscar..." wire:model.live.debounce="search" icon="o-magnifying-glass" />

            <div>
                <label class="block text-sm font-medium mb-2">Ordenar por:</label>
                <div class="space-y-2">
                    @foreach ([
        'primer_nombre' => 'Nombre',
        'primer_apellido' => 'Apellido',
        'grado_jerarquico' => 'Grado Jerárquico',
    ] as $value => $label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" wire:model="sortBy.column" value="{{ $value }}"
                                class="radio radio-primary">
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Dirección:</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" wire:model="sortBy.direction" value="asc" class="radio radio-primary">
                        <span>Ascendente</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" wire:model="sortBy.direction" value="desc" class="radio radio-primary">
                        <span>Descendente</span>
                    </label>
                </div>
            </div>
        </div>

        <x-slot:actions>
            <x-button label="Reset" icon="o-x-mark" wire:click="clear" spinner />
            <x-button label="Aplicar" icon="o-check" wire:click="applyFilters" class="btn-primary" />
        </x-slot:actions>
    </x-drawer>
</div>
