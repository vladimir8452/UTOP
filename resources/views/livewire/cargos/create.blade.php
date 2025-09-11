<?php

use Livewire\Volt\Component;
use App\Models\Cargo;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public string $nombre_cargo = '';
    public string $descripcion = '';

    public function rules(): array
    {
        return [
            'nombre_cargo' => 'required|string|max:255|unique:cargos,nombre_cargo',
            'descripcion' => 'nullable|string|max:1000'
        ];
    }

    public function save(): void
    {
        $this->validate();

        $cargo = Cargo::create([
            'nombre_cargo' => $this->nombre_cargo,
            'descripcion' => $this->descripcion
        ]);

        $this->success("Cargo '{$cargo->nombre_cargo}' creado correctamente.", position: 'toast-bottom');
        $this->redirectRoute('cargos.index');
    }

    public function mount(): void
    {
        //
    }
}; ?>

<div>
    <!-- HEADER -->
    <x-header title="Crear Nuevo Cargo" separator>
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
                <x-button label="Crear Cargo" type="submit" icon="o-check" spinner="save" class="btn-primary" />
            </x-slot:actions>
        </x-card>
    </x-form>
</div>
