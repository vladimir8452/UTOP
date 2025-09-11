<?php

use Livewire\Volt\Component;
use App\Models\Permiso;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Permiso $permiso;

    // Use route model binding to receive the Permiso instance
    public function mount(Permiso $permiso): void
    {
        $this->permiso = $permiso->load('funcionario');
    }
}; ?>

<div>
    <x-header title="Detalle de Permiso" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/permisos" icon="o-arrow-left" />
            @unless($this->permiso->aprobado)
                <x-button label="Aprobar" wire:click="approve({{ $this->permiso->id }})" class="btn-success" />
                <x-button label="Rechazar" wire:click="reject({{ $this->permiso->id }})" class="btn-error" />
            @endunless
        </x-slot:actions>
    </x-header>

    <x-card title="Información del Permiso" class="mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <x-stat
                title="Funcionario"
                value="{{ $this->permiso->funcionario->nombre_completo }}"
                icon="o-user"
            />
            <x-stat
                title="Tipo de Permiso"
                value="{{ $this->permiso->tipo_permiso }}"
                icon="o-tag"
            />
            <x-stat
                title="Descripción"
                value="{{ $this->permiso->descripcion ?: 'Sin descripción' }}"
                icon="o-document-text"
            />
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mt-6">
            <x-stat
                title="Fecha Inicio"
                value="{{ $this->permiso->fecha_inicio->format('d/m/Y') }}"
                icon="o-calendar"
            />
            <x-stat
                title="Fecha Fin"
                value="{{ $this->permiso->fecha_fin->format('d/m/Y') }}"
                icon="o-calendar" 
            />
            <x-stat
                title="Aprobado"
                value="{{ $this->permiso->aprobado ? 'Sí' : 'No' }}"
                icon="o-check-circle"
                color="{{ $this->permiso->aprobado ? 'text-success' : 'text-warning' }}"
            />
            <x-stat
                title="Activo"
                value="{{ $this->permiso->activo ? 'Sí' : 'No' }}"
                icon="o-play-circle"
                color="{{ $this->permiso->activo ? 'text-success' : 'text-error' }}"
            />
        </div>
    </x-card>

    <x-card title="Historial de Estados">
        {{-- Aquí iría un component o tabla con los cambios de estado (log) --}}
        <p class="text-sm text-gray-500">Historial no implementado.</p>
    </x-card>
</div>
