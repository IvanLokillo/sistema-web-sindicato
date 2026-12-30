<div>
    <div class="row mb-3">
        <!-- Selector de Gestión -->
        <div class="col-md-4">
            <label for="gestion_grupo">Seleccionar Gestión:</label>
            <select wire:model.live="gestion_seleccionada" id="gestion_grupo" class="form-control">
                <option value="">-- Seleccione una gestión --</option>
                @foreach($gestiones as $year => $label)
                    <option value="{{ $year }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <!-- Botón de Imprimir -->
        <div class="col-md-8 text-right align-self-end">
            @if($gestion_seleccionada)
                <button wire:click="imprimirResumenGrupos" class="btn btn-warning">
                    <i class="fas fa-print"></i> Imprimir Resumen de Grupos
                </button>
            @endif
        </div>
    </div>

    @if($gestion_seleccionada)
    <div class="row">
        <!-- SECCIÓN PRINCIPAL: Resumen por Grupos -->
        <div class="col-md-12">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">Resumen Financiero por Grupos - Gestión {{ $gestion_seleccionada }}</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-hover text-center">
                        <thead class="thead-dark">
                            <tr>
                                <th>Nombre del Grupo</th>
                                <th>Total Ingresos</th>
                                <th>Total Deudas Pendientes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resumen_grupos as $fila)
                            <tr>
                                <td class="text-left font-weight-bold" style="padding-left: 20px;">
                                    <i class="fas fa-users text-muted mr-2"></i> {{ $fila['nombre_grupo'] }}
                                    
                                    <!-- Enlace clickeable para abrir detalles (Pasamos ID y Nombre) -->
                                    <a href="#" wire:click.prevent="verDetalles({{ $fila['grupo_id'] }}, '{{ $fila['nombre_grupo'] }}')" class="text-info ml-3" style="font-size: 0.85em; text-decoration: underline;">
                                        <i class="fas fa-list"></i> Detalles
                                    </a>
                                </td>
                                <td class="text-success font-weight-bold">Bs. {{ number_format($fila['ingresos'], 2) }}</td>
                                <td class="text-danger font-weight-bold">Bs. {{ number_format($fila['deudas'], 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No se encontraron registros financieros para esta gestión.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if(count($resumen_grupos) > 0)
                        <tfoot class="bg-light">
                            <tr>
                                <th class="text-left" style="padding-left: 20px;">TOTAL GENERAL ANUAL</th>
                                <th class="text-success" style="font-size: 1.1rem;">Bs. {{ number_format($total_ingresos_anio, 2) }}</th>
                                <th class="text-danger" style="font-size: 1.1rem;">Bs. {{ number_format($total_deudas_anio, 2) }}</th>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- MODAL DE DETALLES MENSUALES -->
    @if($mostrarModalDetalles)
    <div class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.5); z-index: 1050;">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-chart-bar"></i> Detalles de {{ $grupoSeleccionadoNombre }} - Gestión {{ $gestion_seleccionada }}
                    </h5>
                    <button type="button" class="close text-white" wire:click="cerrarModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-0">
                    <table class="table table-striped table-sm m-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="pl-3">Mes</th>
                                <th class="text-right">Ingresos</th>
                                <th class="text-right pr-3">Deudas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalIngModal = 0;
                                $totalDeuModal = 0;
                            @endphp
                            @foreach($detallesMensuales as $detalle)
                                @php
                                    $totalIngModal += $detalle['ingreso'];
                                    $totalDeuModal += $detalle['deuda'];
                                @endphp
                                <tr>
                                    <td class="pl-3">{{ $detalle['mes'] }}</td>
                                    <td class="text-right text-success font-weight-bold">
                                        @if($detalle['ingreso'] > 0) Bs. {{ number_format($detalle['ingreso'], 2) }} @else - @endif
                                    </td>
                                    <td class="text-right text-danger font-weight-bold pr-3">
                                        @if($detalle['deuda'] > 0) Bs. {{ number_format($detalle['deuda'], 2) }} @else - @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-dark text-white">
                            <tr>
                                <th class="pl-3">TOTAL</th>
                                <th class="text-right">Bs. {{ number_format($totalIngModal, 2) }}</th>
                                <th class="text-right pr-3">Bs. {{ number_format($totalDeuModal, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="cerrarModal">Cerrar Detalles</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- SCRIPT DE IMPRESIÓN BLINDADO -->
    <script>
        document.addEventListener('livewire:init', () => {
            if (!window.hasPrintListener) {
                window.hasPrintListener = true;

                Livewire.on('ejecutar-impresion', (event) => {
                    const url = Array.isArray(event) ? event[0].url : event.url;
                    if (!url) return;

                    let viejoIframe = document.getElementById('iframe-impresion');
                    if (viejoIframe) viejoIframe.remove();

                    const iframe = document.createElement('iframe');
                    iframe.id = 'iframe-impresion';
                    iframe.style.position = 'fixed';
                    iframe.style.right = '0';
                    iframe.style.bottom = '0';
                    iframe.style.width = '0';
                    iframe.style.height = '0';
                    iframe.style.border = '0';
                    iframe.src = url;

                    iframe.onload = function() {
                        setTimeout(() => {
                            try {
                                iframe.contentWindow.focus();
                                iframe.contentWindow.print();
                            } catch (e) {
                                console.error(e);
                            }
                            
                            setTimeout(() => {
                                if (iframe && iframe.parentNode) {
                                    iframe.parentNode.removeChild(iframe);
                                }
                            }, 1000);

                        }, 300);
                    };

                    document.body.appendChild(iframe);
                });
            }
        });
    </script>
</div>