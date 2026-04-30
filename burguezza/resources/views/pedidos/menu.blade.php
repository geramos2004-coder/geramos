<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Menú</title>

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
            background-color: #198754;
            color: white;
            font-weight: bold;
        }

        .btn-eliminar {
            background-color: #dc3545;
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
                        <button class="dropdown-item text-danger" type="submit">Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenido -->
<div class="container my-5">

    <h2 class="section-title mb-4">Gestión de Menú (Platillos)</h2>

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

    <!-- Formulario -->
    <div class="form-box mb-5">
        <form method="POST" action="{{ route('menu.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre Platillo:</label>
                    <input type="text" name="Nomb_Plati" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Categoría:</label>
                    <select name="id_categoria" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre_Catego }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Descripción Platillo:</label>
                    <input type="text" name="Descrip_Plati" class="form-control" required>
                </div>
                <div class="col-12 mb-4">
                    <label class="form-label">Precio Platillo:</label>
                    <input type="number" step="0.01" name="Precio_Plati" class="form-control" required>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-agregar">
                        <i class="bi bi-plus-circle me-1"></i> Agregar
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="table-box">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="text-center">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Categoría</th>
        <th>Editar</th>
        <th>Eliminar</th>
    </tr>
</thead>
<tbody>
    @forelse($platillos as $platillo)
        <tr>
            <td>{{ $platillo->ID_Platillo }}</td>
            <td>{{ $platillo->Nomb_Plati }}</td>
            <td>{{ $platillo->Descrip_Plati }}</td>
            <td>${{ number_format($platillo->Precio_Plati, 2) }}</td>
            <td>{{ $platillo->categoria->nombre_Catego ?? 'Sin categoría' }}</td>
            <td class="text-center">
                <a href="{{ route('menu.edit', $platillo->ID_Platillo) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil-square"></i> Editar
                </a>
            </td>
            <td class="text-center">
                <form action="{{ route('menu.destroy', $platillo->ID_Platillo) }}" method="POST" onsubmit="return confirm('¿Eliminar platillo?')">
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
            <td colspan="7" class="text-center">No hay platillos registrados.</td>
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
