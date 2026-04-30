<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Ingrediente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f7;
        }

        .section-title {
            color: #222;
            border-left: 5px solid rgb(237, 249, 4);
            padding-left: 15px;
            font-weight: bold;
        }

        .form-box {
            background-color: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.06);
        }

        .btn-actualizar {
            background-color: #0d6efd;
            color: white;
            font-weight: bold;
        }

        .btn-actualizar:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h2 class="section-title mb-4">Editar Ingrediente</h2>

    <div class="form-box">
        <form method="POST" action="{{ route('ingrediente.update', $ingrediente->ID_Ingrediente) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre Ingrediente</label>
                <input type="text" name="Nombre_Ingred" class="form-control" value="{{ $ingrediente->Nombre_Ingred }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad Disponible</label>
                <input type="number" name="Cantidad_Dispo" class="form-control" value="{{ $ingrediente->Cantidad_Dispo }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de Ingreso</label>
                <input type="date" name="Fecha_Ingreso" class="form-control" value="{{ $ingrediente->Fecha_Ingreso }}" required>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-actualizar"><i class="bi bi-pencil-square me-1"></i> Actualizar</button>
                <a href="{{ route('ingrediente.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
