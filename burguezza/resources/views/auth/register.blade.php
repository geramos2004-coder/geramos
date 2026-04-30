<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: rgb(237, 249, 4);
        }

        .register-container {
            max-width: 1000px;
            border-radius: 20px;
            overflow: hidden;
        }

        .left-section {
            background-color: #1a1a1a;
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

        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center">
        <div class="row register-container shadow-lg">
            <!-- Lado izquierdo -->
            <div class="col-md-6 p-5 left-section d-flex flex-column justify-content-center">
                <h1 class="fw-bold">Únete a nosotros</h1>
                <p class="fs-5 mt-3">Regístra y empieza a gestionar el sistema de pedidos.</p>
                <p class="text-secondary">Crea cuentas de  Mesero, Cajero o Administrador.</p>
            </div>

            <!-- Formulario de registro -->
            <div class="col-md-6 p-5 form-section">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 class="text-center mb-4 fw-bold">Crear cuenta</h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="name" name="name" required autofocus value="{{ old('name') }}">
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Rol -->
                    <div class="mb-3">
                        <label for="rol" class="form-label">Rol</label>
                        <select id="rol" name="rol" class="form-select">
                            <option value="mesero">Mesero</option>
                            <option value="administrador">Administrador</option>
                            <option value="cajero">Cajero</option>
                        </select>
                        @error('rol')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" required value="{{ old('email') }}">
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Contraseña -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirmar contraseña -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        @error('password_confirmation')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Botón -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('login') }}" class="small text-decoration-none">¿Ya tienes cuenta?</a>
                        <button type="submit" class="btn btn-primary px-4">Registrarse</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
