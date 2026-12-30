<?php

namespace App\Services;

use App\Models\Linea;
use App\Models\Grupo;
use Carbon\Carbon;

class RuletaOperativaService
{
    /**
     * Calcula la distribución de la ruleta mediante permutación circular diaria.
     *
     * @param string|null $fechaConsulta Fecha en formato Y-m-d (por defecto hoy en La Paz)
     * @return array
     */
    public function obtenerEstadoRuleta(?string $fechaConsulta = null): array
    {
        $zonaHoraria = 'America/La_Paz';
        $fecha = $fechaConsulta
            ? Carbon::parse($fechaConsulta, $zonaHoraria)->startOfDay()
            : Carbon::now($zonaHoraria)->startOfDay();

        // Fecha ancla fija para el conteo continuo de días (a las 00:00 cambia el día)
        $fechaBase = Carbon::create(2026, 1, 1, 0, 0, 0, $zonaHoraria)->startOfDay();

        // Obtenemos líneas y grupos ordenados cronológicamente por ID
        $todasLineas = Linea::orderBy('id', 'asc')->get();
        $todosGrupos = Grupo::orderBy('id', 'asc')->get();

        $totalLineas = $todasLineas->count();
        $totalGrupos = $todosGrupos->count();

        // Regla de emparejamiento estricto: N = min(Lineas, Grupos)
        $cantidadActiva = min($totalLineas, $totalGrupos);

        // Elementos activos dentro de la ruleta
        $lineasActivas = $todasLineas->take($cantidadActiva)->values();
        $gruposActivos = $todosGrupos->take($cantidadActiva)->values();

        // Elementos excedentes en espera de su par
        $lineasEnEspera = $todasLineas->slice($cantidadActiva)->values();
        $gruposEnEspera = $todosGrupos->slice($cantidadActiva)->values();

        $asignaciones = [];
        $desplazamiento = 0;

        if ($cantidadActiva > 0) {
            // Días transcurridos desde la fecha ancla
            $diasTranscurridos = $fechaBase->diffInDays($fecha, false);
            
            // Desplazamiento circular modular (funciona incluso si se consulta una fecha pasada)
            $desplazamiento = (($diasTranscurridos % $cantidadActiva) + $cantidadActiva) % $cantidadActiva;

            // Permutación circular: cada grupo i ocupa la línea (i + desplazamiento) mod N
            for ($i = 0; $i < $cantidadActiva; $i++) {
                $indiceGrupo = ($i + $desplazamiento) % $cantidadActiva;
                $linea = $lineasActivas[$i];
                $grupo = $gruposActivos[$indiceGrupo];

                $asignaciones[] = [
                    'posicion'     => $i + 1,
                    'linea_id'     => $linea->id,
                    'numero_linea' => $linea->numero_linea,
                    'origen'       => $linea->origen,
                    'destino'      => $linea->destino,
                    'grupo_id'     => $grupo->id,
                    'grupo_nombre' => $grupo->nombre,
                    'grupo_codigo' => $grupo->codigo,
                ];
            }
        }

        return [
            'fecha'            => $fecha->format('Y-m-d'),
            'fecha_formateada' => $fecha->locale('es')->translatedFormat('l, d \d\e F \d\e Y'),
            'total_lineas'     => $totalLineas,
            'total_grupos'     => $totalGrupos,
            'cantidad_activa'  => $cantidadActiva,
            'desplazamiento'   => $desplazamiento,
            'esta_balanceado'  => $totalLineas === $totalGrupos && $totalLineas > 0,
            'asignaciones'     => $asignaciones,
            'lineas_espera'    => $lineasEnEspera,
            'grupos_espera'    => $gruposEnEspera,
        ];
    }
}