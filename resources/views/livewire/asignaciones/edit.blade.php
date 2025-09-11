<?php

use Livewire\Volt\Component;
use App\Models\Funcionario;
use App\Models\Cargo;
use App\Models\FuncionarioCargo;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public FuncionarioCargo $funcionarioCargo;
    public string $funcionario_id = '';
    public string $cargo_id = '';
    public string $tipo_area = '';

    public function rules(): array
    {
        return [
            'funcionario_id' => 'required|exists:funcionarios,id',
            'cargo_id' => 'required|exists:cargos,id',
            'tipo_area' => 'nullable|string|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'funcionario_id.required' => 'Debe seleccionar un funcionario.',
            'cargo_id.required' => 'Debe seleccionar un cargo.',
            'funcionario_id.exists' => 'El funcionario seleccionado no existe.',
            'cargo_id.exists' => 'El cargo seleccionado no existe.'
        ];
    }

    public function save(): void
    {
        $this->validate();

        // Verificar que no exista ya la asignación (excepto la actual)
        $existeAsignacion = FuncionarioCargo::where('funcionario_id', $this->funcionario_id)
            ->where('cargo_id', $this->cargo_id)
            ->where('id', '!=', $this->funcionarioCargo->id)
            ->exists();

        if ($existeAsignacion) {
            $this->error('El funcionario ya está asignado a este cargo.', position: 'toast-bottom');
            return;
        }

        $this->funcionarioCargo->update([
            'funcionario_id' => $this->funcionario_id,
            'cargo_id' => $this->cargo_id,
            'tipo_area' => $this->tipo_area ?: null
        ]);

        $funcionario = Funcionario::find($this->funcionario_id);
        $cargo = Cargo::find($this->cargo_id);

        $this->success("Asignación de '{$funcionario->nombre_completo}' al cargo '{$cargo->nombre_cargo}' actualizada correctamente.", position: 'toast-bottom');
        $this->redirectRoute('asignaciones.index');
    }

    public function getFuncionarios()
    {
        return Funcionario::where(function ($q) {
            $q->where('estado_funcionario', 'ACTIVO');
            if ($this->funcionario_id) {
                $q->orWhere('id', $this->funcionario_id);
            }
        })
        ->orderBy('primer_nombre')
        ->orderBy('primer_apellido')
        ->get()
        ->map(function ($funcionario) {
            return [
                'id' => $funcionario->id,
                'name' => $funcionario->nombre_completo . ' - ' . $funcionario->numero_carnet,
                'avatar' => $funcionario->foto_perfil ? Storage::url($funcionario->foto_perfil) : null
            ];
        });
    }

    public function getCargos()
    {
        return Cargo::orderBy('nombre_cargo')->get();
    }

    public function mount(FuncionarioCargo $funcionarioCargo): void
    {
        $this->funcionarioCargo = $funcionarioCargo;
        $this->funcionario_id = (string) $this->funcionarioCargo->funcionario_id;
        $this->cargo_id = (string) $this->funcionarioCargo->cargo_id;
        $this->tipo_area = $this->funcionarioCargo->tipo_area ?? '';
    }

    // Inactivate the assignment without deleting the record
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Editar Asignación" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/asignaciones" icon="o-arrow-left" class="btn-outline" />
        </x-slot:actions>
    </x-header>

    <!-- FORM -->
    <x-form wire:submit="save">
        <x-card title="Información de la Asignación" shadow separator>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="lg:col-span-2">
                    <x-choices
                        label="Funcionario"
                        wire:model="funcionario_id"
                        :options="$this->getFuncionarios()"
                        option-value="id"
                        option-label="name"
                        option-avatar="avatar"
                        placeholder="Seleccione un funcionario..."
                        searchable
                        single
                        required
                        hint="Solo se muestran funcionarios activos"
                    />
                </div>
                
                <div class="lg:col-span-1">
                    <x-select
                        label="Cargo"
                        wire:model="cargo_id"
                        :options="$this->getCargos()"
                        option-value="id"
                        option-label="nombre_cargo"
                        placeholder="Seleccione un cargo..."
                        required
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
                <x-button label="Cancelar" link="/asignaciones" />
                <x-button label="Actualizar Asignación" type="submit" icon="o-check" spinner="save" class="btn-primary" />
            </x-slot:actions>
        </x-card>
    </x-form>

    <!-- INFORMACIÓN ADICIONAL -->
    <x-card title="Información de la Asignación" class="mt-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <x-stat 
                title="Fecha de Creación" 
                value="{{ $funcionarioCargo->created_at->format('d/m/Y H:i') }}" 
                icon="o-calendar" 
                color="text-info" 
            />
            <x-stat 
                title="Última Actualización" 
                value="{{ $funcionarioCargo->updated_at->format('d/m/Y H:i') }}" 
                icon="o-clock" 
                color="text-warning" 
            />
            <x-stat 
                title="ID de Asignación" 
                value="{{ $funcionarioCargo->id }}" 
                icon="o-hashtag" 
                color="text-gray-500" 
            />
        </div>
    </x-card>

    <!-- INFORMACIÓN ADICIONAL -->
    <x-card title="Información Importante" class="mt-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start">
                <x-icon name="o-information-circle" class="w-5 h-5 text-blue-500 mt-0.5 mr-3" />
                <div class="text-sm text-blue-800">
                    <p class="font-medium mb-2">Consideraciones sobre las asignaciones:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Un funcionario puede tener múltiples cargos asignados</li>
                        <li>Solo se pueden asignar funcionarios con estado "ACTIVO"</li>
                        <li>El tipo de área es opcional pero recomendado para mejor organización</li>
                        <li>No se pueden crear asignaciones duplicadas (mismo funcionario y mismo cargo)</li>
                    </ul>
                </div>
            </div>
        </div>
    </x-card>
</div>
