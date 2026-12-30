<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="m-0 font-weight-bold" style="color: #1a429b;">
                <i class="fas fa-layer-group mr-2"></i> Buscador de Grupos
            </h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('grupos.create') }}" class="btn btn-success shadow-sm font-weight-bold">
                <i class="fas fa-plus mr-1"></i> Nuevo Grupo
            </a>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4" style="border-top: 4px solid #fbd214;">
        <div class="card-body bg-light">
            <div class="row">
                <div class="col-md-4">
                    <label class="font-weight-bold text-muted">¿Qué lista deseas ver?</label>
                    <select wire:model.live="tipo_lista" class="form-control form-control-lg border-primary shadow-sm">
                        <option value="Propietario">Lista de Propietarios</option>
                        <option value="Conductor">Lista de Conductores</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="font-weight-bold text-muted">Buscar por Nombre o Código del Grupo</label>
                    <div class="input-group input-group-lg shadow-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white border-right-0"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" wire:model.live="search" class="form-control border-left-0" placeholder="Ej: Grupo 1 o G1...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($grupos as $grupo)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 hover-card">
                <div class="card-body text-center">
                    @if($grupo->logo_path)
                        <img src="{{ asset('storage/' . $grupo->logo_path) }}" alt="Logo" class="img-fluid rounded-circle mb-3 border" style="width: 80px; height: 80px; object-fit: contain;">
                    @else
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3 border" style="width: 80px; height: 80px;">
                            <i class="fas fa-users fa-2x text-secondary"></i>
                        </div>
                    @endif

                    <h5 class="font-weight-bold" style="color: #1a429b;">{{ $grupo->nombre }}</h5>
                    <span class="badge badge-warning text-dark px-3 py-2 mb-3" style="font-size: 14px;">Código: {{ $grupo->codigo }}</span>

                    <a href="{{ route('grupos.print', ['grupo' => $grupo->id, 'tipo' => $tipo_lista]) }}" class="btn btn-block font-weight-bold shadow-sm mb-2" style="background-color: #1a429b; color: white;">
                        <i class="fas fa-print mr-1"></i> Ver/Imprimir {{ $tipo_lista }}s
                    </a>

                    <div class="d-flex justify-content-center mt-2">
                        <a href="{{ route('grupos.edit', $grupo->id) }}" class="btn btn-sm btn-outline-primary mr-2">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        
                        <button wire:click="deleteGrupo({{ $grupo->id }})" 
                                wire:confirm="¿Estás seguro de eliminar este grupo? Esta acción es irreversible." 
                                class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 text-muted">
            <i class="fas fa-search fa-3x mb-3"></i>
            <h4>No se encontraron grupos.</h4>
        </div>
        @endforelse
    </div>

    <style>
        .hover-card { transition: transform 0.2s, box-shadow 0.2s; }
        .hover-card:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important; }
    </style>
</div>