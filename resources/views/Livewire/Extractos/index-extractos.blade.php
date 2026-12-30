<div>
    @php
        $sindicato = \App\Models\Sindicato::first();
        $colorPrimario = $sindicato->color_primario ?? '#1a429b';
        $colorSecundario = $sindicato->color_secundario ?? '#fbd214';
    @endphp

    <style>
        .search-results { z-index: 1050; max-height: 300px; overflow-y: auto; border-radius: 0.5rem; }
        .search-item { transition: background-color 0.2s; border-left: 4px solid transparent; }
        .search-item:hover { background-color: #f8f9fa; border-left-color: var(--color-primario); }
        .table-rounded thead th:first-child { border-top-left-radius: 0.25rem; }
        .table-rounded thead th:last-child { border-top-right-radius: 0.25rem; }
        
        .form-control:focus {
            border-color: var(--color-primario) !important;
            box-shadow: 0 0 0 0.2rem rgba(26, 66, 155, 0.25) !important;
        }
    </style>

    <!-- Contenedor con inyección dinámica de variables de color del Sindicato -->
    <div class="container-fluid py-4" style="--color-primario: {{ $colorPrimario }}; --color-secundario: {{ $colorSecundario }};">
        
        <div class="content-header pb-1 px-0">
            <div class="row mb-2 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-file-invoice-dollar mr-2" style="color: var(--color-primario);"></i> Control de Extractos
                    </h1>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
                <i class="fas fa-check-circle mr-1"></i> {{ session('message') }}
            </div>
        @endif

        @if(!$socioSeleccionado)
            <div class="card shadow-sm rounded-lg border-0" style="border-top: 3px solid var(--color-primario);">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h3 class="card-title font-weight-bold text-secondary">Buscador de Afiliados Activos</h3>
                </div>
                <div class="card-body">
                    <div class="position-relative">
                        <div class="input-group input-group-lg shadow-sm rounded">
                            <div class="input-group-prepend">
                                <span class="input-group-text border-0 text-white" style="background-color: var(--color-primario);">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control border-light bg-light" placeholder="Buscar por Nombre completo, Código (Ej: G1VS0029) o C.I...." wire:model.live="search">
                        </div>

                        @if(!empty($socios))
                            <ul class="list-group position-absolute w-100 shadow-lg search-results mt-1 border-0">
                                @foreach($socios as $s)
                                    <a href="#" wire:click.prevent="seleccionarSocio({{ $s->id }})" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center search-item border-bottom border-light">
                                        <div>
                                            <strong class="mb-1 d-block" style="font-size: 1.1rem; color: var(--color-primario);">{{ $s->nombre_completo }}</strong>
                                            <small class="text-muted"><i class="fas fa-id-card mr-1"></i> CI: {{ $s->ci }} &nbsp;|&nbsp; <i class="fas fa-car mr-1"></i> Vehículo: {{ $s->placa ?? 'S/A' }}</small>
                                        </div>
                                        <span class="badge badge-pill px-3 py-2 shadow-sm font-weight-bold text-white" style="font-size: 0.9rem; background-color: var(--color-primario);">
                                            Cod: {{ $s->codigo }}
                                        </span>
                                    </a>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if($socioSeleccionado)
            <div class="mt-2">
                <div class="row mb-3">
                    <div class="col-12">
                        <button wire:click="limpiarSeleccion" class="btn text-dark font-weight-bold shadow-sm" style="background-color: var(--color-secundario); border: none;">
                            <i class="fas fa-arrow-left mr-1"></i> Volver / Buscar otro afiliado
                        </button>
                    </div>
                </div>

                <div class="row">
                    <!-- Tarjeta del Socio -->
                    <div class="col-md-4">
                        <div class="card card-widget widget-user shadow-sm border-0">
                            <div class="widget-user-header text-white" style="background-color: var(--color-primario); padding: 1.5rem; border-radius: 0.25rem 0.25rem 0 0;">
                                <h3 class="widget-user-username font-weight-bold mb-1">{{ $socioSeleccionado->nombre_completo }}</h3>
                                <h5 class="widget-user-desc text-white-50"><i class="fas fa-hashtag"></i> Código: {{ $socioSeleccionado->codigo ?? 'Inactivo' }}</h5>
                            </div>
                            <div class="card-footer bg-white pt-4">
                                <div class="row">
                                    <div class="col-sm-6 border-right">
                                        <div class="description-block">
                                            <h5 class="description-header text-muted">C.I.</h5>
                                            <span class="description-text font-weight-bold text-dark">{{ $socioSeleccionado->ci }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="description-block">
                                            <h5 class="description-header text-muted">Nro. Placa</h5>
                                            <span class="description-text font-weight-bold text-dark">{{ $socioSeleccionado->placa ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="text-center mt-3">
                                    <button type="button" wire:click="imprimirDirecto" class="btn btn-block py-2 shadow-sm font-weight-bold rounded text-white" style="background-color: var(--color-primario); border: none;">
                                        <i class="fas fa-print mr-2"></i> Imprimir Extracto Completo
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Movimientos -->
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-bottom-0 d-flex justify-content-between align-items-center pt-4">
                                <h3 class="card-title font-weight-bold text-dark mb-0">
                                    <i class="fas fa-list-ol mr-2" style="color: var(--color-primario);"></i> Últimos 10 Movimientos
                                </h3>
                                <div class="ml-auto">
                                    <div class="bg-light border rounded px-3 py-2 shadow-sm">
                                        <span class="text-muted font-weight-bold mr-2">Saldo Deudor Total:</span> 
                                        <span class="text-danger font-weight-bold text-lg">{{ number_format($saldoTotal, 2) }} Bs.</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0 mt-2">
                                <div class="table-responsive">
                                    <table class="table table-hover table-borderless table-striped table-rounded m-0">
                                        <thead class="text-white text-center" style="background-color: var(--color-primario);">
                                            <tr>
                                                <th class="py-3">Fecha</th>
                                                <th class="py-3">Nro Recibo</th>
                                                <th class="py-3 text-left">Concepto Detallado</th>
                                                <th class="py-3">Ventas</th>
                                                <th class="py-3">Cobros</th>
                                                <th class="py-3">Saldo Acum.</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Fila de Saldo Anterior -->
                                            @if($saldoAnterior > 0)
                                                <tr class="text-center align-middle font-weight-bold" style="background-color: #f1f3f5;">
                                                    <td class="py-3 text-muted">01-01-{{ $anioActual }}</td>
                                                    <td class="py-3"><span class="text-muted">-</span></td>
                                                    <td class="py-3 text-left text-secondary"><i class="fas fa-history mr-1"></i> SALDO GESTIÓN ANTERIOR {{ $anioActual - 1 }}</td>
                                                    <td class="py-3 text-danger">{{ number_format($saldoAnterior, 2) }} Bs.</td>
                                                    <td class="py-3 text-success">-</td>
                                                    <td class="py-3 text-dark">{{ number_format($saldoAnterior, 2) }} Bs.</td>
                                                </tr>
                                            @endif

                                            <!-- Últimos 10 Movimientos -->
                                            @forelse($movimientosVista as $mov)
                                                <tr class="text-center align-middle">
                                                    <td class="py-3">{{ $mov['fecha'] }}</td>
                                                    <td class="py-3"><span class="text-secondary font-weight-bold">#{{ str_pad($mov['numero'], 4, '0', STR_PAD_LEFT) }}</span></td>
                                                    <td class="py-3 text-left font-weight-bold text-dark">
                                                        {{ $mov['concepto'] }}
                                                        @if($mov['estado'] == 'pendiente')
                                                            <span class="badge badge-danger ml-2 shadow-sm">Pendiente</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-3 text-danger font-weight-bold">{{ $mov['venta'] > 0 ? number_format($mov['venta'], 2).' Bs.' : '-' }}</td>
                                                    <td class="py-3 text-success font-weight-bold">{{ $mov['cobro'] > 0 ? number_format($mov['cobro'], 2).' Bs.' : '-' }}</td>
                                                    <td class="py-3 font-weight-bold text-dark">{{ number_format($mov['saldo'], 2) }} Bs.</td>
                                                </tr>
                                            @empty
                                                @if($saldoAnterior == 0)
                                                    <tr>
                                                        <td colspan="6" class="text-center text-muted py-5">
                                                            <div class="my-4">
                                                                <i class="fas fa-check-circle fa-3x mb-3" style="color: var(--color-primario); opacity: 0.5;"></i>
                                                                <h5 class="font-weight-bold">Al día</h5>
                                                                <p class="mb-0">El afiliado no tiene deudas pendientes ni movimientos en esta gestión.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('ejecutar-impresion', (event) => {
                let viejoIframe = document.getElementById('iframe-impresion-extracto');
                if(viejoIframe) { viejoIframe.remove(); }

                let iframe = document.createElement('iframe');
                iframe.id = 'iframe-impresion-extracto';
                iframe.style.position = 'fixed';
                iframe.style.right = '0';
                iframe.style.bottom = '0';
                iframe.style.width = '0';
                iframe.style.height = '0';
                iframe.style.border = '0';
                iframe.src = event.url;

                iframe.onload = function() {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                };

                document.body.appendChild(iframe);
            });
        });
    </script>
</div>