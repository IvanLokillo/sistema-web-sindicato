<div>
    <!-- Alertas -->
    @if($mensaje)
        <div class="alert alert-{{ $tipoAlerta }} alert-dismissible fade show" role="alert">
            {{ $mensaje }}
            <button type="button" class="close" wire:click="$set('mensaje', '')" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Panel Izquierdo: Acciones -->
        <div class="col-md-4">
            
            <!-- Bloque: Generar Respaldo -->
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cloud-upload-alt mr-2"></i> Generar Respaldo</h3>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted">
                        Crea una copia de seguridad actual (SQL) de toda la base de datos.
                    </p>
                    
                    <button wire:click="generarRespaldo" wire:loading.attr="disabled" class="btn btn-primary btn-lg btn-block mt-3 shadow-sm">
                        <span wire:loading.remove wire:target="generarRespaldo"><i class="fas fa-save mr-2"></i> Crear Respaldo Ahora</span>
                        <span wire:loading wire:target="generarRespaldo"><i class="fas fa-spinner fa-spin mr-2"></i> Generando...</span>
                    </button>
                </div>
            </div>

            <!-- Bloque: Cargar Respaldo Externo -->
            <div class="card card-success card-outline mt-3">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-import mr-2"></i> Subir y Restaurar</h3>
                </div>
                <div class="card-body">
                    <p class="text-muted text-sm">Sube un archivo de respaldo (.sql o .zip) para restaurar la información.</p>
                    
                    <form wire:submit.prevent="cargarRespaldo">
                        <div class="form-group">
                            <div class="custom-file">
                                <input type="file" wire:model="archivoRespaldo" class="custom-file-input" id="customFile" accept=".sql,.zip,.json">
                                <label class="custom-file-label" for="customFile">
                                    {{ $archivoRespaldo ? $archivoRespaldo->getClientOriginalName() : 'Elegir archivo...' }}
                                </label>
                            </div>
                            @error('archivoRespaldo') <span class="text-danger small">{{ $message }}</span> @enderror
                            
                            <!-- Indicador animado al SELECCIONAR el archivo -->
                            <div wire:loading wire:target="archivoRespaldo" class="text-info mt-2 small font-weight-bold">
                                <i class="fas fa-circle-notch fa-spin mr-1"></i> Preparando archivo para subida...
                            </div>
                        </div>

                        <!-- Botón con indicador animado al CARGAR el formulario -->
                        <button type="submit" class="btn btn-success btn-block mt-2 shadow-sm" wire:loading.attr="disabled" wire:target="archivoRespaldo, cargarRespaldo">
                            <span wire:loading.remove wire:target="cargarRespaldo"><i class="fas fa-upload mr-2"></i> Iniciar Restauración</span>
                            <span wire:loading wire:target="cargarRespaldo"><i class="fas fa-spinner fa-spin mr-2"></i> Extrayendo y Restaurando...</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Panel Derecho: Tabla de Historial -->
        <div class="col-md-8">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-2"></i> Historial de Respaldos Locales</h3>
                    <div class="card-tools">
                        <button wire:click="$refresh" class="btn btn-tool" title="Actualizar lista">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-hover text-center m-0">
                        <thead class="thead-dark">
                            <tr>
                                <th>Fecha y Hora</th>
                                <th>Nombre del Archivo</th>
                                <th>Tamaño</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($respaldos as $respaldo)
                                <tr>
                                    <td class="align-middle">{{ $respaldo['fecha'] }}</td>
                                    <td class="text-left align-middle">
                                        @if(Str::endsWith($respaldo['nombre'], '.sql'))
                                            <i class="fas fa-database text-primary mr-2"></i>
                                        @elseif(Str::endsWith($respaldo['nombre'], '.zip'))
                                            <i class="fas fa-file-archive text-warning mr-2"></i>
                                        @else
                                            <i class="fas fa-file-code text-secondary mr-2"></i>
                                        @endif
                                        {{ $respaldo['nombre'] }}
                                    </td>
                                    <td class="align-middle">{{ $respaldo['tamaño'] }}</td>
                                    <td class="align-middle">
                                        <button wire:click="descargar('{{ $respaldo['nombre'] }}')" class="btn btn-sm btn-info" title="Descargar">
                                            <i class="fas fa-download"></i>
                                        </button>
                                        
                                        <button wire:click="eliminar('{{ $respaldo['nombre'] }}')" 
                                                wire:confirm="¿Estás seguro de eliminar este archivo de respaldo permanentemente?" 
                                                class="btn btn-sm btn-danger" 
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-folder-open text-muted mb-3" style="font-size: 2rem;"></i><br>
                                        No hay respaldos generados ni subidos todavía.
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
@script
    <script>
        $wire.on('respaldo-restaurado', () => {
            // Si usas SweetAlert2 en tu plantilla
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¡Restauración Completa!',
                    text: 'El sistema ha cargado los datos correctamente.',
                    icon: 'success',
                    timer: 3500,
                    showConfirmButton: false
                });
            } else {
                // Notificación básica de reserva
                alert('✅ ¡Restauración Completa! El archivo se cargó correctamente.');
            }
        });
    </script>
    @endscript