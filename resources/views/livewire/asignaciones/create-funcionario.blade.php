<?php

use Livewire\Volt\Component;
use App\Models\Funcionario;
use App\Models\Cargo;
use App\Models\FuncionarioCargo;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Funcionario $funcionario;
    public string $cargo_id = '';
    public string $tipo_area = '';

    public function rules(): array
    {
        return [
            'cargo_id' => 'required|exists:cargos,id',
            'tipo_area' => 'nullable|string|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'cargo_id.required' => 'Debe seleccionar un cargo.',
            'cargo_id.exists' => 'El cargo seleccionado no existe.'
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Verificar que no exista ya la asignación
        $existeAsignacion = FuncionarioCargo::where('funcionario_id', $this->funcionario->id)
            ->where('cargo_id', $this->cargo_id)
            ->exists();

        if ($existeAsignacion) {
            $this->error('El funcionario ya está asignado a este cargo.', position: 'toast-bottom');
            return;
        }

        $asignacion = FuncionarioCargo::create([
            'funcionario_id' => $this->funcionario->id,
            'cargo_id' => $this->cargo_id,
            'tipo_area' => $this->tipo_area ?: null
        ]);

        $cargo = Cargo::find($this->cargo_id);

        $this->success("Cargo '{$cargo->nombre_cargo}' asignado correctamente a {$this->funcionario->nombre_completo}.", position: 'toast-bottom');
        $this->redirect("/funcionarios/{$this->funcionario->id}/show");
    }

    public function getCargos()
    {
        // Obtener cargos que no están asignados a este funcionario
        $cargosAsignados = $this->funcionario->cargos()->pluck('cargos.id');
        
        return Cargo::whereNotIn('id', $cargosAsignados)
            ->orderBy('nombre_cargo')
            ->get();
    }

    public function mount(Funcionario $funcionario): void
    {
        $this->funcionario = $funcionario;
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Asignar Cargo a {{ $funcionario->nombre_completo }}" separator>
        <x-slot:actions>
            <x-button label="Volver al Funcionario" link="/funcionarios/{{ $funcionario->id }}/show" icon="o-arrow-left" class="btn-outline" />
        </x-slot:actions>
    </x-header>

    <!-- INFORMACIÓN DEL FUNCIONARIO -->
    <x-card title="Información del Funcionario" class="mb-6">
        <div class="flex items-center gap-4">
            @if($funcionario->foto_perfil)
                <x-avatar image="{{ Storage::url($funcionario->foto_perfil) }}" class="!w-16 !h-16" />
            @else
                <x-avatar label="{{ substr($funcionario->primer_nombre, 0, 1) }}{{ substr($funcionario->primer_apellido, 0, 1) }}" class="!w-16 !h-16" />
            @endif
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $funcionario->nombre_completo }}</h3>
                <p class="text-gray-600">{{ $funcionario->numero_carnet }} - {{ $funcionario->grado_jerarquico }}</p>
                <p class="text-sm text-gray-500">{{ $funcionario->correo_electronico }}</p>
            </div>
        </div>
    </x-card>

    <!-- FORM -->
    <x-form wire:submit="save">
        <x-card title="Nueva Asignación de Cargo" shadow separator>
            @if($this->getCargos()->count() > 0)
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="lg:col-span-1">
                        <x-select
                            label="Cargo"
                            wire:model="cargo_id"
                            :options="$this->getCargos()"
                            option-value="id"
                            option-label="nombre_cargo"
                            placeholder="Seleccione un cargo..."
                            required
                            hint="Solo se muestran cargos no asignados a este funcionario"
                        />
                    </div>
                    
                    <div class="lg:col-span-1">
                        <x-input 
                            label="Tipo de Área" 
                            wire:model="tipo_area" 
                            placeholder="Ej: Administrativa, Operativa, Técnica..." 
                            hint="Opcional: Especifica el tipo de área de trabajo"
                        />
                    </div>
                </div>

                <x-slot:actions>
                    <x-button label="Cancelar" link="/funcionarios/{{ $funcionario->id }}/show" />
                    <x-button label="Asignar Cargo" type="submit" icon="o-check" spinner="save" class="btn-primary" />
                </x-slot:actions>
            @else
                <div class="text-center py-8">
                    <x-icon name="o-exclamation-triangle" class="w-16 h-16 mx-auto text-yellow-300 mb-4" />
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No hay cargos disponibles</h3>
                    <p class="text-gray-500 mb-4">Este funcionario ya tiene asignados todos los cargos disponibles.</p>
                    <x-button label="Volver al Funcionario" link="/funcionarios/{{ $funcionario->id }}/show" icon="o-arrow-left" class="btn-outline" />
                </div>
            @endif
        </x-card>
    </x-form>

    <!-- CARGOS ACTUALES -->
    @if($funcionario->cargos->count() > 0)
        <x-card title="Cargos Actuales" class="mt-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($funcionario->cargos as $cargo)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h4 class="font-semibold text-gray-900 mb-2">{{ $cargo->nombre_cargo }}</h4>
                        <p class="text-sm text-gray-600 mb-2">{{ Str::limit($cargo->descripcion, 60) }}</p>
                        @if($cargo->pivot->tipo_area)
                            <x-badge value="{{ $cargo->pivot->tipo_area }}" class="badge-outline" />
                        @endif
                        <p class="text-xs text-gray-500 mt-2">
                            Asignado: {{ $cargo->pivot->created_at->format('d/m/Y') }}
                        </p>
                    </div>
                @endforeach
            </div>
        </x-card>
    @endif
</div>
