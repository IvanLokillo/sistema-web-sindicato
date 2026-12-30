<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema Institucional</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @livewireStyles
    
    @php
        $configSindicato = null;
        try {
            $configSindicato = \App\Models\Sindicato::first();
        } catch (\Exception $e) {
            // Silencioso
        }
        
        $c_primario = ($configSindicato && !empty($configSindicato->color_primario)) ? $configSindicato->color_primario : '#1a429b';
        $c_secundario = ($configSindicato && !empty($configSindicato->color_secundario)) ? $configSindicato->color_secundario : '#fbd214';
        $c_fondo = ($configSindicato && !empty($configSindicato->color_fondo)) ? $configSindicato->color_fondo : '#0f2c6b';
        
        $nombreSindicato = ($configSindicato && !empty($configSindicato->nombre)) ? $configSindicato->nombre : 'Sindicato';
        $logoSindicato = ($configSindicato && !empty($configSindicato->logo)) ? $configSindicato->logo : null;
    @endphp

    <style>
        /* Variables CSS Dinámicas */
        :root {
            --color-primario: {{ $c_primario }};
            --color-secundario: {{ $c_secundario }};
            --color-fondo: {{ $c_fondo }};
        }

        .main-header { 
            background-color: var(--color-primario) !important; 
            border-bottom: 4px solid var(--color-secundario) !important; 
        }
        
        .main-sidebar { 
            background-color: var(--color-fondo) !important; 
        }
        
        .brand-link { 
            background-color: var(--color-primario) !important; 
            color: var(--color-secundario) !important; 
            border-bottom: none !important; 
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }
        
        .brand-link img { max-height: 40px; margin-right: 10px; }
        
        .nav-sidebar .nav-link { color: #ffffff !important; }
        .nav-sidebar .nav-link:hover { background-color: rgba(255, 255, 255, 0.1) !important; color: var(--color-secundario) !important; }
        .nav-treeview .nav-link { padding-left: 2rem !important; background-color: rgba(0,0,0,0.2) !important; }
        
        .nav-header-custom {
            color: var(--color-secundario) !important;
            font-size: 0.9rem;
            font-weight: bold;
            margin-top: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 5px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars" style="color:white;"></i></a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <!-- CORREGIDO: Enlace de perfil -->
                <li class="nav-item"><a href="{{ url('/profile') }}" class="nav-link" style="color: white;"><i class="fas fa-user"></i> Mi Perfil</a></li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link" style="color: white;"><i class="fas fa-sign-out-alt"></i> Salir</button>
                    </form>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar elevation-4">
            <!-- CORREGIDO: Enlace del logo principal -->
            <a href="{{ url('/') }}" class="brand-link text-center font-weight-bold">
                @if($logoSindicato)
                    <img src="{{ asset('storage/' . $logoSindicato) }}" alt="Logo" class="img-fluid" style="max-height: 35px;">
                @endif
                
                @if($nombreSindicato)
                    <span class="brand-text" style="font-size: 1.2rem;">{{ $nombreSindicato }}</span>
                @endif
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <!-- CORREGIDO: Enlace del Dashboard -->
                            <a href="{{ url('/dashboard') }}" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Panel Principal</p>
                            </a>
                        </li>

                        @php
                            $isAdmin = auth()->check() ? auth()->user()->can('admin-only') : false;
                            $misModulos = auth()->check() ? \Illuminate\Support\Facades\DB::table('module_user')
                                ->where('user_id', auth()->id())
                                ->pluck('module_name')
                                ->toArray() : [];
                        @endphp

                        @if($isAdmin)
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users-cog"></i>
                                <p>Usuarios y Ajustes<i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <!-- CORREGIDO: Enlace de usuarios -->
                                    <a href="{{ url('/usuarios') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Gestionar Usuarios</p></a>
                                </li>
                                <li class="nav-item">
                                    <!-- CORREGIDO: Enlace de asignar módulos -->
                                    <a href="{{ url('/asignar-modulos') }}" class="nav-link"><i class="far fa-circle nav-icon"></i><p>Asignar Módulos</p></a>
                                </li>
                                <li class="nav-item">
                                    <!-- CORREGIDO: Enlace de configuración -->
                                    <a href="{{ url('/configuracion-sindicato') }}" class="nav-link">
                                        <i class="fas fa-cogs nav-icon" style="color: var(--color-secundario);"></i><p>Ajustes del Sistema</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        <li class="nav-header nav-header-custom">
                            MÓDULOS DEL SISTEMA
                        </li>

                        @if($isAdmin || in_array('afiliados', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-user-check"></i>
                                <p>Afiliados <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('socios.create') }}" class="nav-link"><i class="far fa-circle nav-icon text-success"></i><p>Crear Socio</p></a></li>
                                <li class="nav-item"><a href="{{ route('socios.index') }}" class="nav-link"><i class="far fa-circle nav-icon text-info"></i><p>Ver Socios</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('sanciones', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-book" style="color: var(--color-secundario);"></i>
                                <p>Sanciones y Reglam... <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('sanciones.historial') }}" class="nav-link"><i class="fas fa-history nav-icon text-warning"></i><p>Historial y Sanciones</p></a></li>
                                <li class="nav-item"><a href="{{ route('sanciones.reglamentos') }}" class="nav-link"><i class="fas fa-file-contract nav-icon text-info"></i><p>Config. de reglamentos</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('extractos', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-hand-holding-dollar" style="color: var(--color-secundario);"></i>
                                <p>Extractos <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('extractos.index') }}" class="nav-link"><i class="fas fa-file-invoice-dollar nav-icon text-info"></i><p>Ver Extractos</p></a></li>
                                <li class="nav-item"><a href="{{ route('extractos.deudas') }}" class="nav-link"><i class="fas fa-exclamation-triangle nav-icon text-danger"></i><p>Deudas de Extractos</p></a></li>
                                <li class="nav-item">
                                    <a href="{{ route('extractos.pagos-atrasados') }}" class="nav-link">
                                        <i class="fas fa-hand-holding-usd nav-icon text-warning"></i>
                                        <p>Cuotas Atrasadas</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('gestiones', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-calendar-alt text-white"></i>
                                <p>Gestiones Pasadas <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('gestiones.index') }}" class="nav-link"><i class="fas fa-file-invoice-dollar nav-icon text-primary"></i><p>Resumen Mensual</p></a></li>
                                <li class="nav-item"><a href="{{ route('gestiones.grupos') }}" class="nav-link"><i class="fas fa-users nav-icon text-success"></i><p>Resumen por Grupos</p></a></li>
                                <li class="nav-item"><a href="{{ route('directorios.index') }}" class="nav-link"><i class="fas fa-user-tie nav-icon" style="color: #17a2b8;"></i><p>Admin. Directorio</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('aportes', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link"><i class="nav-icon fas fa-money-bill text-info"></i><p>Aportes <i class="right fas fa-angle-left"></i></p></a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('recaudaciones.aportes') }}" class="nav-link"><i class="fas fa-cash-register nav-icon text-warning"></i><p>Taquilla Aportes</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('hojas_ruta', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-map-marked-alt text-success"></i>
                                <p>Hojas de Ruta <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('recaudaciones.taquilla') }}" class="nav-link"><i class="fas fa-cash-register nav-icon text-warning"></i><p>Taquilla</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('gestion_operativa', $misModulos))
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-mobile-alt" style="color: var(--color-secundario);"></i>
                                <p>Gestión Operativa <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('lineas.index') }}" class="nav-link"><i class="fas fa-route nav-icon"></i><p>Líneas y Rutas</p></a></li>
                                <li class="nav-item"><a href="{{ route('controles.index') }}" class="nav-link"><i class="fas fa-user-clock nav-icon"></i><p>Personal de Control</p></a></li>
                                <li class="nav-item"><a href="{{ route('operativa.recorridos') }}" class="nav-link"><i class="fas fa-qrcode nav-icon text-success"></i><p>Historial de Recorridos</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('grupos', $misModulos))
                        <li class="nav-item has-treeview"> 
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-layer-group text-warning"></i>
                                <p>Grupos <i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"><a href="{{ route('grupos.create') }}" class="nav-link"><i class="fas fa-plus-circle nav-icon text-info"></i><p>Crear Grupo</p></a></li>
                                <li class="nav-item"><a href="{{ route('grupos.index') }}" class="nav-link"><i class="fas fa-list nav-icon text-info"></i><p>Ver Grupos</p></a></li>
                            </ul>
                        </li>
                        @endif

                        @if($isAdmin || in_array('respaldos', $misModulos))
                        <li class="nav-item">
                            <a href="{{ route('configuracion.respaldos') }}" class="nav-link">
                                <i class="nav-icon fas fa-database text-warning"></i>
                                <p>Respaldos del Sistema</p>
                            </a>
                        </li>
                        @endif

                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <section class="content p-4">{{ $slot ?? '' }} @yield('content')</section>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script>
        window.addEventListener('openModal', event => $('#userModal').modal('show'));
        window.addEventListener('closeModal', event => {
            $('#userModal').modal('hide');
            $('.modal-backdrop').remove();
        });
    </script>
    @livewireScripts
</body>
</html>