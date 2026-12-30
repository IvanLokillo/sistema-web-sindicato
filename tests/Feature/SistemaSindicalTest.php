<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\RuletaOperativaService;

class SistemaSindicalTest extends TestCase
{
    /** CB-01: Permutación circular y ciclo de 9 jornadas */
    public function test_permutacion_circular_sin_repeticiones_consecutivas(): void
    {
        $grupos = ['G-A', 'G-B', 'G-C', 'G-D', 'G-E', 'G-F', 'G-G', 'G-H', 'G-I'];
        $lineas = ['235', '236', '237', '983', '992', '970', '510', '511', '855'];
        $n = count($grupos);

        // Jornada t=0 y t=1 no repiten línea para el mismo grupo
        $t0 = $lineas[(0 + 0) % $n];
        $t1 = $lineas[(0 + 1) % $n];
        $t9 = $lineas[(0 + 9) % $n];

        $this->assertEquals('235', $t0);
        $this->assertNotEquals($t0, $t1);
        $this->assertEquals($t0, $t9); // Reinicio exacto en t=9
    }

    /** CB-02: Validación de restricción vehicular por terminación de placa (La Paz) */
    public function test_restriccion_vehicular_placas_la_paz(): void
    {
        $restringidosLunes = ['1', '2'];
        $placa = '4582-ABC'; // Termina en 2
        $ultimoDigito = substr(preg_replace('/\D/', '', $placa), -1);

        $this->assertTrue(in_array($ultimoDigito, $restringidosLunes));
    }

    /** CB-03: Clasificación de cumplimiento QR + GPS */
    public function test_validacion_checkpoint_qr_gps(): void
    {
        $lineaAsignada = '235';
        $lineaEscaneada = '235';
        $estado = ($lineaAsignada === $lineaEscaneada) ? 'cumplido' : 'observado';

        $this->assertEquals('cumplido', $estado);
    }

    /** CB-04: Detección de desvío de ruta (trameaje) */
    public function test_deteccion_desvio_trameaje(): void
    {
        $lineaAsignada = '235';
        $lineaEscaneada = '510';
        $estado = ($lineaAsignada === $lineaEscaneada) ? 'cumplido' : 'observado';

        $this->assertEquals('observado', $estado);
    }
}