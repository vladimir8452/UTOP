<?php

use Livewire\Volt\Component;
use App\Models\Permiso;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast;

    public string $search = '';
    public string $statusFilter = '';
    public string $tipoFilter = '';
    public string $startDate = '';
    public string $endDate = '';
    public array $sortBy = ['column' => 'fecha_inicio', 'direction' => 'desc'];
    public int $perPage = 10;
    public bool $drawer = false;

    public array $headers = [
    ['key' => 'id', 'label' => '#', 'class' => 'w-16', 'sortable' => true],
    ['key' => 'funcionario', 'label' => 'Funcionario', 'class' => 'w-64', 'sortable' => true],
    ['key' => 'tipo_permiso', 'label' => 'Tipo', 'class' => 'w-32', 'sortable' => true],
    ['key' => 'fecha_inicio', 'label' => 'Inicio', 'class' => 'w-32', 'sortable' => true],
    ['key' => 'fecha_fin', 'label' => 'Fin', 'class' => 'w-32', 'sortable' => true],
    ['key' => 'aprobado', 'label' => 'Estado', 'class' => 'w-24', 'sortable' => true],
        ['key' => 'actions', 'label' => 'Acciones', 'class' => 'w-32'],
    ];

    public function clear(): void
    {
        $this->reset(['search', 'statusFilter', 'tipoFilter', 'startDate', 'endDate']);
        $this->success('Filtros limpiados.', position: 'toast-bottom');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }
    public function updatingTipoFilter(): void
    {
        $this->resetPage();
    }
    public function updatingStartDate(): void
    {
        $this->resetPage();
    }
    public function updatingEndDate(): void
    {
        $this->resetPage();
    }

    public function permisos()
    {
        return Permiso::with('funcionario')
            ->when($this->search, fn($q) => $q->whereHas('funcionario', fn($q2) =>
                $q2->where('primer_nombre', 'like', "%{$this->search}%")
                   ->orWhere('primer_apellido', 'like', "%{$this->search}%")
                   ->orWhere('numero_carnet', 'like', "%{$this->search}%")
            ))
            ->when($this->statusFilter !== '', fn($q) => $q->where('aprobado', $this->statusFilter))
            ->when($this->tipoFilter, fn($q) => $q->where('tipo_permiso', 'like', "%{$this->tipoFilter}%"))
            ->when($this->startDate, fn($q) => $q->whereDate('fecha_inicio', '>=', $this->startDate))
            ->when($this->endDate, fn($q) => $q->whereDate('fecha_fin', '<=', $this->endDate))
            ->orderBy('fecha_inicio', 'desc')
            ->paginate($this->perPage);
    }


    public function approve(Permiso $permiso): void
    {
        $permiso->update(['aprobado' => true]);
        $this->success('Permiso aprobado.', position: 'toast-bottom');
    }
    
    /**
     * Ordenar tabla por columna y alternar dirección
     */
    public function sort(string $column): void
    {
        if ($this->sortBy['column'] === $column) {
            $this->sortBy['direction'] = $this->sortBy['direction'] === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = ['column' => $column, 'direction' => 'asc'];
        }
        $this->resetPage();
    }
}; ?>

<div>
    <x-header title="Gestión de Permisos" separator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Buscar funcionario..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Filtros" @click="$wire.drawer = true" responsive icon="o-funnel" />
            <x-button label="Nuevo Permiso" link="/permisos/create" responsive icon="o-plus" class="btn-primary" />
        </x-slot:actions>
    </x-header>

    <x-card>
        <x-table :headers="$headers" :rows="$this->permisos()" :sort-by="$sortBy" with-pagination>
            @scope('cell_funcionario', $permiso)
                {{ $permiso->funcionario->nombre_completo }}
            @endscope

            @scope('cell_tipo_permiso', $permiso)
                {{ $permiso->tipo_permiso }}
            @endscope

            @scope('cell_fecha_inicio', $permiso)
                {{ $permiso->fecha_inicio->format('d/m/Y') }}
            @endscope

            @scope('cell_fecha_fin', $permiso)
                {{ $permiso->fecha_fin->format('d/m/Y') }}
            @endscope

            @scope('cell_aprobado', $permiso)
                <x-badge value="{{ $permiso->aprobado ? 'APROBADO' : 'PENDIENTE' }}" class="{{ $permiso->aprobado ? 'badge-success' : 'badge-warning' }}" />
            @endscope

            @scope('cell_actions', $permiso)
                <div class="flex gap-2">
                    <x-button icon="o-eye" link="{{ route('permisos.show', $permiso->id) }}" class="btn-ghost btn-sm" />
                    @unless($permiso->aprobado)
                        <x-button icon="o-check-circle" wire:click="approve({{ $permiso->id }})" class="btn-ghost btn-sm text-green-500" />
                        <x-button icon="o-pencil" link="/permisos/{{ $permiso->id }}/edit" class="btn-ghost btn-sm" />
                    @endunless
                </div>
            @endscope
        </x-table>
    </x-card>

    <!-- Listen for header click to sort -->
    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.hook('message.processed', () => {
                document.querySelectorAll('th[data-sort-key]').forEach(th => {
                    th.style.cursor = 'pointer';
                    th.addEventListener('click', () => {
                        const key = th.getAttribute('data-sort-key');
                        @this.call('sort', key);
                    });
                });
            });
        });
    </script>

    <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
        <div class="space-y-4">
            <x-input label="Buscar funcionario" placeholder="Nombre o carnet..." wire:model.live.debounce="search" clearable icon="o-magnifying-glass" />
            <x-select label="Estado" wire:model.live="statusFilter" placeholder="Todos">
                <option value="">Todos</option>
                <option value="0">Pendiente</option>
                <option value="1">Aprobado</option>
            </x-select>
            <x-input label="Tipo de Permiso" placeholder="Ej: Vacaciones, Enfermedad..." wire:model.live="tipoFilter" clearable />
            <x-input type="date" label="Fecha Inicio desde" wire:model.live="startDate" />
            <x-input type="date" label="Fecha Fin hasta" wire:model.live="endDate" />
        </div>
        <x-slot:actions>
            <x-button label="Limpiar" icon="o-x-mark" wire:click="clear" class="btn-outline" />
            <x-button label="Cerrar" @click="$set('drawer', false)" />
        </x-slot:actions>
    </x-drawer>
</div>
