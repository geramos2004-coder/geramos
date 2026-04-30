<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Órdenes</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Reporte de Órdenes (En preparación o Entregadas)</h2>

    <table>
        <thead>
            <tr>
                <th>ID Orden</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total ($)</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ordenes as $orden)
                <tr>
                    <td>{{ $orden->ID_Orden }}</td>
                    <td>{{ $orden->cliente->Nombre_Clie ?? 'Anónimo' }}</td>
                    <td>{{ $orden->Fecha }}</td>
                    <td>{{ number_format($orden->Total, 2) }}</td>
                    <td>{{ $orden->estado->Nombre_Estado }}</td>
                </tr>
                <tr>
                    <td colspan="5">
                        <strong>Platillos:</strong>
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach($orden->detalles as $detalle)
                                <li>{{ $detalle->platillo->Nomb_Plati }} - Cant: {{ $detalle->Cantidad }} - ${{ number_format($detalle->Precio, 2) }}</li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
