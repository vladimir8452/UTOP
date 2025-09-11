<?php

use Livewire\Volt\Component;
use App\Models\Cargo;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Cargo $cargo;
    public string $nombre_cargo = '';
    public string $descripcion = '';

    public function rules(): array
    {
        return [
            'nombre_cargo' => 'required|string|max:255|unique:cargos,nombre_cargo,' . $this->cargo->id,
            'descripcion' => 'nullable|string|max:1000'
        ];
    }

    public function save(): void
    {
        $this->validate();

        $this->cargo->update([
            'nombre_cargo' => $this->nombre_cargo,
            'descripcion' => $this->descripcion
        ]);

        $this->success("Cargo '{$this->cargo->nombre_cargo}' actualizado correctamente.", position: 'toast-bottom');
        $this->redirectRoute('cargos.index');
    }

    public function mount(Cargo $cargo): void
    {
        $this->cargo = $cargo;
        $this->nombre_cargo = $this->cargo->nombre_cargo;
        $this->descripcion = $this->cargo->descripcion ?? '';
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Editar Cargo: {{ $cargo->nombre_cargo }}" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/cargos" icon="o-arrow-left" class="btn-outline" />
        </x-slot:actions>
    </x-header>

    <!-- FORM -->
    <x-form wire:submit="save">
        <x-card title="Información del Cargo" shadow separator>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="lg:col-span-2">
                    <x-input 
                        label="Nombre del Cargo" 
                        wire:model="nombre_cargo" 
                        placeholder="Ej: Director General, Jefe de Recursos Humanos..." 
                        required 
                        hint="Nombre oficial del cargo"
                    />
                </div>
                
                <div class="lg:col-span-2">
                    <x-textarea 
                        label="Descripción" 
                        wire:model="descripcion" 
                        placeholder="Descripción detallada de las funciones y responsabilidades del cargo..."
                        rows="4"
                        hint="Opcional: Describe las principales funciones del cargo"
                    />
                </div>
            </div>

            <x-slot:actions>
                <x-button label="Cancelar" link="/cargos" />
                <x-button label="Actualizar Cargo" type="submit" icon="o-check" spinner="save" class="btn-primary" />
            </x-slot:actions>
        </x-card>
    </x-form>

    <!-- INFO ADICIONAL -->
    <x-card title="Información Adicional" class="mt-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <x-stat 
                title="Funcionarios Asignados" 
                value="{{ $cargo->funcionarios()->count() }}" 
                icon="o-user-group" 
                color="text-primary" 
            />
            <x-stat 
                title="Fecha de Creación" 
                value="{{ $cargo->created_at->format('d/m/Y') }}" 
                icon="o-calendar" 
                color="text-info" 
            />
            <x-stat 
                title="Última Actualización" 
                value="{{ $cargo->updated_at->format('d/m/Y') }}" 
                icon="o-clock" 
                color="text-warning" 
            />
        </div>
    </x-card>
</div>
