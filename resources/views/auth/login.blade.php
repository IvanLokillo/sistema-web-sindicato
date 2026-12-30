<x-guest-layout>
    @php
        // Obtenemos los datos del sindicato para cargar el logo y los colores
        $sindicato = \App\Models\Sindicato::first();
        
        // Definimos los colores dinámicos con valores por defecto
        $color_fondo = $sindicato->color_fondo ?? '#f4f6f9';
        $color_primario = $sindicato->color_primario ?? '#1a429b';
        $color_secundario = $sindicato->color_secundario ?? '#fbd214';
    @endphp

    <style>
        /* Forzamos el color de fondo en el body y min-h-screen de Tailwind */
        body, html, div.min-h-screen {
            background-color: {{ $color_fondo }} !important;
        }

        .login-wrapper {
            background-color: {{ $color_fondo }} !important;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
        }

        .login-box { 
            background: white; 
            width: 100%;
            max-width: 400px; 
            padding: 40px 30px; 
            border-radius: 10px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            border-top: 5px solid {{ $color_secundario }};
            border-bottom: 5px solid {{ $color_primario }};
        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-container img {
            max-width: 120px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin: 0 auto;
        }

        .btn-ingresar {
            background-color: {{ $color_primario }} !important;
            color: white !important; 
            width: 100%; 
            font-weight: bold;
            padding: 12px;
            border-radius: 5px;
            border: none;
            transition: all 0.3s;
            margin-top: 15px;
            cursor: pointer;
        }

        .btn-ingresar:hover {
            opacity: 0.9;
            color: {{ $color_secundario }} !important;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 0.6rem 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: {{ $color_secundario }} !important;
            outline: none;
            box-shadow: 0 0 0 0.2rem {{ $color_secundario }}25;
        }
    </style>

    <div class="login-wrapper">
        <div class="login-box">
            
            <div class="logo-container">
                @if($sindicato && $sindicato->logo)
                    <img src="{{ asset('storage/' . $sindicato->logo) }}" alt="Logo Sindicato">
                @else
                    <!-- Ícono por defecto si no hay logo registrado -->
                    <div style="font-size: 4rem; color: {{ $color_primario }}; text-align: center;">
                        <i class="fas fa-car-side"></i>
                    </div>
                @endif
            </div>

            <div style="text-align: center; margin-bottom: 25px;">
                <h3 style="color: {{ $color_primario }}; font-weight: 800; margin-bottom: 5px; font-size: 1.5rem;">
                    {{ $sindicato->nombre ?? 'Sindicato' }}
                </h3>
                <p style="color: #6c757d; font-size: 0.9rem; margin-top: 0;">Sistema de Gestión Sindical</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>
                
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn-ingresar">
                    INGRESAR AL SISTEMA
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>