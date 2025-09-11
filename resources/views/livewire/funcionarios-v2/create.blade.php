<?php

use Livewire\Volt\Component;
use App\Models\Funcionario;
use App\Models\User;
use App\Models\Role;
use Mary\Traits\Toast;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    use Toast;

    // Propiedades del formulario
    public string $primer_nombre = '';
    public string $segundo_nombre = '';
    public string $primer_apellido = '';
    public string $segundo_apellido = '';
    public string $numero_carnet = '';
    public string $expedido = 'LP';
    public string $sexo = 'M';
    public string $grado_jerarquico = '';
    public string $direccion = '';
    public string $numero_celular = '';
    public string $correo_electronico = '';
    public string $numero_escalafon = '';
    public string $numero_cuenta_bancaria = '';
    public string $estado_funcionario = 'ACTIVO';

    // Propiedades para crear usuario
    public string $nombre_usuario = '';
    public string $password = '';
    public string $password_confirmation = '';
    public int $role_id = 3; // Usuario por defecto

    // Propiedades para valores personalizados de selects
    public string $expedido_custom = '';
    public string $sexo_custom = '';
    public string $grado_jerarquico_custom = '';
    public string $estado_funcionario_custom = '';

    // Opciones para selects
    public array $expedidoOptions = [
        'LP' => 'La Paz',
        'CB' => 'Cochabamba',
        'SC' => 'Santa Cruz',
        'OR' => 'Oruro',
        'PT' => 'Potosí',
        'TJ' => 'Tarija',
        'CH' => 'Chuquisaca',
        'BN' => 'Beni',
        'PD' => 'Pando',
        'OTRO' => 'Otro',
    ];

    public array $sexoOptions = [
        'M' => 'Masculino',
        'F' => 'Femenino',
        'O' => 'Otro',
    ];

    public array $gradoJerarquicoOptions = [
        'OFICIAL' => 'Oficial',
        'SUBOFICIAL' => 'Suboficial',
        'AGENTE' => 'Agente',
        'COMANDANTE' => 'Comandante',
        'TENIENTE' => 'Teniente',
        'CAPITAN' => 'Capitán',
        'CORONEL' => 'Coronel',
        'OTRO' => 'Otro',
    ];

    public array $estadoOptions = [
        'ACTIVO' => 'Activo',
        'SUSPENDIDO' => 'Suspendido',
        'BAJA' => 'Baja',
        'BAJA MEDICA' => 'Baja Médica',
        'DE VACACIONES' => 'De Vacaciones',
        'EN PERMISO' => 'En Permiso',
        'BAJA DEFINITIVA' => 'Baja Definitiva',
        'OTRO' => 'Otro',
    ];

    // Reglas de validación
    public function rules(): array
    {
        return [
            'primer_nombre' => ['required', 'string', 'max:50'],
            'segundo_nombre' => ['nullable', 'string', 'max:50'],
            'primer_apellido' => ['required', 'string', 'max:50'],
            'segundo_apellido' => ['nullable', 'string', 'max:50'],
            'numero_carnet' => ['required', 'string', 'max:20', 'unique:funcionarios,numero_carnet'],
            'expedido' => ['required', 'string', 'max:6'],
            'sexo' => ['required', 'string', 'max:1'],
            'grado_jerarquico' => ['required', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:100'],
            'numero_celular' => ['nullable', 'string', 'max:20'],
            'correo_electronico' => ['nullable', 'email', 'max:50', 'unique:funcionarios,correo_electronico'],
            'numero_escalafon' => ['nullable', 'string', 'max:20'],
            'numero_cuenta_bancaria' => ['nullable', 'string', 'max:20'],
            'estado_funcionario' => ['required', 'string', 'max:60'],
            'nombre_usuario' => ['required', 'string', 'max:50', 'unique:users,nombre_usuario'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
        ];
    }

    // Mensajes de validación
    public function messages(): array
    {
        return [
            'numero_carnet.unique' => 'El número de carnet ya está registrado.',
            'correo_electronico.unique' => 'El correo electrónico ya está registrado.',
            'nombre_usuario.unique' => 'El nombre de usuario ya está en uso.',
        ];
    }

    // Guardar funcionario
    public function save(): void
    {
        $data = $this->validate();
        // Manejo de selección "Otro" para valores personalizados
        if (isset($data['expedido']) && $data['expedido'] === 'OTRO') {
            if (!$this->expedido_custom) {
                $this->addError('expedido_custom', 'Debe ingresar un valor personalizado para Expedido.');
                return;
            }
            $data['expedido'] = $this->expedido_custom;
        }
        if (isset($data['sexo']) && $data['sexo'] === 'O') {
            if (!$this->sexo_custom) {
                $this->addError('sexo_custom', 'Debe ingresar un valor personalizado para Sexo.');
                return;
            }
            $data['sexo'] = $this->sexo_custom;
        }
        if (isset($data['grado_jerarquico']) && $data['grado_jerarquico'] === 'OTRO') {
            if (!$this->grado_jerarquico_custom) {
                $this->addError('grado_jerarquico_custom', 'Debe ingresar un valor personalizado para Grado Jerárquico.');
                return;
            }
            $data['grado_jerarquico'] = $this->grado_jerarquico_custom;
        }
        if (isset($data['estado_funcionario']) && $data['estado_funcionario'] === 'OTRO') {
            if (!$this->estado_funcionario_custom) {
                $this->addError('estado_funcionario_custom', 'Debe ingresar un valor personalizado para Estado del Funcionario.');
                return;
            }
            $data['estado_funcionario'] = $this->estado_funcionario_custom;
        }

        DB::transaction(function () use ($data) {
            // Crear funcionario
            $funcionario = Funcionario::create([
                'primer_nombre' => $data['primer_nombre'],
                'segundo_nombre' => $data['segundo_nombre'],
                'primer_apellido' => $data['primer_apellido'],
                'segundo_apellido' => $data['segundo_apellido'],
                'numero_carnet' => $data['numero_carnet'],
                'expedido' => $data['expedido'],
                'sexo' => $data['sexo'],
                'grado_jerarquico' => $data['grado_jerarquico'],
                'direccion' => $data['direccion'],
                'numero_celular' => $data['numero_celular'],
                'correo_electronico' => $data['correo_electronico'],
                'numero_escalafon' => $data['numero_escalafon'],
                'numero_cuenta_bancaria' => $data['numero_cuenta_bancaria'],
                'estado_funcionario' => $data['estado_funcionario'],
                'foto_perfil' => 'images/default.png', // Imagen por defecto
            ]);

            // Crear usuario
            User::create([
                'nombre_usuario' => $data['nombre_usuario'],
                'password' => Hash::make($data['password']),
                'funcionario_id' => $funcionario->id,
                'role_id' => $data['role_id'],
            ]);
        });

        $this->success('Funcionario y usuario registrados exitosamente.', position: 'toast-bottom');
        $this->redirect('/funcionarios', navigate: true);
    }

    // Obtener roles para el select según rol del usuario autenticado
    public function roles(): array
    {
        $userRole = Auth::user()->role->nombre_rol;
        $query = Role::query();

        if ($userRole === 'Superadministrador') {
            // Si ya existe un Superadministrador, no permitir crear otro
            $hasSuper = User::whereHas('role', fn($q) => $q->where('nombre_rol', 'Superadministrador'))->exists();
            if ($hasSuper) {
                $query->where('nombre_rol', '!=', 'Superadministrador');
            }
        } elseif ($userRole === 'Administrador') {
            // Administradores solo pueden crear usuarios
            $query->where('nombre_rol', 'Usuario');
        } else {
            // Otros roles no pueden crear usuarios
            return [];
        }

        return $query->get()->map(fn($role) => ['id' => $role->id, 'name' => $role->nombre_rol])->toArray();
    }
};
?>

<div>
    <x-header title="Registrar Nuevo Funcionario" subtitle="Complete la información del funcionario" separator
        progress-indicator>
        <x-slot:actions>
            <x-button label="Volver a la lista" link="/funcionarios" icon="o-arrow-left" class="btn-ghost" />
        </x-slot:actions>
    </x-header>

    <x-form wire:submit="save">
        <x-card title="Información Personal" shadow class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Primer Nombre --}}
                <x-input label="Primer Nombre *" wire:model="primer_nombre" icon="o-user" />

                {{-- Segundo Nombre --}}
                <x-input label="Segundo Nombre" wire:model="segundo_nombre" icon="o-user" />

                {{-- Primer Apellido --}}
                <x-input label="Primer Apellido *" wire:model="primer_apellido" icon="o-user" />

                {{-- Segundo Apellido --}}
                <x-input label="Segundo Apellido" wire:model="segundo_apellido" icon="o-user" />

                {{-- Número de Carnet --}}
                <x-input label="Número de Carnet *" wire:model="numero_carnet" icon="o-identification" />

                {{-- Expedido --}}
                <x-input label="Expedido" wire:model="expedido" icon="o-map-pin" list="expedidoList" />
                <datalist id="expedidoList">
                    @foreach ($expedidoOptions as $value => $label)
                        <option value="{{ $label }}"></option>
                    @endforeach
                </datalist>

                {{-- Sexo --}}
                <x-input label="Sexo" wire:model="sexo" icon="o-user-group" list="sexoList" />
                <datalist id="sexoList">
                    @foreach ($sexoOptions as $value => $label)
                        <option value="{{ $label }}"></option>
                    @endforeach
                </datalist>

                {{-- Correo Electrónico --}}
                <x-input label="Correo Electrónico" wire:model="correo_electronico" type="email" icon="o-envelope" />

                {{-- Número de Celular --}}
                <x-input label="Número de Celular" wire:model="numero_celular" icon="o-phone" />
            </div>

            {{-- Dirección --}}
            <x-textarea label="Dirección" wire:model="direccion" rows="2" class="mt-4" />
        </x-card>

        <x-card title="Información Laboral" shadow class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Grado Jerárquico --}}
                <x-input label="Grado Jerárquico" wire:model="grado_jerarquico" icon="o-briefcase" list="gradoList" />
                <datalist id="gradoList">
                    @foreach ($gradoJerarquicoOptions as $value => $label)
                        <option value="{{ $label }}"></option>
                    @endforeach
                </datalist>

                {{-- Número de Escalafón --}}
                <x-input label="Número de Escalafón" wire:model="numero_escalafon" icon="o-list-bullet" />

                {{-- Número de Cuenta Bancaria --}}
                <x-input label="Número de Cuenta Bancaria" wire:model="numero_cuenta_bancaria" icon="o-credit-card" />

                {{-- Estado del Funcionario --}}
                <x-input label="Estado del Funcionario" wire:model="estado_funcionario" icon="o-exclamation-circle"
                    list="estadoList" />
                <datalist id="estadoList">
                    @foreach ($estadoOptions as $value => $label)
                        <option value="{{ $label }}"></option>
                    @endforeach
                </datalist>
            </div>
        </x-card>

        <x-card title="Usuario del Sistema" shadow class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nombre de Usuario --}}
                <x-input label="Nombre de Usuario *" wire:model="nombre_usuario" icon="o-user-circle" />

                {{-- Contraseña --}}
                <x-input label="Contraseña *" wire:model="password" type="password" icon="o-key" />

                {{-- Confirmar Contraseña --}}
                <x-input label="Confirmar Contraseña *" wire:model="password_confirmation" type="password"
                    icon="o-key" />

                {{-- Rol --}}
                <x-select label="Rol *" wire:model="role_id" :options="$this->roles()" option-value="id" option-label="name"
                    icon="o-shield-check" />
            </div>
        </x-card>

        <div class="flex justify-end gap-4">
            <x-button label="Cancelar" link="/funcionarios" class="btn-ghost" />
            <x-button label="Guardar Funcionario" type="submit" icon="o-check" class="btn-primary" spinner="save" />
        </div>
    </x-form>
</div>
