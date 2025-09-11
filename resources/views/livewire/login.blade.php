<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Mary\Traits\Toast;
use App\Models\User;

new #[Layout('components.layouts.empty')] #[Title('Iniciar Sesión')] class extends Component {
    use Toast;

    #[Rule('required')]
    public string $nombre_usuario = '';

    #[Rule('required')]
    public string $password = '';

    public function mount()
    {
        // Si ya está logueado, redirigir
        if (auth()->user()) {
            return redirect('/');
        }
    }

    public function login()
    {
        $this->validate();

        // Verificar estado de cuenta inactiva basado en el funcionario asociado
        $user = User::where('nombre_usuario', $this->nombre_usuario)->first();
        // if (!$user || !$user->funcionario || !$user->funcionario->activo) {
        //     $this->error('La cuenta está inactiva o no existe.');
        //     return;
        // }

        // Intentar autenticación con nombre_usuario
        if (
            auth()->attempt([
                'nombre_usuario' => $this->nombre_usuario,
                'password' => $this->password,
            ])
        ) {
            request()->session()->regenerate();

            $this->success('¡Bienvenido de vuelta!');
            return redirect()->intended('/');
        }

        $this->error('Las credenciales proporcionadas no coinciden con nuestros registros.');
    }
};

?>


<div class="md:w-96 mx-auto flex flex-col justify-center h-screen px-4">
    {{-- Logo --}}
    <div class="mb-10 px-4">
        <img src="/images/logo-utop.png" alt="Logo UTOP" class="mx-auto w-48 h-auto md:w-64 lg:w-80 object-contain" />
    </div>

    <x-form wire:submit="login">
        <x-input label="Nombre de usuario" placeholder="Ingresa tu nombre de usuario" wire:model="nombre_usuario"
            icon="o-user" />

        <x-input label="Contraseña" placeholder="Ingresa tu contraseña" wire:model="password" type="password"
            icon="o-key" />

        <x-slot:actions>
            <x-button label="Crear una cuenta" class="btn-ghost" link="/register" />
            <x-button label="Iniciar Sesión" type="submit" icon="o-paper-airplane" class="btn-primary"
                spinner="login" />
        </x-slot:actions>
    </x-form>

    {{-- Información adicional --}}
    <div class="mt-6 text-center text-sm text-gray-600">
        <p>Sistema UTOP - Gestión de Funcionarios Policiales</p>
    </div>
</div>
