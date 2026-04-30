<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>

    <!-- Bootstrap 5.3 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: rgb(237, 249, 4);
        }

        .login-container {
            max-width: 1000px;
            border-radius: 20px;
            overflow: hidden;
        }

        .left-section {
            background-color:rgb(17, 11, 7)
;
            color: white;
        }

        .form-section {
            background-color: white;
        }

        .btn-primary {
            background-color: #1a1a1a;
            border: none;
        }

        .btn-primary:hover {
            background-color: #333;
        }

        .btn-outline-dark:hover {
            background-color: #000;
            color: #fff;
        }

        .rounded-circle {
            width: 40px;
            height: 40px;
            padding: 6px;
        }
    </style>
</head>
<body>

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row login-container shadow-lg">
            <!-- Lado izquierdo -->
            <div class="col-md-6 p-5 left-section d-flex flex-column justify-content-center">
                <h1 class="fw-bold">BURGUEZZA</h1>
                <p class="fs-5 mt-3">SISTEMA DE COMIDA RAPIDA.</p>
                <p class="text-secondary">Burguezza somos mas que una empresa.</p>
            </div>

            <!-- Formulario -->
            <div class="col-md-6 p-5 form-section">
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <h3 class="text-center mb-4 fw-bold">Iniciar Sesión</h3>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required autofocus value="{{ old('email') }}">
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Recordarme -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>

                    <!-- Botón -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-decoration-none">¿Olvidaste tu contraseña?</a>
                        @endif
                        <button type="submit" class="btn btn-primary px-4">Entrar</button>
                    </div>

                    <!-- Social -->
                    <hr>
                
                </form>
            </div>
        </div>
    </div>

</body>
</html>
