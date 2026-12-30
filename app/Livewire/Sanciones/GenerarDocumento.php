<?php

namespace App\Livewire\Sanciones;

use Livewire\Component;
use Carbon\Carbon;

class GenerarDocumento extends Component
{
    public $sindicato = [
        'nombre' => 'ASOCIACIÓN MIXTA DE TRANSPORTES',
        'sigla'  => '"SAN JUAN"',
        'fundacion' => 'FUNDADO EL 5 DE OCTUBRE DE 1985',
        'personeria' => 'PERSONERÍA JURÍDICA RAP Nº 591/96',
        'direccion' => 'Av. Periférica, Zona 3 De Mayo Nº 528',
    ];

    public $tipoDocumento = 'Certificado de Trabajo';
    public $socioId = '';
    public $fechaEmision = '';
    
    public $socioSeleccionado = null;
    public $cuerpoDocumento = ''; // Aquí guardaremos el texto editable tipo Word

    public $listaSocios = [
        1 => ['nombre' => 'SERGIO ANDRES ARCE MAMANI', 'ci' => '9868489 L.P.', 'fecha_ingreso' => '10 de AGOSTO del 2018', 'rol' => 'Socio Propietario', 'vehiculo' => ['marca' => 'KING LONG', 'tipo' => 'MINIBUS', 'color' => 'PLATA', 'modelo' => '2023', 'placa' => '6351-UGG']],
        2 => ['nombre' => 'JUAN PEREZ QUISPE', 'ci' => '1234567 L.P.', 'fecha_ingreso' => '15 de ENERO del 2020', 'rol' => 'Socio Conductor', 'vehiculo' => ['marca' => 'TOYOTA', 'tipo' => 'HIACE', 'color' => 'BLANCO', 'modelo' => '2015', 'placa' => '1234-XYZ']]
    ];

    public function mount()
    {
        $this->fechaEmision = date('Y-m-d');
        $this->cuerpoDocumento = '<p style="text-align: center;"><span style="font-size: 18px; color: #999999;">Seleccione un socio para generar el documento base...</span></p>';
    }

    public function updatedSocioId($id)
    {
        if(isset($this->listaSocios[$id])) {
            $this->socioSeleccionado = $this->listaSocios[$id];
            $this->generarPlantilla();
        } else {
            $this->socioSeleccionado = null;
            $this->cuerpoDocumento = '';
        }
    }

    // Esta función crea el texto por defecto, pero el usuario podrá modificarlo en la vista
    public function generarPlantilla()
    {
        $fecha = Carbon::parse($this->fechaEmision)->translatedFormat('d \d\e F \d\e Y');
        
        $html = '
        <p style="text-align: justify; line-height: 1.8; font-size: 16px;">
            El suscrito <strong>PRESIDENTE</strong> de la ' . $this->sindicato['nombre'] . ' ' . $this->sindicato['sigla'] . ' a petición verbal del interesado,
        </p>
        <h4 style="text-align: center; text-decoration: underline; margin-top: 20px; margin-bottom: 20px;">CERTIFICA QUE:</h4>
        <p style="text-align: justify; line-height: 1.8; font-size: 16px;">
            Revisados los libros y file que cursan en los archivos de la institución, se ha evidenciado que el Sr. <strong>' . $this->socioSeleccionado['nombre'] . '</strong> con C.I. <strong>' . $this->socioSeleccionado['ci'] . '</strong> se encuentra debidamente registrado desde el <strong>' . $this->socioSeleccionado['fecha_ingreso'] . '</strong> como <strong>' . $this->socioSeleccionado['rol'] . '</strong> de nuestra Asociación con un vehículo de las siguientes características:
        </p>
        <table style="width: 80%; margin: 20px auto; border-collapse: collapse; font-size: 16px;" border="1">
            <tbody>
                <tr><td style="padding: 5px 10px; font-weight: bold; background-color: #f4f4f4;">MARCA:</td><td style="padding: 5px 10px;">' . $this->socioSeleccionado['vehiculo']['marca'] . '</td></tr>
                <tr><td style="padding: 5px 10px; font-weight: bold; background-color: #f4f4f4;">TIPO:</td><td style="padding: 5px 10px;">' . $this->socioSeleccionado['vehiculo']['tipo'] . '</td></tr>
                <tr><td style="padding: 5px 10px; font-weight: bold; background-color: #f4f4f4;">COLOR:</td><td style="padding: 5px 10px;">' . $this->socioSeleccionado['vehiculo']['color'] . '</td></tr>
                <tr><td style="padding: 5px 10px; font-weight: bold; background-color: #f4f4f4;">PLACA:</td><td style="padding: 5px 10px;">' . $this->socioSeleccionado['vehiculo']['placa'] . '</td></tr>
            </tbody>
        </table>
        <p style="text-align: justify; line-height: 1.8; font-size: 16px; margin-top: 20px;">
            Es cuanto se certifica en honor a la verdad para fines consiguientes que puedan convenir al interesado.
        </p>
        <p style="text-align: right; font-size: 16px; margin-top: 40px;">
            La Paz, ' . $fecha . '
        </p>
        ';

        $this->cuerpoDocumento = $html;

        // Disparamos un evento para que el editor Summernote se actualice en el navegador
        $this->dispatch('actualizarEditor', html: $html);
    }

    public function render()
    {
        return view('livewire.sanciones.generar-documento')->layout('layouts.admin');
    }
}