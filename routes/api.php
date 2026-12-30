<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Sindicato;
use App\Models\Socio;
use App\Models\Control;
use App\Models\ControlRecorrido;
use App\Services\RuletaOperativaService;
use Carbon\Carbon;

function construirUrlStorage(?string $ruta): ?string
{
    if ($ruta === null) {
        return null;
    }

    $limpia = trim($ruta);
    if ($limpia === '') {
        return null;
    }

    if (str_starts_with($limpia, 'http://') || str_starts_with($limpia, 'https://')) {
        return $limpia;
    }

    $limpia = ltrim($limpia, '/');
    if (str_starts_with($limpia, 'public/')) {
        $limpia = substr($limpia, 7);
    }
    if (!str_starts_with($limpia, 'storage/')) {
        $limpia = 'storage/' . $limpia;
    }

    return url($limpia);
}

Route::get('/ruleta', function (RuletaOperativaService $service) {
    $estado = $service->obtenerEstadoRuleta();

    return response()->json([
        'status'          => 'ok',
        'fecha'           => $estado['fecha'],
        'fecha_texto'     => $estado['fecha_formateada'],
        'cantidad_activa' => $estado['cantidad_activa'],
        'esta_balanceado' => $estado['esta_balanceado'],
        'ruleta'          => $estado['asignaciones'],
    ], 200, [], JSON_UNESCAPED_UNICODE);
});

Route::post('/login', function (Request $request) {
    $ci = trim((string) $request->input('ci', ''));
    $codigo = trim((string) $request->input('codigo', ''));

    $sindicato = Sindicato::first();
    // En configuracion-sindicato.blade aparece $logo_actual; revisamos ambos por seguridad
    $rawLogo = $sindicato?->logo_actual ?? $sindicato?->logo ?? null;

    $tema = [
        'nombre_sindicato' => $sindicato?->nombre ?? 'Sindicato',
        'logo_url'         => construirUrlStorage($rawLogo),
        'color_fondo'      => $sindicato?->color_fondo ?? '#f4f6f9',
        'color_primario'   => $sindicato?->color_primario ?? '#1a429b',
        'color_secundario' => $sindicato?->color_secundario ?? '#fbd214',
    ];

    if ($ci === '' || $codigo === '') {
        return response()->json([
            'status'  => 'error',
            'message' => 'Ingrese su C.I. y su código. Si tiene problemas, comuníquese con el sindicato.',
            'tema'    => $tema,
        ], 422, [], JSON_UNESCAPED_UNICODE);
    }

    // 1. Buscar en Socios por código
    $socio = Socio::whereRaw('LOWER(codigo) = ?', [mb_strtolower($codigo)])->first();
    if ($socio) {
        $esVacante = strtoupper(trim((string) $socio->nombre_completo)) === 'VACANTE';
        $ciSocio = trim((string) $socio->ci);

        if ($esVacante || $ciSocio === '') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Este código no tiene un C.I. habilitado o está disponible. Comuníquese con el sindicato para más detalles.',
                'tema'    => $tema,
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        if (mb_strtolower($ciSocio) !== mb_strtolower($ci)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Datos incorrectos. Verifique su C.I. y código o comuníquese con el sindicato para más detalles.',
                'tema'    => $tema,
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        return response()->json([
            'status' => 'ok',
            'tema'   => $tema,
            'usuario' => [
                'id'         => $socio->id,
                'rol'        => 'socio',
                'tipo_socio' => $socio->tipo_socio ?? 'Socio',
                'nombre'     => $socio->nombre_completo,
                'ci'         => $socio->ci,
                'codigo'     => $socio->codigo,
                'placa'      => $socio->placa,
                'grupo_id'   => $socio->grupo_id,
                'foto_url'   => construirUrlStorage($socio->foto_path ?? null),
            ],
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    // 2. Buscar en Personal de Control de Paradas por codigo_control
    $control = Control::whereRaw('LOWER(codigo_control) = ?', [mb_strtolower($codigo)])->first();
    if ($control) {
        $ciControl = trim((string) $control->ci);

        if ($ciControl === '') {
            return response()->json([
                'status'  => 'error',
                'message' => 'Este código no tiene un C.I. habilitado. Comuníquese con el sindicato para más detalles.',
                'tema'    => $tema,
            ], 403, [], JSON_UNESCAPED_UNICODE);
        }

        if (mb_strtolower($ciControl) !== mb_strtolower($ci)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Datos incorrectos. Verifique su C.I. y código o comuníquese con el sindicato para más detalles.',
                'tema'    => $tema,
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        $nombreCompleto = trim(($control->nombres ?? '') . ' ' . ($control->apellidos ?? ''));

        return response()->json([
            'status' => 'ok',
            'tema'   => $tema,
            'usuario' => [
                'id'       => $control->id,
                'rol'      => 'controlador',
                'nombre'   => $nombreCompleto !== '' ? $nombreCompleto : 'Control de Parada',
                'ci'       => $control->ci,
                'codigo'   => $control->codigo_control,
                'grupo_id' => $control->grupo_id,
                'foto_url' => construirUrlStorage($control->foto_path ?? null),
            ],
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    return response()->json([
        'status'  => 'error',
        'message' => 'Datos incorrectos o código no registrado. Comuníquese con el sindicato para más detalles.',
        'tema'    => $tema,
    ], 401, [], JSON_UNESCAPED_UNICODE);
});

// 3. Registrar escaneo QR de recorrido desde la App Móvil (Controlador)
Route::post('/recorridos/registrar', function (Request $request, RuletaOperativaService $ruletaService) {
    $data = $request->validate([
        'socio_id'            => 'nullable|exists:socios,id',
        'codigo_socio'        => 'required|string',
        'control_id'          => 'required|integer',
        'linea_id'            => 'nullable|integer',
        'numero_linea'        => 'nullable|string',
        'fecha_recorrido'     => 'nullable|date',
        'fecha_generacion_qr' => 'required|date',
        'hora_generacion_qr'  => 'required|string',
        'timestamp_qr'        => 'required|numeric',
        'latitud_qr'          => 'nullable|numeric',
        'longitud_qr'         => 'nullable|numeric',
        'precision_gps_qr'    => 'nullable|numeric',
        'fecha_hora_escaneo'  => 'nullable|date',
        'estado_cumplimiento' => 'nullable|string',
        'observacion'         => 'nullable|string',
    ]);

    $zona = 'America/La_Paz';

    $socio = !empty($data['socio_id'])
        ? Socio::find($data['socio_id'])
        : Socio::whereRaw('LOWER(codigo) = ?', [mb_strtolower(trim($data['codigo_socio']))])->first();

    if (!$socio) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Socio no encontrado en el sistema.',
        ], 404, [], JSON_UNESCAPED_UNICODE);
    }

    $control = Control::find($data['control_id']);
    $fechaRecorrido = $data['fecha_recorrido'] ?? Carbon::now($zona)->format('Y-m-d');
    $fechaHoraEscaneo = $data['fecha_hora_escaneo'] ?? Carbon::now($zona)->format('Y-m-d H:i:s');

    // Verificación automática con la Ruleta Operativa en la fecha del recorrido
    $estadoRuleta = $ruletaService->obtenerEstadoRuleta($fechaRecorrido);
    $asignacionGrupo = collect($estadoRuleta['asignaciones'])->firstWhere('grupo_id', $socio->grupo_id);

    $lineaId = $data['linea_id'] ?? ($asignacionGrupo['linea_id'] ?? null);
    $numeroLinea = $data['numero_linea'] ?? ($asignacionGrupo['numero_linea'] ?? null);

    $estadoCumplimiento = $data['estado_cumplimiento'] ?? 'cumplido';
    $observaciones = [];

    if (!empty($data['observacion'])) {
        $observaciones[] = $data['observacion'];
    }

    if (!$asignacionGrupo) {
        $estadoCumplimiento = 'observado';
        $observaciones[] = 'El grupo del socio no estaba operando en la ruleta en esta fecha.';
    } elseif ($numeroLinea && (string) $asignacionGrupo['numero_linea'] !== (string) $numeroLinea) {
        $estadoCumplimiento = 'observado';
        $observaciones[] = "Línea incorrecta: operó en Línea {$numeroLinea}, pero correspondía Línea {$asignacionGrupo['numero_linea']}.";
    }

    if ($control && $control->grupo_id && $socio->grupo_id && (int) $control->grupo_id !== (int) $socio->grupo_id) {
        $estadoCumplimiento = 'observado';
        $observaciones[] = 'Escaneado por controlador asignado a otro grupo.';
    }

    $recorrido = ControlRecorrido::create([
        'socio_id'            => $socio->id,
        'control_id'          => $data['control_id'],
        'grupo_id'            => $socio->grupo_id,
        'linea_id'            => $lineaId,
        'codigo_socio'        => $socio->codigo ?? $data['codigo_socio'],
        'tipo_socio'          => $socio->tipo_socio,
        'placa_registrada'    => $socio->placa ?? 'S/P',
        'numero_linea'        => $numeroLinea,
        'fecha_recorrido'     => $fechaRecorrido,
        'fecha_generacion_qr' => $data['fecha_generacion_qr'],
        'hora_generacion_qr'  => $data['hora_generacion_qr'],
        'timestamp_qr'        => $data['timestamp_qr'],
        'latitud_qr'          => $data['latitud_qr'] ?? null,
        'longitud_qr'         => $data['longitud_qr'] ?? null,
        'precision_gps_qr'    => $data['precision_gps_qr'] ?? null,
        'fecha_hora_escaneo'  => $fechaHoraEscaneo,
        'estado_cumplimiento' => $estadoCumplimiento,
        'observacion'         => !empty($observaciones) ? implode(' | ', $observaciones) : null,
    ]);

    return response()->json([
        'status'    => 'ok',
        'message'   => 'Recorrido registrado correctamente.',
        'recorrido' => $recorrido,
    ], 201, [], JSON_UNESCAPED_UNICODE);
});

// 4. Consultar historial de recorridos de un socio desde la App Móvil
Route::get('/recorridos/socio/{codigo}', function (Request $request, string $codigo) {
    $socio = Socio::whereRaw('LOWER(codigo) = ?', [mb_strtolower(trim($codigo))])->first();

    if (!$socio) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Socio no encontrado.',
        ], 404, [], JSON_UNESCAPED_UNICODE);
    }

    $fecha = $request->query('fecha', Carbon::now('America/La_Paz')->format('Y-m-d'));

    $recorridos = ControlRecorrido::with(['linea', 'grupo', 'control'])
        ->where('socio_id', $socio->id)
        ->whereDate('fecha_recorrido', $fecha)
        ->orderBy('fecha_hora_escaneo', 'desc')
        ->get();

    return response()->json([
        'status'     => 'ok',
        'fecha'      => $fecha,
        'recorridos' => $recorridos,
    ], 200, [], JSON_UNESCAPED_UNICODE);
});