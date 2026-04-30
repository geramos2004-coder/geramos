<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Orden;
use App\Models\Platillo;
use App\Models\DetalleOrden;
use App\Models\Ingrediente;
use App\Models\Cliente;
use App\Models\EstadoOrden;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class OrdenesController extends Controller
{
    public function index()
    {
        $platillos = Platillo::all();
    $ingredientes = Ingrediente::all();
    return view('cajero', compact('platillos', 'ingredientes'));
    }

    public function agregar(Request $request)
    {
        $platillo = Platillo::findOrFail($request->platillo_id);
        $subtotal = $platillo->Precio_Plati * $request->cantidad;

        $detalle = [
            'platillo_id' => $platillo->ID_Platillo,
            'platillo' => $platillo->Nomb_Plati,
            'precio' => $platillo->Precio_Plati,
            'cantidad' => $request->cantidad,
            'subtotal' => $subtotal,
            'ingrediente_id' => $request->ingrediente_id,
        ];

        $orden = session('orden_temporal', []);
        $orden[] = $detalle;
        session(['orden_temporal' => $orden]);

        return redirect()->route('ordenes.index');
    }

    public function registrar(Request $request)
    {
        $ordenTmp = session('orden_temporal');
    if (!$ordenTmp || empty($ordenTmp)) {
        return redirect()->back()->with('error', 'No hay detalles para guardar.');
    }

    // Obtener o crear cliente
    $nombreCliente = $request->input('Nombre_Clie'); // CAMBIO AQUÍ
    if ($nombreCliente) {
        $cliente = Cliente::firstOrCreate(['Nombre_Clie' => $nombreCliente]);
        $clienteId = $cliente->ID_Cliente;
    } else {
        // Cliente por defecto si no se escribe ninguno
        $clienteAnonimo = Cliente::firstOrCreate(['Nombre_Clie' => 'Anónimo']);
        $clienteId = $clienteAnonimo->ID_Cliente;
    }

    // Crear la orden
    $orden = Orden::create([
        'ID_Cliente' => $clienteId,
        'Fecha' => Carbon::now(),
        'Total' => collect($ordenTmp)->sum('subtotal'),
        'ID_Estado' => 1,
    ]);

    // Detalles
    foreach ($ordenTmp as $detalle) {
        DetalleOrden::create([
            'Cantidad' => $detalle['cantidad'],
            'Precio' => $detalle['precio'],
            'ID_Orden' => $orden->ID_Orden,
            'ID_Platillo' => $detalle['platillo_id'],
        ]);

        if ($detalle['ingrediente_id']) {
            $ingrediente = Ingrediente::find($detalle['ingrediente_id']);
            if ($ingrediente && $ingrediente->Cantidad_Dispo > 0) {
                $ingrediente->Cantidad_Dispo -= 1;
                $ingrediente->save();
            }
        }
    }

    Session::forget('orden_temporal');

    return redirect()->route('pago.show', ['id' => $orden->ID_Orden])
                ->with('success', 'Orden registrada correctamente');
} 

public function editarDetalle($id)
{
    $detalle = DetalleOrden::with('platillo')->findOrFail($id);
    $platillos = Platillo::all();
    return view('editar_detalle', compact('detalle', 'platillos'));
}

public function actualizarDetalle(Request $request, $id)
{
    $request->validate([
        'ID_Platillo' => 'required|exists:platillos,ID_Platillo',
        'Cantidad' => 'required|integer|min:1',
    ]);

    $detalle = DetalleOrden::findOrFail($id);
    $platillo = Platillo::find($request->ID_Platillo);

    $detalle->ID_Platillo = $request->ID_Platillo;
    $detalle->Cantidad = $request->Cantidad;
    $detalle->Precio = $platillo->Precio_Plati;
    $detalle->save();

    return redirect()->back()->with('success', 'Detalle actualizado correctamente.');
}

public function eliminarDetalle($id)
{
    DetalleOrden::destroy($id);
    return redirect()->back()->with('success', 'Detalle eliminado correctamente.');



}
}