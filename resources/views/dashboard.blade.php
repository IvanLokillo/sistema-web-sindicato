@php
    $sindicato = \App\Models\Sindicato::first();
    $nombreSindicato = $sindicato?->nombre;
@endphp

@section('title', 'Sistema Institucional')

<x-layout>
    @section('content')
    <div class="container-fluid pt-3">
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    Bienvenido al {{ $nombreSindicato ? 'Sistema ' . $nombreSindicato : 'sistema' }}
                </h3>
            </div>
            <div class="card-body">
                <p class="mb-0">Has iniciado sesión correctamente XD. Aquí puedes visualizar la rotación operativa del día.</p>
            </div>
        </div>

        {{-- Ruleta Operativa en Tiempo Real --}}
        <livewire:operativa.ruleta-operativa />
    </div>
    @endsection
</x-layout>