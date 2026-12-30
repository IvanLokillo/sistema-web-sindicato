<div>
    <div class="mb-3">
        <a href="{{ route('socios.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver a la lista</a>
        <button onclick="window.print()" class="btn btn-info btn-sm float-right"><i class="fas fa-print"></i> Imprimir Tarjeta</button>
    </div>

    <div class="card shadow" style="max-width: 900px; margin: 0 auto; border: 1px solid #ccc; font-family: 'Courier New', Courier, monospace;">
        <div class="card-body p-5">
            
            <div class="row border-bottom pb-3 mb-4">
                <div class="col-6">
                    <!-- LOGO DEL SISTEMA -->
                    @if(isset($sindicato) && $sindicato->logo)
                        <img src="{{ asset('storage/' . $sindicato->logo) }}" style="max-width: 250px; max-height: 70px; object-fit: contain;" alt="Logo Sindicato">
                    @else
                        <img src="{{ asset('img/logo.png') }}" style="max-width: 250px; max-height: 70px; object-fit: contain;" alt="Logo Por Defecto">
                    @endif
                    <small class="d-block mt-2 font-weight-bold">GESTIÓN {{ date('Y') }}</small>
                </div>
                <div class="col-6 text-right text-muted small">
                    Fecha de Impresión: {{ date('d-m-Y') }}<br>
                    Usuario: {{ auth()->user()->name ?? 'ADMIN' }}
                </div>
            </div>

            <h3 class="text-center font-weight-bold mb-4" style="letter-spacing: 2px;">TARJETA DE SOCIO</h3>

            <div class="row position-relative">
                <div class="position-absolute text-center" style="top: 0; right: 0; width: 140px;">
                    <div style="width: 120px; height: 140px; border: 2px solid #000; margin: 0 auto; background-color: #f8f9fa;">
                        @if($socio->foto_path)
                            <img src="{{ asset('storage/'.$socio->foto_path) }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-user text-muted" style="font-size: 50px; margin-top: 45px;"></i>
                        @endif
                    </div>
                    <div class="border border-dark mt-2 p-1 font-weight-bold">
                        SERIE<br>{{ $socio->serie ?? '-' }}
                    </div>
                    <!-- Muestra 'Asalariado' si en la BD figura 'Conductor' -->
                    <div class="mt-4 font-weight-bold">
                        Tipo de Socio: {{ $socio->tipo_socio === 'Conductor' ? 'Asalariado' : $socio->tipo_socio }}
                    </div>
                </div>

                <div class="col-9" style="font-size: 15px; line-height: 1.8;">
                    <div class="row"><div class="col-4">Nombre y Apellidos:</div><div class="col-8 font-weight-bold">{{ $socio->nombre_completo }}</div></div>
                    <div class="row"><div class="col-4">C.I. :</div><div class="col-8">{{ $socio->ci }}</div></div>
                    <div class="row"><div class="col-4">Categoría Licencia:</div><div class="col-8">{{ $socio->categoria_licencia ?? '-' }}</div></div>
                    <div class="row"><div class="col-4">Código de la Acción:</div><div class="col-8">{{ $socio->codigo }}</div></div>
                    
                    <!-- NOMBRE DEL GRUPO --> 
                    <div class="row"><div class="col-4">Grupo:</div><div class="col-8 font-weight-bold">{{ $socio->grupoAsignado->nombre ?? '-' }}</div></div>
                    
                    <div class="row"><div class="col-4">Fecha ingreso:</div><div class="col-8">{{ $socio->fecha_ingreso ? \Carbon\Carbon::parse($socio->fecha_ingreso)->format('d-m-Y') : '-' }}</div></div>
                    <div class="row"><div class="col-4">Domicilio:</div><div class="col-8">{{ $socio->direccion ?? '-' }}</div></div>
                    <div class="row"><div class="col-4">Teléfono :</div><div class="col-4">{{ $socio->telefono ?? '-' }}</div><div class="col-2 text-right">Celular:</div><div class="col-2">{{ $socio->celular ?? '-' }}</div></div>
                </div>
            </div>

            <div class="mt-4">
                <h4 class="text-center font-weight-bold border-bottom border-dark pb-2 mb-3">DATOS DEL VEHICULO</h4>
                
                <div class="row mb-3 text-center">
                    <div class="col-4 text-left"><strong>Placa:</strong> {{ $socio->placa ?? '-' }}</div>
                    <div class="col-4"><strong>Vehiculo:</strong> {{ $socio->vehiculo ?? '-' }}</div>
                    <div class="col-4"><strong>Chasis:</strong> {{ $socio->chasis ?? '-' }}</div>
                </div>
                
                <div class="row mb-3 text-center">
                    <div class="col-4 text-left"><strong>Color:</strong> {{ $socio->color ?? '-' }}</div>
                    <div class="col-4"><strong>Combustible:</strong> {{ $socio->tipo_combustible ?? '-' }}</div>
                    <div class="col-4"></div>
                </div>

                <div class="row mb-4 align-items-center">
                    <div class="col-4 text-left">El vehiculo está a su nombre:</div>
                    <div class="col-2 text-center border border-dark p-1">{{ $socio->vehiculo_a_su_nombre ? 'SI' : 'NO' }}</div>
                    
                    <div class="col-2 text-center">RUA<br><span class="border border-dark px-4 py-1">{{ $socio->rua ? 'SI' : 'NO' }}</span></div>
                    <div class="col-2 text-center">Doc/Privado<br><span class="border border-dark px-4 py-1">{{ $socio->doc_privado ? 'X' : '-' }}</span></div>
                    <div class="col-2 text-center">Poder<br><span class="border border-dark px-4 py-1">{{ $socio->poder ? 'X' : '-' }}</span></div>
                </div>

                <div class="row mb-3">
                    <div class="col-12"><strong>Con que documento lo posee:</strong> {{ $socio->rua ?? 'Ninguno' }}</div>
                </div>

                <!-- DATOS SEPARADOS DE GARANTE -->
                <div class="row mb-3">
                    <div class="col-7"><strong>Garante:</strong> {{ $socio->garante ?? '-' }}</div>
                    <div class="col-5"><strong>C.I. / Cód. Garante:</strong> {{ $socio->cod_garante ?? '-' }}</div>
                </div>

                <div class="row mb-4">
                    <div class="col-12"><strong>Observaciones:</strong> {{ $socio->observaciones ?? '-' }}</div>
                </div>

                <div class="row border-top border-dark pt-3 font-weight-bold text-center">
                    <div class="col-6 text-left">Antigüedad al {{ date('d-m-Y') }}</div>
                    <div class="col-6 text-right" style="letter-spacing: 1px;">
                        {{ $antiguedad }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        @media print {
            body * { visibility: hidden; }
            .card.shadow, .card.shadow * { visibility: visible; }
            .card.shadow { position: absolute; left: 0; top: 0; width: 100%; border: none !important; box-shadow: none !important; }
            .btn, .main-header, .main-sidebar { display: none !important; }
        }
    </style>
</div>