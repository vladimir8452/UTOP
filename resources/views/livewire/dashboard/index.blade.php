<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div>
    <x-header title="Panel de control" subtitle="Sistema UTOP - Gestión de Funcionarios" separator />
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <x-stat title="Funcionarios Activos"
            value="{{ App\Models\Funcionario::where('estado_funcionario', 'ACTIVO')->count() }}" icon="o-check-badge" />
        <x-stat title="Funcionarios Suspendidos"
            value="{{ App\Models\Funcionario::where('estado_funcionario', 'SUSPENDIDO')->count() }}" icon="o-pause" />
        <x-stat title="Funcionarios de Baja"
            value="{{ App\Models\Funcionario::where('estado_funcionario', 'BAJA')->count() }}" icon="o-x-circle" />
        <x-stat title="Bajas Médicas" value="{{ App\Models\BajaMedica::count() }}" icon="o-heart" />
        <x-stat title="Comisiones" value="{{ App\Models\Comision::count() }}" icon="o-briefcase" />
        <x-stat title="Vacaciones" value="{{ App\Models\Permiso::where('tipo_permiso', 'VACACIONES')->count() }}"
            icon="o-sun" />
        <x-stat title="Otros Funcionarios"
            value="{{ App\Models\Funcionario::whereNotIn('estado_funcionario', ['ACTIVO', 'SUSPENDIDO', 'BAJA'])->count() }}"
            icon="o-question-mark-circle" />
    </div>
</div>
