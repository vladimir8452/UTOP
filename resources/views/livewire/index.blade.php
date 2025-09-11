<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Models\Funcionario;
use App\Models\User;

#[Layout('components.layouts.app')]
class Dashboard extends Component {}
?>

<div>
    <x-header title="Dashboard" subtitle="Sistema UTOP - Gestión de Funcionarios" separator />


    <div class="mt-8">
        <x-card title="Bienvenido al Sistema UTOP" separator>
            <p>Bienvenido/a {{ auth()->user()->funcionario->primer_nombre }} al sistema de gestión de funcionarios
                policiales.</p>
            <p class="mt-2">Selecciona una opción del menú lateral para comenzar.</p>
        </x-card>
    </div>
</div>
