<?php

use Livewire\Volt\Component;
use App\Models\Funcionario;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public Funcionario $funcionario;
    public $usuarioFuncionario; // Usuario asociado al funcionario
    public $usuarioAutenticado; // Usuario actualmente autenticado

    public function mount(Funcionario $funcionario): void
    {
        $this->funcionario = $funcionario;
        $this->usuarioAutenticado = Auth::user(); // Usuario autenticado
        $this->usuarioFuncionario = User::where('funcionario_id', $funcionario->id)->first(); // Usuario del funcionario
    }
};
?>

<div class="space-y-6">

    <!-- Header -->
    <x-header title="Detalle del Funcionario" subtitle="Información completa del funcionario seleccionado" separator
        progress-indicator>
        <x-slot:actions>
            <x-button label="Volver a la lista" link="/funcionarios" icon="o-arrow-left" class="btn-ghost" />
            <x-button label="Editar" icon="o-pencil-square" link="/funcionarios/{{ $funcionario->id }}/edit"
                class="btn-primary" />
        </x-slot:actions>
    </x-header>

    <!-- Información del Usuario del Sistema asociado al Funcionario -->
    @if ($usuarioFuncionario)
        <x-card title="Usuario del Sistema" shadow>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="flex items-center space-x-3">
                    <x-icon name="o-user" class="w-6 h-6 text-primary" />
                    <span><strong>Nombre de usuario:</strong> {{ $usuarioFuncionario->nombre_usuario }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <x-icon name="o-shield-check" class="w-6 h-6 text-primary" />
                    <span><strong>Rol:</strong> {{ $usuarioFuncionario->role->nombre_rol ?? 'No asignado' }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <x-icon name="o-calendar" class="w-6 h-6 text-primary" />
                    <span><strong>Registrado:</strong> {{ $usuarioFuncionario->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </x-card>
    @else
        <x-card title="Usuario del Sistema" shadow>
            <div class="text-center text-gray-500 py-4">
                <x-icon name="o-exclamation-circle" class="w-12 h-12 text-warning mx-auto mb-2" />
                <p>Este funcionario no tiene una cuenta de usuario asociada en el sistema.</p>
            </div>
        </x-card>
    @endif

    <!-- Información Personal del Funcionario -->
    <x-card title="Información Personal del Funcionario" shadow>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="flex items-center space-x-3">
                <x-icon name="o-user" class="w-6 h-6 text-primary" />
                <span><strong>Nombre:</strong> {{ $funcionario->primer_nombre }}
                    {{ $funcionario->segundo_nombre }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-identification" class="w-6 h-6 text-primary" />
                <span><strong>Apellidos:</strong> {{ $funcionario->primer_apellido }}
                    {{ $funcionario->segundo_apellido }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-credit-card" class="w-6 h-6 text-primary" />
                <span><strong>Carnet:</strong> {{ $funcionario->numero_carnet }} - {{ $funcionario->expedido }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-user-circle" class="w-6 h-6 text-primary" />
                <span><strong>Sexo:</strong> {{ $funcionario->sexo === 'M' ? 'Masculino' : 'Femenino' }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-envelope" class="w-6 h-6 text-primary" />
                <span><strong>Correo:</strong> {{ $funcionario->correo_electronico }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-device-phone-mobile" class="w-6 h-6 text-primary" />
                <span><strong>Celular:</strong> {{ $funcionario->numero_celular }}</span>
            </div>
            <div class="flex items-center space-x-3 md:col-span-2">
                <x-icon name="o-home" class="w-6 h-6 text-primary" />
                <span><strong>Dirección:</strong> {{ $funcionario->direccion }}</span>
            </div>
        </div>
    </x-card>

    <!-- Información Laboral -->
    <x-card title="Información Laboral" shadow>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="flex items-center space-x-3">
                <x-icon name="o-briefcase" class="w-6 h-6 text-primary" />
                <span><strong>Grado Jerárquico:</strong> {{ $funcionario->grado_jerarquico }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-academic-cap" class="w-6 h-6 text-primary" />
                <span><strong>Escalafón:</strong> {{ $funcionario->numero_escalafon ?? 'No registrado' }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <x-icon name="o-banknotes" class="w-6 h-6 text-primary" />
                <span><strong>Cuenta Bancaria:</strong> {{ $funcionario->numero_cuenta_bancaria }}</span>
            </div>
        </div>
    </x-card>

    <!-- Estado -->
    <x-card title="Estado del Funcionario" shadow>
        <div class="flex items-center space-x-3">
            <x-icon name="o-check-circle" class="w-6 h-6 text-primary" />
            <span><strong>Estado:</strong> {{ $funcionario->estado_funcionario }}</span>
        </div>
    </x-card>

    <!-- Cargos Asignados -->
    <x-card title="Cargos Asignados" shadow>
        <x-slot:actions>
            <x-button label="Asignar Cargo" link="/asignaciones/create/{{ $funcionario->id }}" icon="o-plus" class="btn-primary btn-sm" />
        </x-slot:actions>
        
        @if($funcionario->cargos->count() > 0)
            <div class="space-y-4">
                @foreach($funcionario->cargos as $cargo)
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold text-lg text-gray-900">{{ $cargo->nombre_cargo }}</h4>
                                <p class="text-gray-600 mt-1">{{ $cargo->descripcion ?: 'Sin descripción' }}</p>
                                @if($cargo->pivot->tipo_area)
                                    <x-badge value="{{ $cargo->pivot->tipo_area }}" class="badge-outline mt-2" />
                                @endif
                                <p class="text-sm text-gray-500 mt-2">
                                    <strong>Asignado:</strong> {{ $cargo->pivot->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="flex gap-2 ml-4">
                                <x-button 
                                    icon="o-pencil" 
                                    link="/asignaciones/{{ $funcionario->id }}/{{ $cargo->id }}/edit" 
                                    spinner 
                                    class="btn-ghost btn-sm" 
                                    tooltip="Editar asignación"
                                />
                                <x-button 
                                    icon="o-eye" 
                                    link="/cargos/{{ $cargo->id }}/show" 
                                    spinner 
                                    class="btn-ghost btn-sm" 
                                    tooltip="Ver detalles del cargo"
                                />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <x-icon name="o-briefcase" class="w-16 h-16 mx-auto text-gray-300 mb-4" />
                <h3 class="text-lg font-medium text-gray-900 mb-2">Sin cargos asignados</h3>
                <p class="text-gray-500 mb-4">Este funcionario no tiene cargos asignados actualmente.</p>
                <x-button label="Asignar Cargo" link="/asignaciones/create/{{ $funcionario->id }}" icon="o-plus" class="btn-primary" />
            </div>
        @endif
    </x-card>

</div>
