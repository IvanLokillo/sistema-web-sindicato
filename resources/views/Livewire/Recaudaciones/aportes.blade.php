<div class="container-fluid py-4">
    <div class="row">
        <!-- Columna Izquierda: Registro -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white font-weight-bold d-flex justify-content-between align-items-center" style="background-color: var(--color-primario, #1a429b);">
                    <span><i class="fas fa-cash-register mr-2"></i> Registrar Aporte</span>
                    <button wire:click="$toggle('mostrar_ajuste_precios')" class="btn btn-sm" style="background-color: var(--color-secundario, #fbd214); color: #000; font-weight: bold;">
                        <i class="fas fa-cog"></i> Precio
                    </button>
                </div>

                <div class="card-body bg-white">
                    @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible shadow-sm">
                        <i class="icon fas fa-check"></i> {{ session('message') }}
                    </div>
                    @endif

                    @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible shadow-sm">
                        <i class="icon fas fa-ban"></i> {{ session('error') }}
                    </div>
                    @endif

                    @if($mostrar_ajuste_precios)
                    <div class="alert shadow-sm mb-4" style="background-color: #f8f9fa; border-left: 4px solid var(--color-secundario, #fbd214);">
                        <label class="font-weight-bold" style="color: var(--color-primario, #1a429b);">Nuevo Precio Base (Bs):</label>
                        <div class="input-group">
                            <input type="number" step="0.10" wire:model="precio_base" class="form-control">
                            <div class="input-group-append">
                                <button wire:click="guardarPrecios" class="btn text-white" style="background-color: var(--color-primario, #1a429b);">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="form-group mb-4">
                        <label class="font-weight-bold" style="color: var(--color-primario, #1a429b);">
                            <i class="fas fa-search"></i> Buscar Conductor:
                        </label>
                        <input type="text" wire:model.live="search" class="form-control form-control-lg border-primary shadow-sm" placeholder="Código, CI o Nombre...">
                    </div>

                    @if(!empty($resultados))
                    <div class="list-group shadow-sm mb-4" style="max-height: 200px; overflow-y: auto;">
                        @foreach($resultados as $s)
                        <button wire:click="seleccionarSocio({{ $s->id }})" class="list-group-item list-group-item-action border-left-primary">
                            <h6 class="mb-1 font-weight-bold d-flex justify-content-between align-items-center" style="color: var(--color-primario, #1a429b);">
                                <span>{{ $s->nombre_completo }}</span>
                                @if($s->bloqueado_aportes)
                                    <span class="badge badge-danger"><i class="fas fa-ban mr-1"></i>Bloqueado</span>
                                @endif
                            </h6>
                            <small class="text-muted">CI: {{ $s->ci }} | Cod: {{ $s->codigo }}</small>
                        </button>
                        @endforeach
                    </div>
                    @endif

                    @if($selected_socio_id)
                    <div class="card bg-light border-0 p-3 shadow-sm" style="border-radius: 10px;">
                        <div class="font-weight-bold mb-2 h5" style="color: var(--color-primario, #1a429b);">
                            <i class="fas fa-user-circle"></i> {{ $info_cliente }}
                        </div>

                        <!-- ALERTA DE SOCIO BLOQUEADO -->
                        @if($socio_bloqueado)
                        <div class="alert alert-danger shadow-sm text-center py-3 my-2 border-left-danger">
                            <i class="fas fa-ban fa-3x mb-2 text-danger"></i>
                            <h5 class="font-weight-bold text-danger">SOCIO BLOQUEADO</h5>
                            <p class="mb-0 text-dark" style="font-size: 0.95rem;">
                                Este socio se encuentra <strong>inactivo/bloqueado</strong> para el cobro de aportes. 
                                <br><small class="text-muted">Las semanas de este periodo no generarán deudas cobrables ni se permitirá registrar pagos.</small>
                            </p>
                        </div>
                        @else

                            <!-- ALERTA DE DEUDAS PASADAS -->
                            @if($deudas_pendientes_count > 0)
                            <div class="alert alert-danger shadow-sm py-2">
                                <i class="fas fa-exclamation-triangle"></i> ¡Atención! El conductor tiene <strong>{{ $deudas_pendientes_count }} semana(s)</strong> de aportes atrasados. <br>
                                <small><em>* Debe regularizar las deudas anteriores en la sección de Extractos.</em></small>
                            </div>
                            @endif

                            <!-- INFORMACIÓN DE QUÉ SE ESTÁ COBRANDO -->
                            <div class="alert mb-3 p-2 shadow-sm" style="background-color: white; border-left: 4px solid var(--color-primario, #1a429b);">
                                <small class="font-weight-bold text-muted">Aporte principal a registrar:</small><br>
                                <span class="font-weight-bold text-dark">{{ $proxima_cuota_texto }}</span>
                            </div>

                            <label class="font-weight-bold text-secondary">¿Cuántas semanas pagará (Actual / Adelantos)?</label>
                            <div class="input-group w-50 mb-3 shadow-sm">
                                <button class="btn btn-outline-danger font-weight-bold" wire:click="restarCantidad">-</button>
                                <input type="text" class="form-control text-center font-weight-bold" wire:model="cantidad" readonly>
                                <button class="btn btn-outline-success font-weight-bold" wire:click="sumarCantidad">+</button>
                            </div>

                            <h4 class="font-weight-bold mt-2" style="color: var(--color-primario, #1a429b);">
                                Total a cobrar: {{ number_format($monto * $cantidad, 2) }} Bs.
                            </h4>

                            <button wire:click="cobrar" class="btn btn-block btn-lg mt-3 shadow" style="background-color: var(--color-secundario, #fbd214); color: #000; font-weight: bold; font-size: 1.2rem;">
                                <i class="fas fa-check-circle mr-2"></i> REGISTRAR PAGO
                            </button>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Columna Derecha: Tabla -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white font-weight-bold" style="background-color: var(--color-primario, #1a429b);">
                    <i class="fas fa-history mr-2"></i> Últimos Aportes Cobrados Hoy
                </div>
                <div class="card-body p-0 table-responsive bg-white">
                    <table class="table table-hover table-striped mb-0">
                        <thead style="background-color: #f4f6f9; color: var(--color-primario, #1a429b);">
                            <tr>
                                <th>Conductor</th>
                                <th>Detalle</th>
                                <th class="text-right">Monto</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aportesDelDia as $a)
                            <tr>
                                <td>
                                    @if($a->socio)
                                    <strong style="color: var(--color-primario, #1a429b);">{{ $a->socio->codigo }}</strong> - <small>{{ $a->socio->nombre_completo }}</small>
                                    @else
                                    <span class="text-danger">Sin Socio</span>
                                    @endif
                                </td>
                                <td><small class="font-weight-bold text-muted">{{ $a->numero_recibo }}</small></td>
                                <td class="text-right font-weight-bold text-success">{{ number_format($a->monto, 2) }} Bs</td>
                                <td class="text-center">
                                    <button type="button"
                                        onclick="window.open('{{ route('recaudaciones.imprimir', $a->id) }}', 'Factura', 'width=800,height=600')"
                                        class="btn btn-sm text-white shadow-sm" style="background-color: var(--color-primario, #1a429b);">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="fas fa-inbox fa-3x mb-3" style="color: #ccc;"></i><br>
                                    Aún no se han registrado pagos hoy.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>