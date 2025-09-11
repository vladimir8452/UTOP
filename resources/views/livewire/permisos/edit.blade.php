<?php

use Livewire\Volt\Component;
use App\Models\Permiso;
use Mary\Traits\Toast;

new class extends Component {
    use Toast;

    public Permiso $permiso;
    public string $tipo_permiso;
    public $fecha_inicio;
    public $fecha_fin;
    public ?string $descripcion = '';

    public function mount(Permiso $permiso): void
    {
        $this->permiso = $permiso;
        $this->tipo_permiso = $permiso->tipo_permiso;
        $this->fecha_inicio = $permiso->fecha_inicio->format('Y-m-d');
        $this->fecha_fin = $permiso->fecha_fin->format('Y-m-d');
        $this->descripcion = $permiso->descripcion ?? '';
    }

    public function rules(): array
    {
        return [
            'tipo_permiso' => 'required|string|max:60',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'descripcion' => 'nullable|string',
        ];
    }

    public function save(): void
    {
        $this->validate();
        $this->permiso->update([
            'tipo_permiso' => $this->tipo_permiso,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'descripcion' => $this->descripcion,
        ]);
        $this->success('Permiso actualizado.', position: 'toast-bottom');
        $this->redirectRoute('permisos.index');
    }
}; ?>

<div>
    <x-header title="Editar Permiso" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/permisos" icon="o-arrow-left" />
        </x-slot:actions>
    </x-header>

    <x-form wire:submit="save">
        <x-card title="Datos de Permiso" shadow separator>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="lg:col-span-2">
                    <x-input label="Tipo de Permiso" wire:model="tipo_permiso" required />
                </div>
                <div class="lg:col-span-1">
                    <x-input
                        type="date"
                        label="Fecha Inicio"
                        wire:model="fecha_inicio"
                        required
                    />
                </div>
                <div class="lg:col-span-1">
                    <x-input
                        type="date"
                        label="Fecha Fin"
                        wire:model="fecha_fin"
                        required
                    />
                </div>
                <div class="lg:col-span-2">
                    <x-textarea label="Descripción" wire:model="descripcion" rows="4" />
                </div>
            </div>
            <x-slot:actions>
                <x-button label="Cancelar" link="/permisos" />
                <x-button label="Guardar Cambios" type="submit" class="btn-primary" icon="o-check" />
            </x-slot:actions>
        </x-card>
    </x-form>
</div>
