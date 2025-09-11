<?php

use Livewire\Volt\Component;

new class extends Component {
    public function permisos() {
        return App\Models\Permiso::where('aprobado', true)
            ->where('activo', true)
            ->get();
    }
}; ?>

<div>
    <x-header title="Calendario de Permisos" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/permisos" icon="o-arrow-left" />
        </x-slot:actions>
    </x-header>

    <div class="p-4">
        {{-- Aquí iría un componente de calendario JS, e.g. FullCalendar --}}
        <p class="text-gray-500">Calendario no implementado.</p>
    </div>
    <!-- Detalle de permisos aprobados y vigentes -->
    <x-card title="Detalle de Permisos Aprobados y Vigentes" class="mt-6">
        <x-table :headers="[
            ['key'=>'funcionario','label'=>'Funcionario','class'=>'w-64'],
            ['key'=>'tipo_permiso','label'=>'Tipo','class'=>'w-32'],
            ['key'=>'fecha_inicio','label'=>'Inicio','class'=>'w-32'],
            ['key'=>'fecha_fin','label'=>'Fin','class'=>'w-32'],
            ['key'=>'descripcion','label'=>'Descripción','class'=>'w-64']
        ]" :rows="$this->permisos()">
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
            @scope('cell_descripcion', $permiso)
                {{ Str::limit($permiso->descripcion, 50) }}
            @endscope
        </x-table>
    </x-card>
</div>
