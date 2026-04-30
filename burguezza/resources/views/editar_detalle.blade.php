@extends('layouts.app') {{-- Si tienes layout --}}
@section('content')
<div class="container py-4">
    <h2>Editar Detalle</h2>

    <form method="POST" action="{{ route('ordenes.actualizarDetalle', $detalle->ID_Detalle) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Platillo:</label>
            <select name="ID_Platillo" class="form-select" required>
                @foreach($platillos as $platillo)
                    <option value="{{ $platillo->ID_Platillo }}" {{ $detalle->ID_Platillo == $platillo->ID_Platillo ? 'selected' : '' }}>
                        {{ $platillo->Nomb_Plati }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Cantidad:</label>
            <input type="number" name="Cantidad" class="form-control" value="{{ $detalle->Cantidad }}" min="1" required>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection