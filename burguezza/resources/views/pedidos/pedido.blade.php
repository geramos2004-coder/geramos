<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pedidos Pagados') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-striped">
                    <thead class="table-light">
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
                                    <form action="{{ route('pedidos.actualizarEstado', $orden->ID_Orden) }}" method="POST">
                                        @csrf
                                        <select name="ID_Estado" class="form-select" required>
                                            @foreach($estados as $estado)
                                                <option value="{{ $estado->ID_Estado }}" 
                                                    {{ $orden->ID_Estado == $estado->ID_Estado ? 'selected' : '' }}>
                                                    {{ $estado->Nombre_Estado }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm mt-2">Actualizar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
