<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orden;
use App\Models\EstadOrden;


class PedidosController extends Controller
{
    public function index()
    {
       
        $ordenes = Orden::with(['cliente', 'detalles.platillo', 'estado'])
                        ->where('ID_Estado', 2)
                        ->get();

        $estados = EstadOrden::all(); 

        return view('mesero', compact('ordenes', 'estados'));
    }

    public function actualizarEstado(Request $request, $id)
    {
        $orden = Orden::findOrFail($id);
        $orden->ID_Estado = $request->input('ID_Estado');
        $orden->save();

        return redirect()->route('mesero')->with('success', 'Estado actualizado correctamente.');

    }
}
