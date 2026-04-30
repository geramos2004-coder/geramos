<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::all();
        return view('pedidos.categoria', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_Catego' => 'required|string|max:100',
        ]);

        Categoria::create([
            'nombre_Catego' => $request->nombre_Catego
        ]);

        return redirect('/categoria')->with('success', 'Categoría agregada exitosamente.');
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('pedidos.categoria-edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_Catego' => 'required|string|max:100',
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->update([
            'nombre_Catego' => $request->nombre_Catego
        ]);

        return redirect('/categoria')->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy($id)
    {
        Categoria::destroy($id);
        return redirect('/categoria')->with('success', 'Categoría eliminada correctamente.');
    }
}
