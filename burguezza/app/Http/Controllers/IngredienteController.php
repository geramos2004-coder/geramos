<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingrediente;

class IngredienteController extends Controller
{
    public function index()
    {
        $ingredientes = Ingrediente::all();
        return view('pedidos.ingrediente', compact('ingredientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nombre_Ingred' => 'required|string|max:100',
            'Cantidad_Dispo' => 'required|integer|min:0',
            'Fecha_Ingreso' => 'required|date',
        ]);

        Ingrediente::create($request->all());

        return redirect('/ingrediente')->with('success', 'Ingrediente guardado exitosamente.');
    }

    public function destroy($id)
    {
        Ingrediente::where('ID_Ingrediente', $id)->delete();
        return redirect('/ingrediente')->with('success', 'Ingrediente eliminado correctamente.');
    }

    public function edit($id)
{
    $ingrediente = Ingrediente::findOrFail($id);
    return view('pedidos.ingrediente-edit', compact('ingrediente'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'Nombre_Ingred' => 'required|string|max:100',
        'Cantidad_Dispo' => 'required|integer|min:0',
        'Fecha_Ingreso' => 'required|date',
    ]);

    Ingrediente::where('ID_Ingrediente', $id)->update($request->only([
        'Nombre_Ingred',
        'Cantidad_Dispo',
        'Fecha_Ingreso',
    ]));

    return redirect()->route('ingrediente.index')->with('success', 'Ingrediente actualizado correctamente.');
}
}
