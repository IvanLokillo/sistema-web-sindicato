<div>
    @php
        $sindicato = \App\Models\Sindicato::first();
        $colorPrimario = $sindicato->color_primario ?? '#1a429b';
        $colorSecundario = $sindicato->color_secundario ?? '#fbd214';
    @endphp

    <style>
        .search-results {
            z-index: 1050;
            max-height: 300px;
            overflow-y: auto;
            border-radius: 0.5rem;
        }

        .search-item {
            transition: background-color 0.2s;
            border-left: 4px solid transparent;
        }

        .search-item:hover {
            background-color: #f8f9fa;
            border-left-color: var(--color-primario);
        }

        .form-control:focus {
            border-color: var(--color-primario) !important;
            box-shadow: 0 0 0 0.2rem rgba(26, 66, 155, 0.25) !important;
        }

        /* Estilos personalizados para los checkboxes */
        .custom-checkbox-container {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            transition: all 0.2s;
            border-radius: 8px;
        }

        .custom-checkbox-container:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .custom-control-input:checked~.custom-control-label::before {
            background-color: var(--color-primario);
            border-color: var(--color-primario);
        }
    </style>

    <div class="container-fluid py-4"
        style="--color-primario: {{ $colorPrimario }}; --color-secundario: {{ $colorSecundario }};">

        <div class="content-header pb-1 px-0">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold text-dark">
                        <i class="fas fa-hand-holding-usd mr-2" style="color: var(--color-primario);"></i> Pago de Cuotas
                        Atrasadas
                    </h1>
                </div>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
                <i class="fas fa-check-circle mr-1"></i> {{ session('message') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if (session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0">
                <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- BUSCADOR -->
        @if (!$socioSeleccionado)
            <div class="card shadow-sm rounded-lg border-0" style="border-top: 3px solid var(--color-primario);">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h3 class="card-title font-weight-bold text-secondary">Buscar Afiliado para Regularizar Pagos</h3>
                </div>
                <div class="card-body">
                    <div class="position-relative">
                        <div class="input-group input-group-lg shadow-sm rounded">
                            <div class="input-group-prepend">
                                <span class="input-group-text border-0 text-white"
                                    style="background-color: var(--color-primario);">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control border-light bg-light"
                                placeholder="Buscar por Nombre, Código o C.I...." wire:model.live="search">
                        </div>

                        @if (!empty($socios))
                            <ul class="list-group position-absolute w-100 shadow-lg search-results mt-1 border-0">
                                @foreach ($socios as $s)
                                    <a href="#" wire:click.prevent="seleccionarSocio({{ $s->id }})"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center search-item border-bottom border-light">
                                        <div>
                                            <strong class="mb-1 d-block"
                                                style="font-size: 1.1rem; color: var(--color-primario);">{{ $s->nombre_completo }}</strong>
                                            <small class="text-muted"><i class="fas fa-id-card mr-1"></i> CI:
                                                {{ $s->ci }} &nbsp;|&nbsp; <i class="fas fa-car mr-1"></i> Placa:
                                                {{ $s->placa ?? 'S/A' }}</small>
                                        </div>
                                        <span class="badge badge-pill px-3 py-2 shadow-sm font-weight-bold text-white"
                                            style="font-size: 0.9rem; background-color: var(--color-primario);">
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

        <!-- PANEL DE DEUDAS DEL SOCIO SELECCIONADO -->
        @if ($socioSeleccionado)
            <div class="mt-2">
                <div class="row mb-3">
                    <div class="col-12">
                        <button wire:click="limpiarSeleccion" class="btn text-dark font-weight-bold shadow-sm"
                            style="background-color: var(--color-secundario); border: none;">
                            <i class="fas fa-arrow-left mr-1"></i> Volver a Buscar
                        </button>
                    </div>
                </div>

                <div class="row">
                    <!-- Tarjeta del Socio -->
                    <div class="col-md-4 mb-4">
                        <div class="card card-widget widget-user shadow-sm border-0 h-100">
                            <div class="widget-user-header text-white"
                                style="background-color: var(--color-primario); padding: 1.5rem; border-radius: 0.25rem 0.25rem 0 0;">
                                <h3 class="widget-user-username font-weight-bold mb-1">
                                    {{ $socioSeleccionado->nombre_completo }}</h3>
                                <h5 class="widget-user-desc text-white-50"><i class="fas fa-hashtag"></i> Código:
                                    {{ $socioSeleccionado->codigo }}</h5>
                            </div>
                            <div class="card-footer bg-white pt-4">
                                <div class="row">
                                    <div class="col-sm-6 border-right">
                                        <div class="description-block">
                                            <h5 class="description-header text-muted">C.I.</h5>
                                            <span
                                                class="description-text font-weight-bold text-dark">{{ $socioSeleccionado->ci }}</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="description-block">
                                            <h5 class="description-header text-muted">PLACA</h5>
                                            <span
                                                class="description-text font-weight-bold text-dark">{{ $socioSeleccionado->placa ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panel de Cuotas Pendientes -->
                    <div class="col-md-8 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white border-bottom pt-4 pb-3">
                                <h3 class="card-title font-weight-bold text-dark mb-0">
                                    <i class="fas fa-calendar-times mr-2 text-danger"></i> Cuotas Pendientes
                                </h3>
                            </div>
                            <div class="card-body p-0">

                                @forelse($deudasAgrupadas as $mesAnio => $deudas)
                                    <div class="bg-light px-4 py-2 border-bottom border-top mt-0">
                                        <h6 class="font-weight-bold text-secondary mb-0 text-uppercase"
                                            style="letter-spacing: 1px;">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ $mesAnio }}
                                        </h6>
                                    </div>
                                    <div class="list-group list-group-flush">
                                        @foreach ($deudas as $deuda)
                                            <div
                                                class="list-group-item custom-checkbox-container border-bottom-0 border-light">
                                                <div
                                                    class="custom-control custom-checkbox w-100 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <input type="checkbox" class="custom-control-input"
                                                            id="check_{{ $deuda['id'] }}" value="{{ $deuda['id'] }}"
                                                            wire:model.live="cuotasSeleccionadas">
                                                        <label
                                                            class="custom-control-label font-weight-bold text-dark pl-2"
                                                            style="cursor:pointer; padding-top: 2px;"
                                                            for="check_{{ $deuda['id'] }}">
                                                            {{ $deuda['concepto'] }}
                                                            <div class="text-muted font-weight-normal"
                                                                style="font-size: 0.85rem;">
                                                                Emitido: {{ $deuda['fecha_emision'] }}
                                                            </div>
                                                        </label>
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="font-weight-bold text-danger"
                                                            style="font-size: 1.1rem;">
                                                            {{ number_format($deuda['monto'], 2) }} Bs.
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="m-0" style="border-top: 1px dashed #e9ecef;">
                                        @endforeach
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <i class="fas fa-smile-beam fa-3x mb-3"
                                            style="color: var(--color-secundario);"></i>
                                        <h5 class="font-weight-bold text-dark">¡Todo al día!</h5>
                                        <p class="text-muted mb-0">Este afiliado no tiene cuotas atrasadas pendientes.
                                        </p>
                                    </div>
                                @endforelse

                            </div>

                            <!-- Footer Flotante de Pago -->
                            @if (!empty($deudasAgrupadas))
                                <div class="card-footer bg-white border-top p-4 d-flex justify-content-between align-items-center"
                                    style="border-radius: 0 0 0.5rem 0.5rem;">
                                    <div>
                                        <span class="text-muted d-block mb-1">Total Seleccionado:</span>
                                        <h3 class="mb-0 font-weight-bold text-dark">
                                            {{ number_format($totalPagar, 2) }} Bs.
                                        </h3>
                                    </div>
                                    <button class="btn btn-lg px-4 font-weight-bold text-white shadow-sm"
                                        style="background-color: var(--color-primario); border: none;"
                                        wire:click="procesarPago" @if (empty($cuotasSeleccionadas)) disabled @endif>
                                        <i class="fas fa-check-circle mr-2"></i> Procesar Pago
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>