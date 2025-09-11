<?php

use Livewire\Volt\Component;
use App\Models\Documento;
use Mary\Traits\Toast;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

new class extends Component {
    use Toast;

    public Documento $documento;

    public function mount(Documento $documento): void
    {
        $this->documento = $documento;
    }

    public function approve(): void
    {
        $this->documento->update(['aprobado' => true]);
        $this->success('Documento aprobado.', position: 'toast-bottom');
    }

    public function reject(): void
    {
        $this->documento->update(['aprobado' => false]);
        $this->success('Documento rechazado.', position: 'toast-bottom');
    }

    // Approve a single file
    public function approveFile(int $id): void
    {
        $file = Documento::find($id);
        if ($file) {
            $file->update(['aprobado' => true]);
            $this->success('Imagen aprobada.', position: 'toast-bottom');
        }
    }

    // Reject a single file
    public function rejectFile(int $id): void
    {
        $file = Documento::find($id);
        if ($file) {
            $file->update(['aprobado' => false]);
            $this->success('Imagen rechazada.', position: 'toast-bottom');
        }
    }

    // Delete a single file
    public function deleteFile(int $id): void
    {
        $file = Documento::find($id);
        if ($file) {
            Storage::disk('public')->delete($file->ruta);
            $file->delete();
            $this->success('Imagen eliminada.', position: 'toast-bottom');
        }
    }
}; ?>

<div>
    <x-header title="Detalle de Documento" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/documentos" icon="o-arrow-left" />
            @unless ($documento->aprobado)
                <x-button label="Aprobar" wire:click="approve" class="btn-success" />
                <x-button label="Rechazar" wire:click="reject" class="btn-error" />
            @endunless
        </x-slot:actions>
    </x-header>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-2">
                <p><strong>Funcionario:</strong> {{ $documento->funcionario->nombre_completo }}</p>
                <p><strong>Tipo:</strong> {{ $documento->tipo_documento }}</p>
                @if ($documento->fecha_emision)
                    <p><strong>Fecha emisión:</strong> {{ $documento->fecha_emision->format('d/m/Y') }}</p>
                @endif
                @if ($documento->numero_memorandum)
                    <p><strong>Nro. Memorándum:</strong> {{ $documento->numero_memorandum }}</p>
                @endif
                <p>
                    <strong>Estado:</strong>
                    <x-badge value="{{ $documento->aprobado ? 'APROBADO' : 'PENDIENTE' }}"
                        class="{{ $documento->aprobado ? 'badge-success' : 'badge-warning' }}" />
                </p>
                @if ($documento->observaciones)
                    <p><strong>Observaciones:</strong> {{ $documento->observaciones }}</p>
                @endif
            </div>
            <div>
                <!-- Galería de todos los documentos subidos por este funcionario -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($documento->funcionario->documentos as $docFile)
                        <div class="border rounded-lg overflow-hidden shadow group relative">
                            <div class="p-2 flex justify-between items-center bg-gray-100">
                                <span class="font-semibold">{{ $docFile->tipo_documento }}</span>
                                <x-badge value="{{ $docFile->aprobado ? 'APROBADO' : 'PENDIENTE' }}"
                                    class="{{ $docFile->aprobado ? 'badge-success' : 'badge-warning' }}" />
                            </div>
                            <div class="relative bg-black/5">
                                @if (Str::endsWith($docFile->ruta, ['.jpg', '.jpeg', '.png', '.gif']))
                                    <img src="{{ route('documentos.archivo', $docFile->id) }}"
                                        class="w-full h-48 object-cover" alt="{{ $docFile->tipo_documento }}" />
                                @else
                                    <img src="/images/image.png" class="w-full h-48 object-cover"
                                        alt="{{ $docFile->tipo_documento }}" />
                                @endif
                                <div
                                    class="absolute inset-0 bg-black bg-opacity-25 opacity-0 group-hover:opacity-100 transition flex justify-center items-center space-x-2">
                                    <x-button wire:click="approveFile({{ $docFile->id }})" icon="o-check"
                                        size="xs" color="success" circle title="Aprobar" />
                                    <x-button wire:click="rejectFile({{ $docFile->id }})" icon="o-x-mark"
                                        size="xs" color="error" circle title="Rechazar" />
                                    <x-button wire:click="deleteFile({{ $docFile->id }})" icon="o-trash"
                                        size="xs" color="error" outline circle title="Eliminar" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-card>
</div>
