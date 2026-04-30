<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pago de Orden</title>

   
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

        .table thead {
            background-color: rgb(237, 249, 4);
        }

        .btn-pagar {
            background-color: #198754;
            color: white;
            font-weight: bold;
        }

        .btn-pagar:hover {
            background-color: #146c43;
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
    <h2 class="section-title mb-4">Pago de Orden</h2>

    <div class="card p-4">
      
        <div class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <p><strong>ID Orden:</strong> {{ $orden->ID_Orden }}</p>
                    <p><strong>Cliente:</strong> {{ $orden->cliente->Nombre_Clie ?? 'Sin nombre' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Fecha:</strong> {{ $orden->Fecha }}</p>
                    <p><strong>Total:</strong> ${{ number_format($orden->Total, 2) }}</p>
                </div>
            </div>
        </div>

       
        <<h5 class="mb-3">Platillos incluidos:</h5>
<div class="table-responsive mb-4">
    <table class="table align-middle table-bordered">
        <thead class="text-center">
            <tr>
                <th>Platillo</th>
                <th>Cantidad</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orden->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->platillo->Nomb_Plati }}</td>
                    <td>{{ $detalle->Cantidad }}</td>
                    <td>${{ number_format($detalle->Precio, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

            </table>
        </div>

        
        <form method="POST" action="{{ url('/pago/' . $orden->ID_Orden) }}" class="d-flex justify-content-between align-items-center">
            @csrf
            <button class="btn btn-pagar px-4 py-2">
                <i class="bi bi-cash-coin me-1"></i> Dar como Pagado
            </button>
            <a href="{{ route('ordenes.index') }}" class="text-decoration-none text-secondary">← Regresar a órdenes</a>
        </form>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
