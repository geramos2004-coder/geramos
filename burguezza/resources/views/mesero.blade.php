<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos Pagados</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f8fa;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .table thead {
            background-color: rgb(237, 249, 4);
            color: #000;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
            border-left: 5px solid rgb(237, 249, 4);
            padding-left: 12px;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        .form-select {
            min-width: 160px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Burguezza</a>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="fw-semibold">{{ Auth::user()->name }}</span>
        <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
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


<div class="container py-5">
    <div class="mb-4">
        <h2 class="section-title">Pedidos Pagados</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead class="text-center">
                    <tr>
                        <th>ID Orden</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Actualizar Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ordenes as $orden)
                        <tr>
                            <td>{{ $orden->ID_Orden }}</td>
                            <td>{{ $orden->cliente->Nombre_Clie ?? 'Sin nombre' }}</td>
                            <td>${{ number_format($orden->Total, 2) }}</td>
                            <td>{{ $orden->Fecha }}</td>
                            <td>{{ $orden->estado->Nombre_Estado ?? 'Pagado' }}</td>
                            <td>
                                <form action="{{ route('pedidos.actualizarEstado', $orden->ID_Orden) }}" method="POST" class="d-flex flex-column flex-md-row align-items-start gap-2">
                                    @csrf
                                    <select name="ID_Estado" class="form-select form-select-sm">
                                        @foreach($estados as $estado)
                                            @if($estado->Nombre_Estado === 'En preparación' || $estado->Nombre_Estado === 'Entregado')
                                                <option value="{{ $estado->ID_Estado }}">{{ $estado->Nombre_Estado }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
