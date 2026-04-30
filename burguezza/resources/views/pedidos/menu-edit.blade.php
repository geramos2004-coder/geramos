<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Platillo</title>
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
            background-color: #198754;
            color: white;
            font-weight: bold;
        }

        .btn-actualizar:hover {
            background-color: #157347;
        }

        .btn-regresar {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h2 class="section-title mb-4">Editar Platillo</h2>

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
        <form method="POST" action="{{ route('menu.update', $platillo->ID_Platillo) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre Platillo:</label>
                <input type="text" name="Nomb_Plati" class="form-control" value="{{ $platillo->Nomb_Plati }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción Platillo:</label>
                <input type="text" name="Descrip_Plati" class="form-control" value="{{ $platillo->Descrip_Plati }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio:</label>
                <input type="number" step="0.01" name="Precio_Plati" class="form-control" value="{{ $platillo->Precio_Plati }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Categoría:</label>
                <select name="id_categoria" class="form-select" required>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id_categoria }}" 
                            {{ $platillo->id_categoria == $categoria->id_categoria ? 'selected' : '' }}>
                            {{ $categoria->nombre_Catego }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary btn-regresar">
                    ← Regresar
                </a>
                <button type="submit" class="btn btn-actualizar px-4">
                    <i class="bi bi-check-circle-fill me-1"></i> Actualizar
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
