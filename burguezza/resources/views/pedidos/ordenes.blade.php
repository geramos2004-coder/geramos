<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Órdenes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center mb-4">Tomar Orden</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('ordenes.agregar') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Nombre Cliente (opcional):</label>
                <input type="text" name="nombre_cliente" class="form-control">
            </div>
            <div class="col">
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
            <div class="col">
                <label class="form-label">Cantidad:</label>
                <input type="number" name="cantidad" class="form-control" min="1" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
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

        <div class="text-end">
            <button type="submit" class="btn btn-primary">Agregar a la orden</button>
        </div>
    </form>

    <hr>
    <h4>Orden actual (temporal)</h4>
    <table class="table table-bordered">
        <thead>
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
            @endif
        </tbody>
    </table>

    <div class="mb-4">
        <strong>Total: </strong> ${{ number_format($total, 2) }}
    </div>

    <form action="{{ route('ordenes.registrar') }}" method="POST">
        @csrf
        <div class="text-end">
            <button type="submit" class="btn btn-success">Registrar Pedido</button>
        </div>
    </form>

    <hr>
    <h4 class="mt-5">Órdenes Registradas</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID Orden</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ordenes as $orden)
                <tr>
                    <td>{{ $orden->ID_Orden }}</td>
                    <td>{{ $orden->cliente->Nombre_Cliente ?? 'Anónimo' }}</td>
                    <td>{{ $orden->Fecha }}</td>
                    <td>${{ number_format($orden->Total, 2) }}</td>
                    <td>
                        <a href="{{ route('pago.show', $orden->ID_Orden) }}" class="btn btn-sm btn-primary">Ir a Pago</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
