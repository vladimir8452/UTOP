<?php

use Livewire\Volt\Component;
use App\Models\User;
use Mary\Traits\Toast;
use Livewire\WithPagination;

new class extends Component {
    use Toast, WithPagination;
    
    public $search;
    
    // Cargar administradores con paginación
    public function administradores()
    {
        return User::whereHas('role', function($query) {
            $query->where('nombre_rol', 'Administrador');
        })
        ->with(['funcionario', 'role'])
        ->when($this->search, function($query) {
            $query->where('nombre_usuario', 'like', '%' . $this->search . '%')
                  ->orWhereHas('funcionario', function($q) {
                      $q->where('nombre', 'like', '%' . $this->search . '%')
                        ->orWhere('apellido', 'like', '%' . $this->search . '%')
                        ->orWhere('correo_electronico', 'like', '%' . $this->search . '%');
                  });
        })
        ->paginate(10);
    }
    
    public function delete($id)
    {
        $user = User::find($id);
        
        if ($user) {
            $user->delete();
            $this->success('Administrador eliminado correctamente');
        }
    }
}; ?>

<div>
    <x-header title="Administradores del Sistema" separator>
        <x-slot:middle class="!justify-end">
            <x-input placeholder="Buscar..." wire:model.live.debounce.500ms="search" clearable icon="o-magnifying-glass" />
        </x-slot:middle>
        <x-slot:actions>
            <x-button label="Nuevo" icon="o-plus" class="btn-primary" link="/funcionarios/create" />
        </x-slot:actions>
    </x-header>

    <x-card>
        @php
            $admins = $this->administradores();
        @endphp
        
        @if($admins->count())
            <x-table :headers="[
                ['key' => 'id', 'label' => 'ID', 'class' => 'w-16'],
                ['key' => 'nombre_usuario', 'label' => 'Usuario'],
                ['key' => 'funcionario.nombre', 'label' => 'Nombre Completo'],
                ['key' => 'funcionario.correo_electronico', 'label' => 'Email'],
                ['key' => 'role.nombre_rol', 'label' => 'Rol'],
                ['key' => 'actions', 'label' => '']
            ]" :rows="$admins" with-pagination>
                @scope('cell_id', $admin)
                    <strong>{{ $admin->id }}</strong>
                @endscope
                
                @scope('cell_funcionario.nombre', $admin)
                    {{ $admin->funcionario->nombre ?? 'N/A' }} {{ $admin->funcionario->apellido ?? '' }}
                @endscope
                
                @scope('cell_actions', $admin)
                    {{-- Botón para ir a editar funcionario --}}
                    <x-button icon="o-pencil" link="/funcionarios/{{ $admin->funcionario->id }}/edit" class="btn-ghost btn-sm text-blue-500 me-2" />
                    {{-- Botón para eliminar administrador --}}
                    <x-button icon="o-trash" wire:click="delete({{ $admin->id }})" wire:confirm="¿Estás seguro de eliminar este administrador?" spinner class="btn-ghost btn-sm text-red-500" />
                @endscope
            </x-table>
            
            {{-- Paginación --}}
            <div class="mt-6">
                {{ $admins->links() }}
            </div>
        @else
            <x-alert icon="o-exclamation-triangle" title="No se encontraron administradores" class="my-4">
                <x-slot:actions>
                    <x-button label="Crear Administrador" icon="o-plus" link="/funcionarios/create" class="btn-primary" />
                </x-slot:actions>
            </x-alert>
        @endif
    </x-card>
</div>