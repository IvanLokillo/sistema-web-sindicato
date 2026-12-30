<div>
    <div class="row mb-4">
        <!-- Selector de Gestión -->
        <div class="col-md-4">
            <label for="gestion" class="font-weight-bold text-secondary">Seleccionar Gestión:</label>
            <select wire:model.live="gestion_seleccionada" id="gestion" class="form-control shadow-sm border-primary">
                <option value="">-- Seleccione una gestión --</option>
                @foreach($gestiones_disponibles as $year => $label)
                    <option value="{{ $year }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <!-- Botón de Imprimir -->
        <div class="col-md-8 text-right align-self-end">
            @if($gestion_seleccionada)
            <button wire:click="imprimirResumen" class="btn btn-warning shadow-sm font-weight-bold">
                <i class="fas fa-print"></i> Imprimir Resumen {{ $gestion_seleccionada }}
            </button>
            @endif
        </div>
    </div>

    @if($gestion_seleccionada)
    <div class="row">
        <!-- SECCIÓN PRINCIPAL: Resumen Financiero -->
        <div class="col-md-8">
            <div class="card card-primary card-outline shadow">
                <div class="card-header bg-white">
                    <h3 class="card-title font-weight-bold text-primary">
                        <i class="fas fa-chart-line mr-2"></i> Balance Mensual - Gestión {{ $gestion_seleccionada }}
                    </h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover text-center mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th class="text-left pl-4">Mes del Periodo</th>
                                <th>Ingresos Recaudados</th>
                                <th>Deudas Pendientes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resumen_mensual as $fila)
                            <tr>
                                <td class="text-left font-weight-bold pl-4 align-middle text-uppercase text-muted">
                                    {{ $fila['mes'] }}
                                </td>
                                <!-- Columna de Ingresos -->
                                <td class="align-middle">
                                    <span class="badge {{ $fila['ingresos'] > 0 ? 'bg-success' : 'bg-secondary' }} px-3 py-2" style="font-size: 1rem;">
                                        Bs. {{ number_format($fila['ingresos'], 2) }}
                                    </span>
                                </td>
                                <!-- Columna de Deudas -->
                                <td class="align-middle">
                                    <span class="badge {{ $fila['deudas'] > 0 ? 'bg-danger' : 'bg-secondary' }} px-3 py-2" style="font-size: 1rem;">
                                        Bs. {{ number_format($fila['deudas'], 2) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    No hay datos registrados para esta gestión.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="bg-dark text-white">
                            <tr>
                                <th class="text-left pl-4 py-3" style="font-size: 1.1rem;">TOTAL ANUAL</th>
                                <th class="text-success py-3" style="font-size: 1.2rem;">Bs. {{ number_format($total_ingresos_anio, 2) }}</th>
                                <th class="text-danger py-3" style="font-size: 1.2rem;">Bs. {{ number_format($total_deudas_anio, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- SECCIÓN LATERAL: Directorio (Colapsable) -->
        <div class="col-md-4">
            <div class="card card-info card-outline shadow">
                <div class="card-header bg-white">
                    <h3 class="card-title font-weight-bold text-info">
                        <i class="fas fa-users mr-2"></i> Directorio Encargado
                    </h3>
                </div>
                <div class="card-body text-center">
                    <a href="#" wire:click.prevent="toggleDirectorio" class="btn btn-outline-info btn-block font-weight-bold mb-3">
                        Ver Directorio ({{ $rango_directorio }})
                        <i class="fas {{ $mostrar_directorio ? 'fa-chevron-up' : 'fa-chevron-down' }} ml-2"></i>
                    </a>

                    @if($mostrar_directorio)
                    <div class="text-left animation__fadeIn">
                        @if(count($miembros_directorio) > 0)
                        <ul class="list-group list-group-flush border">
                            @foreach($miembros_directorio as $miembro)
                            <li class="list-group-item">
                                <span class="text-info font-weight-bold">{{ $miembro->cargo ?? 'Cargo' }}</span> <br>
                                <span class="text-dark">{{ $miembro->nombre_persona ?? 'Nombre no asignado' }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <div class="alert alert-warning text-sm">
                            <i class="fas fa-exclamation-triangle"></i> No hay miembros registrados para esta gestión.
                        </div>
                        @endif
                        <p class="text-muted mt-3 small text-center mb-0">
                            Administrado desde el módulo de Directorios.
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- SCRIPT DE IMPRESIÓN (Sin cambios) -->
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('ejecutar-impresion', (event) => {
            const url = Array.isArray(event) ? event[0].url : event.url;

            if (!url) {
                console.error('No se recibió la URL de impresión.');
                return;
            }

            let viejoIframe = document.getElementById('iframe-impresion');
            if (viejoIframe) {
                viejoIframe.remove();
            }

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
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                }, 300);
            };

            document.body.appendChild(iframe);
        });
    });
</script>