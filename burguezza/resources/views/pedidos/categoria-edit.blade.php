<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría</title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f4f5f7; }
        .section-title { font-weight: bold; border-left: 5px solid rgb(237, 249, 4); padding-left: 15px; color: #333; }
        .form-box {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.06);
        }
        .btn-guardar { background-color: #0d6efd; color: white; font-weight: bold; }
        .btn-guardar:hover { background-color: #084298; }
    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Burguezza</a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="fw-semibold">{{ Auth::user()->name }}</span>
        <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle btn-sm" data-bs-toggle="dropdown">
                Cuenta
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Perfil</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2 class="section-title mb-4">Editar Categoría</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-box">
        <form method="POST" action="{{ route('categoria.update', $categoria->id_categoria) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Categoría:</label>
                <input type="text" class="form-control" value="{{ $categoria->id_categoria }}" disabled>
            </div>

            <div class="mb-3">
                <label for="nombre_Catego" class="form-label">Nombre de la Categoría:</label>
                <input type="text" name="nombre_Catego" id="nombre_Catego" class="form-control" required value="{{ $categoria->nombre_Catego }}">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-guardar"><i class="bi bi-save me-1"></i> Guardar cambios</button>
                <a href="{{ route('categoria.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
