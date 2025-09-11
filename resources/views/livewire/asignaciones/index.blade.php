<?php

use Livewire\Volt\Component;
use App\Models\FuncionarioCargo;
use App\Models\Funcionario;
use App\Models\Cargo;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;
use Mary\Traits\Toast;

new class extends Component {
    use WithPagination, Toast;

    public string $search = '';
    public string $cargo_filter = '';
    public string $tipo_area_filter = '';
    public bool $drawer = false;
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    public int $perPage = 10;

    public array $headers = [['key' => 'id', 'label' => '#', 'class' => 'w-16'], ['key' => 'funcionario', 'label' => 'Funcionario', 'class' => 'w-64'], ['key' => 'estado_funcionario', 'label' => 'Estado', 'class' => 'w-64'], ['key' => 'cargo', 'label' => 'Cargo', 'class' => 'w-48'], ['key' => 'tipo_area', 'label' => 'Tipo de Área', 'class' => 'w-32'], ['key' => 'created_at', 'label' => 'Fecha Asignación', 'class' => 'w-40'], ['key' => 'updated_at', 'label' => 'Última Actualización', 'class' => 'w-40']];

    // Limpiar búsqueda
    public function clear(): void
    {
        $this->reset(['search', 'cargo_filter', 'tipo_area_filter']);
        $this->success('Filtros limpiados.', position: 'toast-bottom');
    }

    // Restablecer paginación al actualizar la búsqueda
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCargoFilter(): void
    {
        $this->resetPage();
    }

    public function updatingTipoAreaFilter(): void
    {
        $this->resetPage();
    }

    // Obtener asignaciones
    public function asignaciones(): LengthAwarePaginator
    {
        return FuncionarioCargo::query()
            ->with(['funcionario', 'cargo'])
            ->when($this->search, function ($query) {
                $query
                    ->whereHas('funcionario', function ($q) {
                        $q->where('primer_nombre', 'like', "%{$this->search}%")
                            ->orWhere('primer_apellido', 'like', "%{$this->search}%")
                            ->orWhere('numero_carnet', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('cargo', function ($q) {
                        $q->where('nombre_cargo', 'like', "%{$this->search}%");
                    });
            })
            ->when($this->cargo_filter, function ($query) {
                $query->where('cargo_id', $this->cargo_filter);
            })
            ->when($this->tipo_area_filter, function ($query) {
                $query->where('tipo_area', $this->tipo_area_filter);
            })
            // Conditional sorting: if sorting by funcionario estado, join funcionarios
            ->when(
                $this->sortBy['column'] === 'estado_funcionario',
                function ($query) {
                    $query->leftJoin('funcionarios', 'funcionario_cargos.funcionario_id', '=', 'funcionarios.id')->orderBy('funcionarios.estado_funcionario', $this->sortBy['direction'])->select('funcionario_cargos.*');
                },
                function ($query) {
                    $query->orderBy(...array_values($this->sortBy));
                },
            )
            ->paginate($this->perPage);
    }

    // Obtener cargos para filtro
    public function getCargos()
    {
        return Cargo::orderBy('nombre_cargo')->get();
    }

    // Obtener tipos de área únicos
    public function getTiposArea()
    {
        return FuncionarioCargo::select('tipo_area')->whereNotNull('tipo_area')->distinct()->orderBy('tipo_area')->pluck('tipo_area');
    }

    // Eliminar asignación
    public function delete(FuncionarioCargo $asignacion): void
    {
        $funcionario = $asignacion->funcionario->nombre_completo;
        $cargo = $asignacion->cargo->nombre_cargo;

        $asignacion->delete();
        $this->success("Asignación de '{$funcionario}' al cargo '{$cargo}' eliminada correctamente.", position: 'toast-bottom');
    }

    // Confirmar eliminación
    public function confirmDelete(FuncionarioCargo $asignacion): void
    {
        $funcionario = $asignacion->funcionario->nombre_completo;
        $cargo = $asignacion->cargo->nombre_cargo;

        $this->warning('¿Estás seguro de eliminar la asignación?', "Se eliminará la asignación de '{$funcionario}' al cargo '{$cargo}'.", 'toast-bottom', [
            'confirm' => [
                'text' => 'Eliminar',
                'icon' => 'o-trash',
                'class' => 'btn-error',
                'method' => 'delete',
                'params' => ['asignacion' => $asignacion->id],
            ],
            'cancel' => [
                'text' => 'Cancelar',
                'icon' => 'o-x-mark',
            ],
        ]);
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Gestión de Asignaciones" separator progress-indicator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Buscar asignaciones..." wire:model.live.debounce="search" clearable
                icon="o-magnifying-glass" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Filtros" @click="$wire.drawer = true" responsive icon="o-funnel" />
            <x-button label="Nueva Asignación" link="/asignaciones/create" responsive icon="o-plus"
                class="btn-primary" />
        </x-slot:actions>
    </x-header>

    <!-- TABLE -->
    <x-card>
        <x-table :headers="$headers" :rows="$this->asignaciones()" :sort-by="$sortBy" with-pagination>
            @scope('cell_funcionario', $asignacion)
                <div class="flex items-center gap-3">
                    @if ($asignacion->funcionario->foto_perfil)
                        <x-avatar image="{{ Storage::url($asignacion->funcionario->foto_perfil) }}" class="!w-8 !h-8" />
                    @else
                        <img src="/images/user.png" class="w-8 h-8 rounded-full" alt="Avatar" />
                    @endif
                    <div>
                        <div class="font-semibold">{{ $asignacion->funcionario->nombre_completo }}</div>
                        <div class="text-sm text-gray-500">{{ $asignacion->funcionario->numero_carnet }}</div>
                    </div>
                </div>
            @endscope
            @scope('cell_estado_funcionario', $asignacion)
                <x-badge value="{{ $asignacion->funcionario->estado_funcionario }}"
                    class="{{ $asignacion->funcionario->estado_funcionario === 'ACTIVO' ? 'badge-success' : 'badge-error' }}" />
            @endscope

            @scope('cell_cargo', $asignacion)
                <div class="font-medium ">{{ $asignacion->cargo->nombre_cargo }}</div>
            @endscope

            @scope('cell_tipo_area', $asignacion)
                <x-badge value="{{ $asignacion->tipo_area ?: 'No especificado' }}" class="badge-outline" />
            @endscope

            @scope('cell_created_at', $asignacion)
                <span class="text-sm text-gray-500">
                    {{ $asignacion->created_at->format('d/m/Y H:i') }}
                </span>
            @endscope

            @scope('cell_updated_at', $asignacion)
                <span class="text-sm text-gray-500">
                    {{ $asignacion->updated_at->format('d/m/Y H:i') }}
                </span>
            @endscope

            @scope('actions', $asignacion)
                <div class="flex gap-2">
                    <x-button icon="o-pencil" link="/asignaciones/{{ $asignacion->id }}/edit" spinner
                        class="btn-ghost btn-sm" />
                </div>
            @endscope
        </x-table>
    </x-card>

    <!-- FILTER DRAWER -->
    <x-drawer wire:model="drawer" title="Filtros" right separator with-close-button class="lg:w-1/3">
        <div class="space-y-4">
            <x-input label="Buscar" wire:model.live.debounce="search" placeholder="Funcionario o cargo..." />

            <x-select label="Cargo" wire:model.live="cargo_filter" placeholder="Todos los cargos" :options="$this->getCargos()"
                option-value="id" option-label="nombre_cargo" />

            <x-select label="Tipo de Área" wire:model.live="tipo_area_filter" placeholder="Todos los tipos"
                :options="$this->getTiposArea()->map(fn($tipo) => ['value' => $tipo, 'label' => $tipo])" />
        </div>

        <x-slot:actions>
            <x-button label="Limpiar" icon="o-x-mark" wire:click="clear" spinner />
            <x-button label="Cerrar" @click="$wire.drawer = false" />
        </x-slot:actions>
    </x-drawer>
</div>
