<div>
    @php
        $sindicato = \App\Models\Sindicato::first();
        $colorPrimario = $sindicato->color_primario ?? '#1a429b';
        $colorSecundario = $sindicato->color_secundario ?? '#fbd214';
    @endphp

    <div class="container-fluid py-4" style="--color-primario: {{ $colorPrimario }}; --color-secundario: {{ $colorSecundario }};">
        
        <div class="content-header pb-1 px-0 mb-3">
            <h1 class="m-0 font-weight-bold text-dark">
                <i class="fas fa-user-slash mr-2" style="color: var(--color-primario);"></i> Registro de Deudas de Ex-Afiliados
            </h1>
            <p class="text-muted">Consulte deudas congeladas de socios retirados. Use el buscador si el afiliado no figura en los primeros 5 puestos de la lista.</p>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
                <i class="fas fa-check-circle mr-1"></i> {{ session('message') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        <!-- TABLA 1: DEUDAS PENDIENTES DE EX-SOCIOS (MÁXIMO 5) -->
        <div class="card shadow-sm border-0 mb-4" style="border-top: 4px solid #dc3545;">
            <div class="card-header bg-white pt-3 pb-2 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title font-weight-bold text-danger mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Ex-Socios con Deudas Pendientes
                    </h4>
                    <small class="text-muted">Mostrando los 5 más antiguos. Total pendientes: <strong>{{ $totalPendientes }}</strong></small>
                </div>
                <div style="width: 320px;">
                    <input type="text" class="form-control form-control-sm" placeholder="🔍 Buscar por CI, Nombre o Código viejo..." wire:model.live="search">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Cód. Anterior</th>
                                <th>Ex-Afiliado</th>
                                <th>C.I.</th>
                                <th>Placa</th>
                                <th>Detalle Deuda</th>
                                <th>Monto Total</th>
                                <th>Registrado Por</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deudoresPendientes as $item)
                                <tr>
                                    <td><span class="badge badge-secondary px-2 py-1">Cod: {{ $item->codigo_original }}</span></td>
                                    <td class="font-weight-bold text-dark">{{ $item->nombre_completo }}</td>
                                    <td>{{ $item->ci }}</td>
                                    <td>{{ $item->placa ?? 'N/A' }}</td>
                                    <td><small class="text-muted">{{ $item->detalle_deuda ?? 'Cuotas/Hojas acumuladas' }}</small></td>
                                    <td><strong class="text-danger" style="font-size: 1.1rem;">{{ number_format($item->monto_deuda, 2) }} Bs.</strong></td>
                                    <td><small class="text-muted">{{ $item->usuarioElimino->name ?? 'Sistema' }}</small></td>
                                    <td class="text-center">
                                        <button 
                                            onclick="confirm('¿Está seguro de cobrar/saldar la deuda de {{ $item->nombre_completo }} por {{ number_format($item->monto_deuda, 2) }} Bs.?') || event.stopImmediatePropagation()"
                                            wire:click="pagarDeudaExSocio({{ $item->id }})" 
                                            class="btn btn-sm text-white font-weight-bold shadow-sm"
                                            style="background-color: var(--color-primario);">
                                            <i class="fas fa-dollar-sign mr-1"></i> Pagar Todo
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
                                        No hay deudas pendientes que coincidan con la búsqueda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TABLA 2: HISTORIAL DE PAGOS DE EX-SOCIOS (MÁXIMO 5) -->
        <div class="card shadow-sm border-0" style="border-top: 4px solid #28a745;">
            <div class="card-header bg-white pt-3 pb-2 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title font-weight-bold text-success mb-0">
                        <i class="fas fa-history mr-2"></i> Historial de Deudas Canceladas
                    </h4>
                    <small class="text-muted">Mostrando los últimos 5 cobros realizados</small>
                </div>
                <div style="width: 320px;">
                    <input type="text" class="form-control form-control-sm" placeholder="🔍 Buscar en historial..." wire:model.live="searchHistorial">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Cód. Anterior</th>
                                <th>Ex-Afiliado</th>
                                <th>C.I.</th>
                                <th>Monto Pagado</th>
                                <th>Fecha de Pago</th>
                                <th>Cajero/Usuario Cobrador</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historialPagados as $historial)
                                <tr>
                                    <td><span class="badge badge-light border">Cod: {{ $historial->codigo_original }}</span></td>
                                    <td class="font-weight-bold text-dark">{{ $historial->nombre_completo }}</td>
                                    <td>{{ $historial->ci }}</td>
                                    <td class="font-weight-bold text-success">{{ number_format($historial->monto_deuda, 2) }} Bs.</td>
                                    <td>{{ \Carbon\Carbon::parse($historial->fecha_pago)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge badge-info px-2 py-1">
                                            <i class="fas fa-user-check mr-1"></i> {{ $historial->usuarioCobro->name ?? 'Usuario Desconocido' }}
                                        </span>
                                    </td>
                                    <td><span class="badge badge-success px-2 py-1"><i class="fas fa-check mr-1"></i> Saldado</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No se encontraron cobros registrados con ese criterio.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>