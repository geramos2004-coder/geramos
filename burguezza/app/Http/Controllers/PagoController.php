<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orden;
use App\Models\DetalleOrden;

class PagoController extends Controller
{
    public function show($id)
    {
        $orden = Orden::with(['cliente', 'detalles.platillo'])->findOrFail($id);

    return view('pago', compact('orden'));
    }

    public function pagar(Request $request, $id)
    {
        $orden = Orden::findOrFail($id);
    $orden->ID_Estado = 2; // Cambia al estado "Pagado"
    $orden->save();

    return redirect()->route('ordenes.index')->with('success', 'Orden pagada exitosamente.');
    }
}
