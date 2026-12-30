<div>
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h2 class="m-0 font-weight-bold" style="color: var(--color-primario, #1a429b);">
                <i class="fas fa-users mr-2"></i> Listado de Socios
            </h2>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('socios.create') }}" class="btn font-weight-bold shadow-sm" style="background-color: var(--color-secundario, #fbd214); color: var(--color-primario, #1a429b);">
                <i class="fas fa-plus mr-1"></i> Nuevo Socio
            </a>
        </div>
    </div>

    @if (session()->has('message'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('message') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif

    <div class="card shadow-sm" style="border-top: 4px solid var(--color-primario, #1a429b);">
        <div class="card-header bg-light">
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                </div>
                <input type="text" wire:model.live="search" class="form-control form-control-lg" placeholder="Buscar por nombre, código, CI o placa...">
            </div>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped text-center align-middle mb-0">
                <thead style="background-color: var(--color-primario, #1a429b); color: #ffffff;">
                    <tr>
                        <th class="py-3">Código</th>
                        <th class="text-left py-3">Nombre Completo</th>
                        <th class="py-3">C.I.</th>
                        <th class="py-3">Placa</th>
                        <th class="py-3">Grupo</th>
                        <th class="py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($socios as $socio)
                    <tr>
                        <td class="font-weight-bold align-middle" style="color: var(--color-primario, #1a429b);">
                            {{ $socio->codigo }}
                        </td>
                        
                        @if($socio->nombre_completo === 'VACANTE')
                            <td colspan="4" class="text-center align-middle bg-light">
                                <span class="text-warning font-weight-bold font-italic">
                                    <i class="fas fa-exclamation-circle mr-1"></i> Código libre - Espacio disponible
                                </span>
                            </td>
                            <td class="align-middle bg-light">
                                <a href="{{ route('socios.edit', $socio->id) }}" class="btn btn-sm btn-success font-weight-bold">
                                    <i class="fas fa-user-plus mr-1"></i> Llenar
                                </a>
                            </td>
                        @else
                            <td class="text-left align-middle">
                                <div class="d-flex align-items-center">
                                    @if($socio->foto_path)
                                    <img src="{{ asset('storage/'.$socio->foto_path) }}" class="img-circle mr-3" style="width:40px; height:40px; object-fit:cover; border: 1px solid #ddd;">
                                    @else
                                    <div class="img-circle bg-secondary d-inline-flex justify-content-center align-items-center mr-3" style="width:40px; height:40px;">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <span class="font-weight-bold d-block text-dark">{{ $socio->nombre_completo }}</span>
                                        <span class="badge badge-light border text-muted" style="font-size: 0.75rem;">
                                            {{ $socio->tipo_socio === 'Conductor' ? 'Asalariado' : $socio->tipo_socio }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle">{{ $socio->ci }}</td>
                            <td class="align-middle">
                                <span class="badge badge-warning px-2 py-1 font-weight-bold" style="font-size: 0.9rem;">
                                    {{ $socio->placa ?? 'S/P' }}
                                </span>
                            </td>
                            <td class="align-middle text-muted">
                                @if($socio->grupoAsignado)
                                <span class="badge badge-info px-2 py-1">{{ $socio->grupoAsignado->nombre }}</span>
                                @else
                                <span class="text-danger font-italic">Sin Grupo</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('socios.tarjeta', $socio->id) }}" class="btn btn-sm btn-info mx-1" title="Ver Tarjeta"><i class="fas fa-id-card"></i></a>
                                    <a href="{{ route('socios.edit', $socio->id) }}" class="btn btn-sm btn-warning mx-1" title="Editar"><i class="fas fa-edit"></i></a>
                                    <button 
                                        wire:click="deleteSocio({{ $socio->id }})" 
                                        wire:confirm="¿Seguro que deseas vaciar este código? Si el socio tiene deudas pendientes, sus datos reales y saldo se congelarán en el registro de Ex-Afiliados Deudores." 
                                        class="btn btn-sm btn-danger mx-1" 
                                        title="Vaciar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <h5>No se encontraron socios registrados.</h5>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pie de tarjeta con la paginación dinámica --}}
        @if($socios->hasPages())
        <div class="card-footer bg-white clearfix border-top">
            <div class="float-right">
                {{ $socios->links() }}
            </div>
        </div>
        @endif
    </div>
</div>