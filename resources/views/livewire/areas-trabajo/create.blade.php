<?php

use App\Models\Funcionario;
use App\Models\Cargo;
use App\Models\FuncionarioCargo;
use Livewire\Volt\Component;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;
    
    public $funcionario_id;
    public $cargo_id;
    public $tipo_area;
    public bool $confirming = false;

    public $areasOptions = [
        'Administrativa', 'Operativa', 'Técnica', 'Comercial', 'Producción',
        'Calidad', 'Logística', 'Recursos Humanos', 'Financiera', 'TI/Sistemas'
    ];

    public function mount()
    {
        if (request()->has('funcionario_id')) {
            $this->funcionario_id = request('funcionario_id');
        }
    }

    public function confirmSave()
    {
        $this->validate([
            'funcionario_id' => 'required|exists:funcionarios,id',
            'cargo_id' => 'required|exists:cargos,id',
            'tipo_area' => 'required|string|max:255'
        ]);

        $this->confirming = true;
    }

    public function save()
    {
        try {
            $existing = FuncionarioCargo::where('funcionario_id', $this->funcionario_id)
                ->where('cargo_id', $this->cargo_id)
                ->first();

            if ($existing) {
                $this->error('Este funcionario ya tiene asignado este cargo');
                $this->confirming = false;
                return;
            }

            FuncionarioCargo::create([
                'funcionario_id' => $this->funcionario_id,
                'cargo_id' => $this->cargo_id,
                'tipo_area' => $this->tipo_area,
            ]);

            $this->success('Asignación creada correctamente');
            $this->redirect(route('areas-trabajo.index'), navigate: true);

        } catch (\Exception $e) {
            $this->error('Error al crear la asignación: ' . $e->getMessage());
            $this->confirming = false;
        }
    }

    public function funcionarios()
    {
        return Funcionario::orderBy('primer_nombre')->orderBy('primer_apellido')->get();
    }

    public function cargos()
    {
        return Cargo::orderBy('nombre')->get();
    }

    public function with(): array
    {
        return [
            'funcionarios' => $this->funcionarios(),
            'cargos' => $this->cargos()
        ];
    }
};
?>

<div>
    <x-mary-header title="Asignar Cargo y Área" subtitle="Asigne un cargo y área de trabajo a un funcionario" />

    <x-mary-card>
        <form wire:submit.prevent="confirmSave">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-mary-label for="funcionario_id" value="Funcionario" />
                    <x-mary-select id="funcionario_id" wire:model="funcionario_id" placeholder="Seleccione un funcionario"
                        :options="$funcionarios" option-label="nombre_completo" option-value="id" clearable required />
                    <x-mary-input-error for="funcionario_id" class="mt-2" />
                </div>

                <div>
                    <x-mary-label for="cargo_id" value="Cargo" />
                    <x-mary-select id="cargo_id" wire:model="cargo_id" placeholder="Seleccione un cargo"
                        :options="$cargos" option-label="nombre" option-value="id" clearable required />
                    <x-mary-input-error for="cargo_id" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-mary-label for="tipo_area" value="Tipo de Área" />
                    <x-mary-select id="tipo_area" wire:model="tipo_area" placeholder="Seleccione el tipo de área"
                        :options="$areasOptions" clearable required />
                    <x-mary-input-error for="tipo_area" class="mt-2" />
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-8">
                <x-mary-button label="Cancelar" link="{{ route('areas-trabajo.index') }}" />
                <x-mary-button label="Guardar Asignación" type="submit" class="btn-primary" spinner="confirmSave" />
            </div>
        </form>
    </x-mary-card>

    <!-- Modal de confirmación -->
    <x-modal wire:model="confirming" title="Confirmar asignación" persistent separator>
        <p>¿Está seguro de que desea asignar este cargo y área al funcionario seleccionado?</p>

        <x-slot:actions>
            <x-mary-button label="Cancelar" @click="$wire.confirming = false" />
            <x-mary-button label="Confirmar" class="btn-primary" wire:click="save" spinner="save" />
        </x-slot:actions>
    </x-modal>
</div>