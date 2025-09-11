<?php

use Livewire\Volt\Component;
use App\Models\Documento;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use WithPagination, Toast;

    public string $search = '';
    public string $tipoFilter = '';
    public int $perPage = 10;
    // Control de ordenamiento de la tabla
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];

    public array $headers = [
        ['key' => 'funcionario', 'label' => 'Funcionario', 'class' => 'w-1/4', 'sortable' => true],
        ['key' => 'tipo_documento', 'label' => 'Tipo', 'class' => 'w-1/4', 'sortable' => true],
        ['key' => 'created_at', 'label' => 'Fecha Subida', 'class' => 'w-1/4', 'sortable' => true],
        ['key' => 'aprobado', 'label' => 'Estado', 'class' => 'w-1/4', 'sortable' => true],
    ['key' => 'actions', 'label' => 'Acciones', 'class' => 'w-32', 'sortable' => false],
    ];

    public function permisos()
    {
        return Documento::with('funcionario')
            ->when($this->search, fn($q) => $q->whereHas('funcionario', fn($q2) =>
                $q2->where('primer_nombre', 'like', "%{$this->search}%")
                   ->orWhere('primer_apellido', 'like', "%{$this->search}%")
            ))
            ->when($this->tipoFilter, fn($q) => $q->where('tipo_documento', 'like', "%{$this->tipoFilter}%"))
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate($this->perPage);
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'tipoFilter']);
        // Restaurar orden por defecto
        $this->sortBy = ['column' => 'created_at', 'direction' => 'desc'];
    }

    public function approve(Documento $doc): void
    {
        $doc->update(['aprobado' => true]);
        $this->success("Documento aprobado.", position: 'toast-bottom');
    }

    public function reject(Documento $doc): void
    {
        $doc->update(['aprobado' => false]);
        Storage::disk('public')->delete($doc->ruta);
        // El archivo ya fue eliminado, el estado queda en rechazado en BD
        $this->success("Documento rechazado y archivo eliminado.", position: 'toast-bottom');
    }

    /**
     * Cambia el estado de aprobación de un documento.
     */
    public function changeApproval(int $docId, $value): void
    {
        $approved = filter_var($value, FILTER_VALIDATE_BOOLEAN);
        $doc = Documento::find($docId);
        if ($doc) {
            $doc->update(['aprobado' => $approved]);
            $this->success("Estado actualizado.", position: 'toast-bottom');
        }
    }
}; ?>

<div>
    <x-header title="Gestión de Documentos" separator>
        <x-slot:middle class="!justify-end gap-2">
            <x-input
                placeholder="Buscar funcionario..."
                wire:model.live.debounce="search"
                clearable
                icon="o-magnifying-glass"
                class="w-64"
            />
      
        </x-slot:middle>

        <x-slot:actions>
            <x-button
                label="Nuevo Documento"
                link="/documentos/create"
                icon="o-plus"
                class="btn-primary"
            />
        </x-slot:actions>
    </x-header>

    @php
        $paginated = $this->permisos();
        $groups = $paginated->getCollection()->groupBy(fn($doc) => $doc->funcionario->id);
        $approvalOptions = [
            ['id' => 1, 'name' => 'APROBADO'],
            ['id' => 0, 'name' => 'RECHAZADO'],
        ];
    @endphp

    <x-card title="Documentos por Funcionario" class="space-y-6">
        @if ($groups->isEmpty())
            <div class="p-4 text-center text-gray-500">
                <p class="font-medium">No hay documentos registrados.</p>
                <p>Todavía no se han registrado documentos de funcionarios.</p>
            </div>
        @else
            @foreach ($groups as $group)
                <x-card
                    title="{{ $group->first()->funcionario->nombre_completo }}"
                    subtitle="CI: {{ $group->first()->funcionario->numero_carnet }}"
                    separator
                >
                    <ul class="space-y-2 mt-2">
                        @foreach ($group as $doc)
                            <li class="flex justify-between items-center p-2 border rounded">
                                <div class="flex-grow cursor-pointer" onclick="window.location='{{ route('documentos.show', $doc->id) }}'">
                                    <span class="font-medium">{{ $doc->tipo_documento }}</span>
                                    <span class="text-sm text-gray-500 ml-4">{{ $doc->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <x-select
                                        :options="$approvalOptions"
                                        option-value="id"
                                        option-label="name"
                                        wire:change="changeApproval({{ $doc->id }}, $event.target.value)"
                                        placeholder="Estado"
                                        inline
                                        class="w-32"
                                    />
                                    @if ($doc->aprobado)
                                        <x-badge value="APROBADO" positive />
                                    @else
                                        <x-badge value="RECHAZADO" negative />
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endforeach

            <div class="mt-6">
                {{ $paginated->links() }}
            </div>
        @endif
    </x-card>
</div>
