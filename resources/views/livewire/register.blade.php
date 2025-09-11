<?php

use App\Models\User;
use App\Models\Funcionario;
use App\Models\Role;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Hash;
use Mary\Traits\Toast;

new #[Layout('components.layouts.empty')] #[Title('Registro de Usuario')] class extends Component {
    use Toast;

    #[Rule('required|min:3|max:50|unique:users,nombre_usuario')]
    public string $nombre_usuario = '';

    #[Rule('required|min:6')]
    public string $password = '';

    #[Rule('required|min:3|max:50')]
    public string $primer_nombre = '';

    #[Rule('nullable|max:50')]
    public string $segundo_nombre = '';

    #[Rule('required|min:3|max:50')]
    public string $primer_apellido = '';

    #[Rule('nullable|max:50')]
    public string $segundo_apellido = '';

    #[Rule('nullable|email|max:50')]
    public string $correo_electronico = '';

    #[Rule('required|string|max:20|unique:funcionarios,numero_carnet')]
    public string $numero_carnet = '';

    #[Rule('required|string|max:6')]
    public string $expedido = 'LP';

    #[Rule('required|string|max:1')]
    public string $sexo = 'M';

    public function mount()
    {
        // Si ya está logueado, redirigir
        if (auth()->user()) {
            return redirect('/');
        }
    }

    public function register(): void
    {
        $this->validate();

        // Obtener el rol de "Usuario" por defecto
        $rolUsuario = Role::where('nombre_rol', 'Usuario')->first();

        if (!$rolUsuario) {
            $this->error('No se encontró el rol de Usuario. Contacte al administrador.');
            return;
        }

        try {
            // Primero crear el funcionario
            $funcionario = Funcionario::create([
                'primer_nombre' => $this->primer_nombre,
                'segundo_nombre' => $this->segundo_nombre ?: null,
                'primer_apellido' => $this->primer_apellido,
                'segundo_apellido' => $this->segundo_apellido ?: null,
                'numero_carnet' => $this->numero_carnet,
                'expedido' => $this->expedido,
                'sexo' => $this->sexo,
                'grado_jerarquico' => 'AGENTE', // Valor por defecto
                'direccion' => null,
                'numero_celular' => null,
                'correo_electronico' => $this->correo_electronico ?: null,
                'numero_escalafon' => null,
                'numero_cuenta_bancaria' => null,
                'estado_funcionario' => 'ACTIVO',
                'foto_perfil' => 'images/default.png', // Campo requerido añadido
            ]);

            // Luego crear el usuario vinculado al funcionario
            $user = User::create([
                'nombre_usuario' => $this->nombre_usuario,
                'password' => Hash::make($this->password),
                'funcionario_id' => $funcionario->id,
                'role_id' => $rolUsuario->id,
            ]);

            auth()->login($user);
            request()->session()->regenerate();

            $this->success('¡Registro exitoso! Bienvenido al sistema.');
            $this->redirect('/', navigate: true);
        } catch (\Exception $e) {
            $this->error('Error al crear el usuario: ' . $e->getMessage());
        }
    }
};

?>

<div class="md:w-96 mx-auto flex flex-col justify-center h-screen px-4">
    {{-- Logo --}}
    <div class="mb-10 px-4">
        <img src="/images/logo-utop.png" alt="Logo UTOP" class="mx-auto w-48 h-auto md:w-64 lg:w-80 object-contain" />
    </div>

    <x-form wire:submit="register">
        {{-- Nombre de usuario --}}
        <x-input label="Nombre de usuario" placeholder="Ej: juan.perez" wire:model="nombre_usuario" icon="o-at-symbol" />

        {{-- Contraseña --}}
        <x-input label="Contraseña" placeholder="Mínimo 6 caracteres" wire:model="password" type="password"
            icon="o-key" />

        {{-- Datos del funcionario --}}
        <div class="divider">Datos Personales</div>

        <x-input label="Primer nombre" placeholder="Ej: Juan" wire:model="primer_nombre" icon="o-user" />

        <x-input label="Segundo nombre (opcional)" placeholder="Ej: Carlos" wire:model="segundo_nombre"
            icon="o-user" />

        <x-input label="Primer apellido" placeholder="Ej: Pérez" wire:model="primer_apellido" icon="o-user" />

        <x-input label="Segundo apellido (opcional)" placeholder="Ej: López" wire:model="segundo_apellido"
            icon="o-user" />

        <x-input label="Correo electrónico (opcional)" placeholder="Ej: juan@ejemplo.com"
            wire:model="correo_electronico" type="email" icon="o-envelope" />

        {{-- Campos adicionales requeridos --}}
        <x-input label="Número de Carnet *" placeholder="Ej: 1234567" wire:model="numero_carnet"
            icon="o-identification" />

        <div class="grid grid-cols-2 gap-4">
            <x-select label="Expedido *" wire:model="expedido" :options="[
                ['id' => 'LP', 'name' => 'La Paz'],
                ['id' => 'CB', 'name' => 'Cochabamba'],
                ['id' => 'SC', 'name' => 'Santa Cruz'],
                ['id' => 'OR', 'name' => 'Oruro'],
                ['id' => 'PT', 'name' => 'Potosí'],
                ['id' => 'TJ', 'name' => 'Tarija'],
                ['id' => 'CH', 'name' => 'Chuquisaca'],
                ['id' => 'BN', 'name' => 'Beni'],
                ['id' => 'PD', 'name' => 'Pando'],
            ]" option-value="id" option-label="name"
                icon="o-map-pin" />

            <x-select label="Sexo *" wire:model="sexo" :options="[['id' => 'M', 'name' => 'Masculino'], ['id' => 'F', 'name' => 'Femenino']]" option-value="id" option-label="name"
                icon="o-user-group" />
        </div>

        <x-slot:actions>
            <x-button label="¿Ya tienes cuenta?" class="btn-ghost" link="/login" />
            <x-button label="Registrarme" type="submit" icon="o-paper-airplane" class="btn-primary"
                spinner="register" />
        </x-slot:actions>
    </x-form>

    {{-- Información adicional --}}
    <div class="mt-6 text-center text-sm text-gray-600">
        <p>Al registrarte, aceptas nuestros términos y condiciones.</p>
        <p class="mt-2">Se te asignará automáticamente el rol de "Usuario".</p>
    </div>
</div>
