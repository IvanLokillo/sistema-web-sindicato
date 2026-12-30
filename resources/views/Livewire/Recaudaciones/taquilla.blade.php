<div class="container-fluid py-4">
    <div class="row">
        <!-- Columna Izquierda: Emisión -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header text-white font-weight-bold d-flex justify-content-between align-items-center" style="background-color: var(--color-primario, #1a429b);">
                    <span><i class="fas fa-map-marked-alt mr-2"></i> Emitir Hoja de Ruta</span>
                    <button wire:click="$toggle('mostrar_ajuste_precios')" class="btn btn-sm" style="background-color: var(--color-secundario, #fbd214); color: #000; font-weight: bold;">
                        <i class="fas fa-cogs"></i> Precio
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
                        <label class="font-weight-bold" style="color: var(--color-primario, #1a429b);">Nuevo Precio H.R. (Bs):</label>
                        <div class="input-group">
                            <input type="number" step="0.10" wire:model="precio_hoja_ruta" class="form-control">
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
                            <i class="fas fa-search"></i> Buscar Vehículo (Conductor):
                        </label>
                        <input type="text" wire:model.live="search" class="form-control form-control-lg border-primary shadow-sm" placeholder="Placa, Código o Nombre...">
                    </div>

                    @if(!empty($resultados))
                    <div class="list-group shadow-sm mb-4" style="max-height: 200px; overflow-y: auto;">
                        @foreach($resultados as $s)
                        <button wire:click="seleccionarSocio({{ $s->id }})" class="list-group-item list-group-item-action border-left-primary">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-car text-muted fa-2x mr-3"></i>
                                <div>
                                    <h6 class="mb-1 font-weight-bold" style="color: var(--color-primario, #1a429b);">Placa: {{ $s->placa ?? 'S/P' }}</h6>
                                    <small class="text-muted">{{ $s->nombre_completo }} | Cod: {{ $s->codigo }}</small>
                                </div>
                            </div>
                        </button>
                        @endforeach
                    </div>
                    @endif

                    @if($selected_socio_id)
                    <div class="card bg-light border-0 p-3 shadow-sm" style="border-radius: 10px;">
                        <div class="font-weight-bold mb-2 h5" style="color: var(--color-primario, #1a429b);">
                            <i class="fas fa-user-check"></i> {{ $info_cliente }}
                        </div>

                        <!-- ALERTA DE DEUDAS PASADAS -->
                        @if($deudas_pendientes_count > 0)
                        <div class="alert alert-danger shadow-sm py-2">
                            <i class="fas fa-exclamation-triangle"></i> ¡Atención! El vehículo debe <strong>{{ $deudas_pendientes_count }} H.R.</strong> atrasadas. <br>
                            <small><em>* Regularice las semanas anteriores desde Extractos.</em></small>
                        </div>
                        @endif

                        @if($socio_bloqueado)
                            <div class="alert alert-danger shadow-sm py-3 mt-3">
                                <h5 class="font-weight-bold mb-1"><i class="fas fa-ban"></i> SOCIO BLOQUEADO</h5>
                                <p class="mb-0">Este socio se encuentra inactivo. El sistema no acumulará deudas nuevas durante este periodo y no se pueden realizar cobros de Hojas de Ruta.</p>
                            </div>
                        @else
                            <div class="alert mb-3 p-2 shadow-sm" style="background-color: white; border-left: 4px solid var(--color-primario, #1a429b);">
                                <small class="font-weight-bold text-muted">Hoja de Ruta principal a emitir:</small><br>
                                <span class="font-weight-bold text-dark">{{ $proxima_cuota_texto }}</span>
                            </div>

                            {{-- OCULTO TEMPORALMENTE: Tipo de emisión forzado a Físico
                            <div class="row mb-3">
                                <div class="col-12 mb-2">
                                    <label class="font-weight-bold text-secondary">Tipo de Emisión:</label>
                                    <div class="d-flex align-items-center mt-1">
                                        <div class="custom-control custom-radio mr-4">
                                            <input type="radio" id="fisico" wire:model="tipo_emision" value="fisico" class="custom-control-input">
                                            <label class="custom-control-label font-weight-bold" for="fisico" style="cursor:pointer;"><i class="fas fa-file-alt text-primary"></i> Físico</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="virtual" wire:model="tipo_emision" value="virtual" class="custom-control-input">
                                            <label class="custom-control-label font-weight-bold" for="virtual" style="cursor:pointer;"><i class="fas fa-qrcode text-success"></i> Virtual</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            --}}

                            <label class="font-weight-bold text-secondary">¿Cuántas semanas comprará?</label>
                            <div class="input-group w-50 mb-3 shadow-sm">
                                <button class="btn btn-outline-danger font-weight-bold" wire:click="restarCantidad">-</button>
                                <input type="text" class="form-control text-center font-weight-bold" wire:model="cantidad" readonly>
                                <button class="btn btn-outline-success font-weight-bold" wire:click="sumarCantidad">+</button>
                            </div>

                            <h4 class="font-weight-bold mt-2" style="color: var(--color-primario, #1a429b);">
                                Total: {{ number_format($monto * $cantidad, 2) }} Bs.
                            </h4>

                            <button wire:click="cobrar" class="btn btn-block btn-lg mt-3 shadow" style="background-color: var(--color-secundario, #fbd214); color: #000; font-weight: bold; font-size: 1.2rem;">
                                <i class="fas fa-check-circle mr-2"></i> REGISTRAR EMISIÓN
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
                    <i class="fas fa-history mr-2"></i> Últimas H.R. Emitidas Hoy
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
                            @forelse($recaudacionesDelDia as $rec)
                            <tr>
                                <td>
                                    @if($rec->socio)
                                    <strong style="color: var(--color-primario, #1a429b);">{{ $rec->socio->placa ?? 'S/P' }}</strong> - <small>{{ $rec->socio->nombre_completo }}</small>
                                    @else
                                    <span class="text-danger">Sin Socio</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="font-weight-bold text-muted">{{ $rec->numero_recibo }}</small><br>
                                    <small class="text-secondary"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($rec->created_at)->format('H:i') }}</small>
                                </td>
                                <td class="text-right font-weight-bold text-success">{{ number_format($rec->monto, 2) }} Bs</td>
                                <td class="text-center">
                                    <button type="button"
                                        onclick="window.open('{{ route('recaudaciones.imprimir', $rec->id) }}', 'Factura', 'width=400,height=600')"
                                        class="btn btn-sm text-white shadow-sm" style="background-color: var(--color-primario, #1a429b);">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="fas fa-inbox fa-3x mb-3" style="color: #ccc;"></i><br>
                                    Aún no se han emitido hojas de ruta hoy.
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

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('abrir-impresion', (event) => {
            let url = event[0]?.url || event.url;
            if (url) {
                window.open(url, 'Factura', 'width=400,height=600');
            }
        });
    });
</script>