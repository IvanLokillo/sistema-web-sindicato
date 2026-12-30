<div class="container-fluid">
    <style>
        /* Paleta de colores MINISUR (Variables preparadas para el futuro cambiador de temas) */
        :root {
            --minisur-azul: #1a429b;
            --minisur-amarillo: #fbd214;
            --minisur-azul-oscuro: #0f2c6b;
        }

        /* Diseño de la Tarjeta */
        .card-minisur {
            border-top: 4px solid var(--minisur-amarillo);
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-bottom: none;
            border-left: none;
            border-right: none;
        }

        .card-header-minisur {
            background-color: var(--minisur-azul) !important;
            color: #ffffff !important;
            border-radius: 8px 8px 0 0;
        }

        .card-header-minisur .card-title i {
            color: var(--minisur-amarillo);
            margin-right: 8px;
        }

        /* Estilo personalizado para los Switches */
        .custom-control-input:checked ~ .custom-control-label::before {
            border-color: var(--minisur-azul);
            background-color: var(--minisur-azul);
        }
        
        .custom-switch .custom-control-input:checked ~ .custom-control-label::after {
            background-color: var(--minisur-amarillo);
        }

        .custom-control-input:focus ~ .custom-control-label::before {
            box-shadow: 0 0 0 0.2rem rgba(26, 66, 155, 0.25);
        }

        /* Mejoras visuales a la tabla */
        .table-hover tbody tr:hover {
            background-color: rgba(26, 66, 155, 0.05);
        }
        
        .module-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 12px;
            padding: 10px 0;
        }

        .badge-admin {
            background-color: var(--minisur-amarillo);
            color: var(--minisur-azul-oscuro);
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
        }
        
        .user-avatar {
            width: 45px; 
            height: 45px; 
            border: 2px solid var(--minisur-amarillo);
            background-color: var(--minisur-azul);
            color: white;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-minisur">
                <div class="card-header card-header-minisur">
                    <h3 class="card-title">
                        <i class="fas fa-shield-alt"></i> Panel de Asignación de Módulos
                    </h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background-color: #f8f9fa; color: var(--minisur-azul-oscuro); border-bottom: 2px solid #dee2e6;">
                                <tr>
                                    <th class="py-3 px-4" style="width: 35%;">Información del Usuario</th>
                                    <th class="py-3 px-4">Accesos Permitidos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    @php
                                        // Comprobamos si el usuario es administrador
                                        $esAdmin = $user->can('admin-only'); 
                                        // Obtenemos los módulos asignados
                                        $userModules = isset($permisosActuales[$user->id]) 
                                            ? $permisosActuales[$user->id]->pluck('module_name')->toArray() 
                                            : [];
                                    @endphp
                                    <tr>
                                        <td class="px-4 py-3 border-right">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center user-avatar shadow-sm">
                                                        <i class="fas fa-user"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 font-weight-bold" style="color: var(--minisur-azul-oscuro);">
                                                        {{ $user->name }}
                                                    </h6>
                                                    <small class="text-muted d-block mb-1">{{ $user->email }}</small>
                                                    @if($esAdmin)
                                                        <span class="badge badge-admin mt-1">
                                                            <i class="fas fa-star mr-1"></i> Administrador Total
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="module-container">
                                                @foreach($modulosDisponibles as $key => $nombre)
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" 
                                                               class="custom-control-input" 
                                                               id="switch_{{ $user->id }}_{{ $key }}"
                                                               wire:click="toggleModule({{ $user->id }}, '{{ $key }}')"
                                                               @if(in_array($key, $userModules) || $esAdmin) checked @endif
                                                               @if($esAdmin) disabled title="El administrador tiene acceso a todos los módulos por defecto" @endif>
                                                        <label class="custom-control-label text-muted" style="cursor: pointer; font-size: 0.95rem;" for="switch_{{ $user->id }}_{{ $key }}">
                                                            {{ $nombre }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>