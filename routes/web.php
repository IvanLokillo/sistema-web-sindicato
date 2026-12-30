<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\UserManagement;
use App\Livewire\AssignModules;
use App\Livewire\Socios\{CreateSocio, ListSocios, ShowTarjeta, EditSocio};
use App\Livewire\Grupos\{CreateGrupo, ListGrupos, PrintGrupo};
use App\Livewire\Grupos\EditGrupo;
use App\Livewire\Lineas\GestionLineas;
use App\Livewire\Controles\GestionControles;
use App\Livewire\Recaudaciones\{Taquilla, Aportes};
use App\Livewire\Extractos\{IndexExtractos, DeudasExtractos};
use Illuminate\Support\Facades\Route;
use App\Livewire\Sanciones\Reglamentos;
use App\Livewire\Sanciones\Historial;
use App\Livewire\Gestiones\GestionesPasadas;
use App\Livewire\Gestiones\DirectorioManager;
use App\Livewire\Gestiones\GruposGestionesPasadas;
use App\Livewire\Configuracion\RespaldosSistema;
use App\Livewire\ConfiguracionSindicato;
use App\Livewire\Extractos\PagosAtrasados;
use App\Services\RuletaOperativaService;
use App\Livewire\Operativa\HistorialRecorridos;

Route::get('/', fn() => redirect('/login'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // Módulos Administrativos
    Route::middleware(['module:usuarios'])->group(function () {
        Route::get('/usuarios', UserManagement::class)->name('users.index');
        Route::get('/asignar-modulos', AssignModules::class)->name('asignar.modulos');
    });

    //Funcion configuracion del sistema(osea lo de los colores)

    Route::get('/configuracion-sindicato', ConfiguracionSindicato::class)->name('configuracion.sindicato');

    // Módulo Afiliados
    Route::middleware(['module:afiliados'])->group(function () {
        Route::get('/afiliados/crear', CreateSocio::class)->name('socios.create');
        Route::get('/afiliados', ListSocios::class)->name('socios.index');
        Route::get('/afiliados/{id}/editar', EditSocio::class)->name('socios.edit');
        Route::get('/afiliados/{socio}/tarjeta', ShowTarjeta::class)->name('socios.tarjeta');
    });

    // Módulo Grupos
    Route::middleware(['module:grupos'])->group(function () {
        Route::get('/grupos/crear', CreateGrupo::class)->name('grupos.create');
        Route::get('/grupos', ListGrupos::class)->name('grupos.index');
        Route::get('/grupos/{grupo}/print/{tipo}', PrintGrupo::class)->name('grupos.print');
        Route::get('/grupos/{id}/edit', EditGrupo::class)->name('grupos.edit');
    });

    // Módulo Vehículos
    Route::middleware(['module:vehiculos'])->group(function () {
        Route::get('/lineas', GestionLineas::class)->name('lineas.index');
        Route::get('/controles', GestionControles::class)->name('controles.index');
    });

    // Módulo Aportes
    Route::middleware(['module:aportes'])->group(function () {
        Route::get('/taquilla-aportes', Aportes::class)->name('recaudaciones.aportes');
    });

    // Módulo Hojas de Ruta
    Route::middleware(['module:hojas_ruta'])->group(function () {
        Route::get('/taquilla', Taquilla::class)->name('recaudaciones.taquilla');
    });

    // Módulo Extractos
    Route::middleware(['module:extractos'])->group(function () {
        Route::get('/extractos', IndexExtractos::class)->name('extractos.index');
        Route::get('/extractos/deudas', DeudasExtractos::class)->name('extractos.deudas');
        Route::get('/extractos/imprimir/{socio_id}', function ($socio_id) {
            $socio = \App\Models\Socio::findOrFail($socio_id);
            $records = \App\Models\Recaudacion::where('socio_id', $socio_id)->orderBy('fecha_emision', 'asc')->get();
            $saldoAcumulado = 0;
            $movimientos = [];
            foreach ($records as $record) {
                $esPendiente = ($record->estado == 'pendiente');
                $textoBase = !empty($record->numero_recibo) ? ltrim($record->numero_recibo, '#') : ($record->concepto ?? 'H.R. SEMANAL / APORTE');
                $conceptoFinal = ($esPendiente ? "DEUDA " : "") . $textoBase;
                $venta = $esPendiente ? $record->monto : 0;
                $cobro = !$esPendiente ? $record->monto : 0;
                $esPendiente ? $saldoAcumulado += $record->monto : $saldoAcumulado -= $record->monto;
                if ($saldoAcumulado < 0) $saldoAcumulado = 0;
                $movimientos[] = ['fecha' => \Carbon\Carbon::parse($record->fecha_emision)->format('d-m-Y'), 'concepto' => $conceptoFinal, 'venta' => $venta, 'cobro' => $cobro, 'saldo' => $saldoAcumulado];
            }
            return view('livewire.extractos.imprimir', compact('socio', 'movimientos'));
        })->name('extractos.imprimir');
        Route::get('/extractos/pagos-atrasados', PagosAtrasados::class)->name('extractos.pagos-atrasados');
    });

    // Perfil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Agrega esta nueva ruta para la impresión de tickets de recaudación
    Route::get('/recaudaciones/imprimir/{id}', function ($id) {
        $recaudacion = \App\Models\Recaudacion::with('socio', 'cajero')->findOrFail($id);
        return view('Recaudaciones.imprimir', compact('recaudacion'));
    })->name('recaudaciones.imprimir')->middleware('auth');


    Route::get('/sanciones/historial', Historial::class)->name('sanciones.historial');
    Route::get('/sanciones/reglamentos', Reglamentos::class)->name('sanciones.reglamentos');
    Route::get('/sanciones/imprimir/{id}', function ($id) {
        $socio = \App\Models\Socio::with(['sanciones.reglamento'])->findOrFail($id);
        return view('livewire.sanciones.print', compact('socio'));
    })->name('sanciones.print');

    

    // ==========================================
    // MÓDULO: GESTIONES PASADAS Y DIRECTORIOS
    // ==========================================
    
    // 1. Resumen Mensual
    Route::get('/gestiones-pasadas', GestionesPasadas::class)->name('gestiones.index');
    Route::get('/gestiones-pasadas/imprimir/{gestion}', function ($gestion) {
        $meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $resumen_mensual = [];
        $total_ingresos = 0;
        $total_deudas = 0;

        $anioActual = \Carbon\Carbon::now('America/La_Paz')->year;
        $mesActual = \Carbon\Carbon::now('America/La_Paz')->month; 
        $limiteMeses = ($gestion == $anioActual) ? $mesActual : 12;

        $recaudacionesAnio = \App\Models\Recaudacion::whereYear('fecha_emision', $gestion)->get();

        for ($i = 1; $i <= $limiteMeses; $i++) {
            $recaudacionesMes = $recaudacionesAnio->filter(function($record) use ($i) {
                return \Carbon\Carbon::parse($record->fecha_emision)->month == $i;
            });

            $ingreso_mes = 0;
            $deuda_mes = 0;

            foreach ($recaudacionesMes as $record) {
                $estado = strtolower($record->estado);
                if (in_array($estado, ['pagado', 'valido', 'completado'])) {
                    $ingreso_mes += $record->monto;
                } elseif ($estado === 'pendiente') {
                    $deuda_mes += $record->monto;
                }
            }

            $resumen_mensual[] = [
                'mes' => $meses[$i - 1],
                'ingresos' => $ingreso_mes,
                'deudas' => $deuda_mes
            ];

            $total_ingresos += $ingreso_mes;
            $total_deudas += $deuda_mes;
        }

        // Nombre estático o directo para evitar la consulta SQL fallida
        $nombreSindicato = 'SINDICATO DE TRANSPORTE';

        return view('livewire.gestiones.print', compact('gestion', 'resumen_mensual', 'total_ingresos', 'total_deudas', 'nombreSindicato'));
    })->name('gestiones.imprimir');

    // 2. Resumen por Grupos
    Route::get('/gestiones-pasadas/grupos', GruposGestionesPasadas::class)->name('gestiones.grupos');
    Route::get('/gestiones-pasadas/grupos/imprimir/{gestion}', function ($gestion) {
        // Obtenemos todos los grupos del sistema para asegurar que aparezcan completos
        $grupos = \App\Models\Grupo::orderBy('nombre', 'asc')->get();

        // Consulta de recaudaciones agrupadas por el ID del grupo para la gestión solicitada
        $recaudacionesGrupos = \Illuminate\Support\Facades\DB::table('recaudaciones')
            ->join('socios', 'recaudaciones.socio_id', '=', 'socios.id')
            ->select(
                'socios.grupo_id',
                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN recaudaciones.estado IN ('pagado', 'valido', 'completado') THEN recaudaciones.monto ELSE 0 END) as ingresos"),
                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN recaudaciones.estado = 'pendiente' THEN recaudaciones.monto ELSE 0 END) as deudas")
            )
            ->whereYear('recaudaciones.fecha_emision', $gestion)
            ->groupBy('socios.grupo_id')
            ->get()
            ->keyBy('grupo_id');

        $resumen_grupos = [];
        $total_ingresos = 0;
        $total_deudas = 0;

        foreach ($grupos as $grupo) {
            $datos = $recaudacionesGrupos->get($grupo->id);
            $ingresos = $datos ? (float)$datos->ingresos : 0.0;
            $deudas = $datos ? (float)$datos->deudas : 0.0;

            $resumen_grupos[] = [
                'nombre_grupo' => $grupo->nombre,
                'ingresos' => $ingresos,
                'deudas' => $deudas
            ];

            $total_ingresos += $ingresos;
            $total_deudas += $deudas;
        }

        return view('livewire.gestiones.print-grupos', compact('gestion', 'resumen_grupos', 'total_ingresos', 'total_deudas'));
    })->name('gestiones.grupos.imprimir');

    // 3. Admin Directorio
    Route::get('/directorios', DirectorioManager::class)->name('directorios.index');

    Route::get('/configuracion/respaldos', RespaldosSistema::class)->name('configuracion.respaldos');

    // Sub modulo recorridos
    Route::get('/operativa/recorridos', HistorialRecorridos::class)->name('operativa.recorridos');
});


require __DIR__ . '/auth.php';
