<div class="container-fluid py-4">

    <!-- Encabezado -->
    <div class="text-white p-3 shadow-sm"
         style="background-color: #1a429b;">
        <h1 class="m-0 font-weight-bold">
            Mi Perfil de Usuario
        </h1>
    </div>

    <!-- Contenedor centrado -->
    <div class="d-flex justify-content-center mt-4">

        <div class="card shadow-sm"
             style="
                max-width: 1020px;
                width: 100%;
                border: 2px solid #d4a15d;
                border-radius: 15px;
             ">

            <div class="card-body px-5 py-4">

                <!-- Título -->
                <h2 class="text-center font-weight-bold mb-5"
                    style="font-size: 3rem;">
                    Ficha Perfil de Usuario
                </h2>

                <div class="row">

                    <!-- Información -->
                    <div class="col-md-9">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <span style="font-size: 1.3rem;">
                                    Nombre:
                                </span>

                                <strong style="font-size: 1.3rem;">
                                    {{ $user->name }} {{ $user->apellido }}
                                </strong>
                            </div>

                            <div class="col-md-6 mb-3">
                                <span style="font-size: 1.3rem;">
                                    Documento (CI):
                                </span>

                                <strong style="font-size: 1.3rem;">
                                    {{ $user->ci }}
                                </strong>
                            </div>

                            <div class="col-md-6 mb-3">
                                <span style="font-size: 1.3rem;">
                                    Cargo:
                                </span>

                                <strong style="font-size: 1.3rem;">
                                    {{ ucfirst($user->getRoleNames()->first() ?? 'Administrador') }}
                                </strong>
                            </div>

                            <div class="col-md-6 mb-3">
                                <span style="font-size: 1.3rem;">
                                    Nickname:
                                </span>

                                <strong style="font-size: 1.3rem;">
                                    {{ $user->nickname }}
                                </strong>
                            </div>

                            <div class="col-md-12 mb-3">
                                <span style="font-size: 1.3rem;">
                                    Correo:
                                </span>

                                <strong style="font-size: 1.3rem;">
                                    {{ $user->email }}
                                </strong>
                            </div>

                            <div class="col-md-12 mb-3">
                                <span style="font-size: 1.3rem;">
                                    Celular:
                                </span>

                                <strong style="font-size: 1.3rem;">
                                    {{ $user->celular }}
                                </strong>
                            </div>

                        </div>

                    </div>

                    <!-- Foto -->
                    <div class="col-md-3 text-center">

                        <div class="mx-auto"
                             style="
                                width: 150px;
                                height: 150px;
                                border-radius: 50%;
                                background-color: #e9ecef;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                overflow: hidden;
                             ">

                            @if($user->profile_photo_path)

                                <img src="{{ asset('storage/'.$user->profile_photo_path) }}"
                                     alt="Foto"
                                     style="
                                        width:100%;
                                        height:100%;
                                        object-fit:cover;
                                     ">

                            @else

                                <span style="
                                        color:#888;
                                        font-size:2rem;
                                     ">
                                    Foto
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

                <!-- Mensaje -->
                <div class="text-center mt-5">

                    <p style="
                            font-size: 1.2rem;
                            color: #000;
                       ">
                        Si necesita actualizar sus datos,
                        por favor contacte a un administrador
                    </p>

                </div>

                <!-- Botón -->
                <div class="mt-4">

                    <a href="{{ route('dashboard') }}"
                       class="btn btn-block py-3 font-weight-bold"
                       style="
                            background-color:#1a429b;
                            color:white;
                            font-size:2rem;
                            border-radius:8px;
                       ">

                        VOLVER AL PANEL

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>