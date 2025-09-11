<?php

use Livewire\Volt\Component;
use App\Models\Usuario;
use App\Models\Documento;

new class extends Component {
    public int $funcionario_id;

    public function mount(int $funcionario_id): void
    {
        $this->funcionario_id = $funcionario_id;
    }

    public function documentosPorTipo(): array
    {
        return Documento::where('funcionario_id', $this->funcionario_id)
            ->get()
            ->groupBy('tipo_documento')
            ->toArray();
    }
}; ?>

<div>
    <x-header title="Galería de Documentos" separator>
        <x-slot:actions>
            <x-button label="Volver" link="/funcionarios/{{ $funcionario_id }}/perfil" icon="o-arrow-left" />
        </x-slot:actions>
    </x-header>

    <div class="space-y-8">
        @foreach(
            \Illuminate\Support\Arr::sort(
                collect(\App\Models\Documento::where('funcionario_id', $funcionario_id)->get())->groupBy('tipo_documento'),
                'key'
            ) as $tipo => $docs
        )
            <section>
                <h2 class="text-xl font-semibold mb-4">{{ $tipo }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($docs as $doc)
                        <div class="border rounded-lg overflow-hidden">
                            @if(Str::startsWith($doc->ruta, ['http', '/']))
                                <img src="{{ asset($doc->ruta) }}" alt="Documento">
                            @else
                                <img src="{{ Storage::url($doc->ruta) }}" alt="Documento">
                            @endif
                            <div class="p-2 flex justify-between items-center">
                                <x-badge value="{{ $doc->aprobado ? 'APROBADO' : 'PENDIENTE' }}" class="{{ $doc->aprobado ? 'badge-success' : 'badge-warning' }}" />
                                <x-button icon="o-download" link="/documentos/{{ $doc->id }}" class="btn-ghost btn-sm" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</div>
