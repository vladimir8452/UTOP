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

new class extends Component {
    use Toast;

    public Funcionario $funcionario;
    public ?User $usuarioFuncionario = null;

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

    // Propiedades para el usuario
    public bool $tiene_usuario = false;
    public string $nombre_usuario = '';
    public string $password = '';
    public string $password_confirmation = '';
    public int $role_id = 3;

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
    ];

    public array $sexoOptions = [
        'M' => 'Masculino',
        'F' => 'Femenino',
    ];

    public array $estadoOptions = [
        'ACTIVO' => 'Activo',
        'INACTIVO' => 'Inactivo',
        'SUSPENDIDO' => 'Suspendido',
        'BAJA' => 'Baja Definitiva',
    ];

    public function mount(Funcionario $funcionario): void
    {
        $this->funcionario = $funcionario;
        $this->usuarioFuncionario = User::where('funcionario_id', $funcionario->id)->first();
        $this->tiene_usuario = !is_null($this->usuarioFuncionario);

        // Llenar los campos con los datos del funcionario
        $this->primer_nombre = $funcionario->primer_nombre;
        $this->segundo_nombre = $funcionario->segundo_nombre ?? '';
        $this->primer_apellido = $funcionario->primer_apellido;
        $this->segundo_apellido = $funcionario->segundo_apellido ?? '';
        $this->numero_carnet = $funcionario->numero_carnet;
        $this->expedido = $funcionario->expedido;
        $this->sexo = $funcionario->sexo;
        $this->grado_jerarquico = $funcionario->grado_jerarquico;
        $this->direccion = $funcionario->direccion ?? '';
        $this->numero_celular = $funcionario->numero_celular ?? '';
        $this->correo_electronico = $funcionario->correo_electronico ?? '';
        $this->numero_escalafon = $funcionario->numero_escalafon ?? '';
        $this->numero_cuenta_bancaria = $funcionario->numero_cuenta_bancaria ?? '';
        $this->estado_funcionario = $funcionario->estado_funcionario;

        // Llenar datos del usuario si existe
        if ($this->tiene_usuario) {
            $this->nombre_usuario = $this->usuarioFuncionario->nombre_usuario;
            $this->role_id = $this->usuarioFuncionario->role_id;
        }
    }

    // Reglas de validación
    public function rules(): array
    {
        $rules = [
            'primer_nombre' => ['required', 'string', 'max:50'],
            'segundo_nombre' => ['nullable', 'string', 'max:50'],
            'primer_apellido' => ['required', 'string', 'max:50'],
            'segundo_apellido' => ['nullable', 'string', 'max:50'],
            'numero_carnet' => ['required', 'string', 'max:20', 'unique:funcionarios,numero_carnet,' . $this->funcionario->id],
            'expedido' => ['required', 'string', 'max:6'],
            'sexo' => ['required', 'string', 'max:1'],
            'grado_jerarquico' => ['required', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:100'],
            'numero_celular' => ['nullable', 'string', 'max:20'],
            'correo_electronico' => ['nullable', 'email', 'max:50', 'unique:funcionarios,correo_electronico,' . $this->funcionario->id],
            'numero_escalafon' => ['nullable', 'string', 'max:20'],
            'numero_cuenta_bancaria' => ['nullable', 'string', 'max:20'],
            'estado_funcionario' => ['required', 'string', 'max:60'],
        ];

        if ($this->tiene_usuario) {
            $rules += [
                'nombre_usuario' => ['required', 'string', 'max:50', 'unique:users,nombre_usuario,' . $this->usuarioFuncionario->id],
                'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
                'role_id' => ['required', 'exists:roles,id'],
            ];
        }

        return $rules;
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

    // Actualizar funcionario
    public function update(): void
    {
        $data = $this->validate();

        DB::transaction(function () use ($data) {
            // Actualizar datos del funcionario
            $this->funcionario->update([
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
            ]);

            // Si el usuario ya existía, actualizar sus datos
            if ($this->tiene_usuario) {
                $userData = [
                    'nombre_usuario' => $data['nombre_usuario'],
                    'role_id' => $data['role_id'],
                ];
                // Actualizar contraseña si se proporcionó
                if (!empty($data['password'])) {
                    $userData['password'] = Hash::make($data['password']);
                }
                $this->usuarioFuncionario->update($userData);
            } else {
                // Crear nuevo usuario
                User::create([
                    'nombre_usuario' => $data['nombre_usuario'],
                    'password' => Hash::make($data['password']),
                    'funcionario_id' => $this->funcionario->id,
                    'role_id' => $data['role_id'],
                ]);
            }
        });

        $this->success('Funcionario actualizado exitosamente.', position: 'toast-bottom');
        $this->redirect('/funcionarios', navigate: true);
    }

    // Obtener roles para el select según rol del usuario autenticado
    public function roles(): array
    {
        $userRole = Auth::user()->role->nombre_rol;
        $query = Role::query();

        if ($userRole === 'Superadministrador') {
            // Superadministrador puede asignar cualquier rol excepto Superadministrador si ya existe uno
            $hasSuper = User::whereHas('role', fn($q) => $q->where('nombre_rol', 'Superadministrador'))->where('id', '!=', $this->usuarioFuncionario?->id)->exists();
            if ($hasSuper) {
                $query->where('nombre_rol', '!=', 'Superadministrador');
            }
        } elseif ($userRole === 'Administrador') {
            // Administradores solo pueden asignar rol de Usuario
            $query->where('nombre_rol', 'Usuario');
        } else {
            // Otros roles no pueden asignar roles
            return [];
        }

        return $query->get()->map(fn($role) => ['id' => $role->id, 'name' => $role->nombre_rol])->toArray();
    }
};
?>

<div>
    <x-header title="Editar Funcionario" subtitle="Modifique la información del funcionario" separator progress-indicator>
        <x-slot:actions>
            <x-button label="Volver a la lista" link="/funcionarios" icon="o-arrow-left" class="btn-ghost" />
        </x-slot:actions>
    </x-header>

    <x-form wire:submit="update">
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
                <div>
                    <label for="expedido" class="label"><span class="label-text">Expedido</span></label>
                    <select id="expedido" wire:model="expedido" class="select select-bordered w-full">
                        @foreach($expedidoOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Sexo --}}
                <div>
                    <label for="sexo" class="label"><span class="label-text">Sexo</span></label>
                    <select id="sexo" wire:model="sexo" class="select select-bordered w-full">
                        @foreach($sexoOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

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
                <x-input label="Grado Jerárquico *" wire:model="grado_jerarquico" icon="o-briefcase" />

                {{-- Número de Escalafón --}}
                <x-input label="Número de Escalafón" wire:model="numero_escalafon" icon="o-list-bullet" />

                {{-- Número de Cuenta Bancaria --}}
                <x-input label="Número de Cuenta Bancaria" wire:model="numero_cuenta_bancaria" icon="o-credit-card" />

                {{-- Estado del Funcionario --}}
                <div>
                    <label for="estado_funcionario" class="label"><span class="label-text">Estado del Funcionario</span></label>
                    <select id="estado_funcionario" wire:model="estado_funcionario" class="select select-bordered w-full">
                        @foreach($estadoOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </x-card>

        <!-- Sección Usuario del Sistema: crear o editar -->
        <x-card title="Usuario del Sistema" shadow class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nombre de Usuario --}}
                <x-input label="Nombre de Usuario *" wire:model="nombre_usuario" icon="o-user-circle" />

                {{-- Contraseña --}}
                <x-input label="Contraseña {{ $tiene_usuario ? '(nueva)' : '*' }}" wire:model="password" type="password"
                    icon="o-key"
                    hint="{{ $tiene_usuario ? 'Dejar en blanco para no cambiar' : 'Establecer contraseña' }}" />

                {{-- Confirmar Contraseña --}}
                <x-input label="Confirmar Contraseña {{ $tiene_usuario ? '' : '*' }}" wire:model="password_confirmation"
                    type="password" icon="o-key" />

                {{-- Rol --}}
                <x-select label="Rol *" wire:model="role_id" :options="$this->roles()" option-value="id" option-label="name"
                    icon="o-shield-check" />
            </div>
        </x-card>

        <div class="flex justify-end gap-4">
            <x-button label="Cancelar" link="/funcionarios" class="btn-ghost" />
            <x-button label="Actualizar Funcionario" type="submit" icon="o-check" class="btn-primary"
                spinner="update" />
        </div>
    </x-form>
</div>
