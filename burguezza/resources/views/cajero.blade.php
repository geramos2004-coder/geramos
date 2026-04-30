<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tomar Orden</title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f8fa;
        }

        .navbar-brand {
            font-weight: bold;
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

        .btn-primary {
            font-weight: bold;
        }

        .btn-success {
            font-weight: bold;
        }

        .table thead {
            background-color: rgb(237, 249, 4);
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
    <h2 class="section-title mb-4">Tomar Orden</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-4 mb-5">
        <form action="{{ route('ordenes.agregar') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nombre Cliente (opcional):</label>
                    <input type="text" name="Nombre_Clie" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Platillo:</label>
                    <select name="platillo_id" class="form-select" required>
                        <option value="">Seleccione un platillo</option>
                        @foreach($platillos as $platillo)
                            <option value="{{ $platillo->ID_Platillo }}">
                                {{ $platillo->Nomb_Plati }} (${{ $platillo->Precio_Plati }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Cantidad:</label>
                    <input type="number" name="cantidad" class="form-control" min="1" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ingrediente extra (opcional):</label>
                    <select name="ingrediente_id" class="form-select">
                        <option value="">Ninguno</option>
                        @foreach($ingredientes as $ingrediente)
                            <option value="{{ $ingrediente->ID_Ingrediente }}">
                                {{ $ingrediente->Nombre_Ingred }} ({{ $ingrediente->Cantidad_Dispo }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Agregar a la orden</button>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <h4 class="mb-3">Orden Actual</h4>

        <div class="table-responsive">
            <table class="table align-middle table-bordered">
                <thead class="text-center">
                    <tr>
                        <th>Platillo</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @if(session('orden_temporal'))
                        @foreach(session('orden_temporal') as $detalle)
                            <tr>
                                <td>{{ $detalle['platillo'] }}</td>
                                <td>${{ $detalle['precio'] }}</td>
                                <td>{{ $detalle['cantidad'] }}</td>
                                <td>${{ $detalle['subtotal'] }}</td>
                            </tr>
                            @php $total += $detalle['subtotal']; @endphp
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">No hay platillos agregados.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <p class="mb-0"><strong>Total:</strong> ${{ number_format($total, 2) }}</p>

            <form action="{{ route('ordenes.registrar') }}" method="POST">
                @csrf
                <button class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Registrar Pedido</button>
            </form>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
