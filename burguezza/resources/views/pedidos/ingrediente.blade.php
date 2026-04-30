<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Ingredientes</title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f7;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .nav-link.active {
            font-weight: bold;
            color: #0d6efd !important;
        }

        .section-title {
            color: #222;
            border-left: 5px solid rgb(237, 249, 4);
            padding-left: 15px;
            font-weight: bold;
        }

        .form-box, .table-box {
            background-color: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.06);
        }

        .form-label {
            font-weight: 500;
        }

        .table thead {
            background-color: rgb(237, 249, 4);
            color: #000;
        }

        .table tbody tr:hover {
            background-color: #f9f9f9;
        }

        .btn-agregar {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }

        .btn-eliminar {
            background-color: #FF6666;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Burguezza</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a href="{{ route('categoria.index') }}" class="nav-link {{ request()->routeIs('categoria.index') ? 'active' : '' }}">Categoría</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('ingrediente.index') }}" class="nav-link {{ request()->routeIs('ingrediente.index') ? 'active' : '' }}">Ingrediente</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('menu.index') }}" class="nav-link {{ request()->routeIs('menu.index') ? 'active' : '' }}">Menú</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Usuario</a>
            </li>
        </ul>

        <!-- Usuario -->
        <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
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
    <h2 class="section-title mb-4">Gestión de Ingredientes</h2>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   
    <div class="form-box mb-5">
        <form method="POST" action="{{ route('ingrediente.store') }}">
            @csrf

            <div class="mb-3">
                <label for="Nombre_Ingred" class="form-label">Nombre ingrediente</label>
                <input type="text" name="Nombre_Ingred" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="Cantidad_Dispo" class="form-label">Cantidad Disponible</label>
                <input type="number" name="Cantidad_Dispo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="Fecha_Ingreso" class="form-label">Fecha Ingreso</label>
                <input type="date" name="Fecha_Ingreso" class="form-control" required>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-agregar"><i class="bi bi-save me-1"></i>Guardar</button>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="table-box">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="text-center">
    <tr>
        <th>ID Ingrediente</th>
        <th>Nombre</th>
        <th>Cantidad</th>
        <th>Fecha Ingreso</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>
</thead>
<tbody>
    @forelse ($ingredientes as $ingrediente)
        <tr>
            <td>{{ $ingrediente->ID_Ingrediente }}</td>
            <td>{{ $ingrediente->Nombre_Ingred }}</td>
            <td>{{ $ingrediente->Cantidad_Dispo }}</td>
            <td>{{ $ingrediente->Fecha_Ingreso }}</td>
            <td class="text-center">
                <a href="{{ route('ingrediente.edit', $ingrediente->ID_Ingrediente) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil-square"></i> Editar
                </a>
            </td>
            <td class="text-center">
                <form action="{{ route('ingrediente.destroy', $ingrediente->ID_Ingrediente) }}" method="POST" onsubmit="return confirm('¿Eliminar ingrediente?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-eliminar btn-sm">
                        <i class="bi bi-trash-fill"></i> Eliminar
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">No hay ingredientes registrados.</td>
        </tr>
    @endforelse
</tbody>

            </table>
        </div>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
