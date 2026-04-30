<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Platillo;
use App\Models\Categoria;

class MenuController extends Controller
{
    public function index()
    {
        $platillos = Platillo::with('categoria')->get();
        $categorias = Categoria::all();
        return view('pedidos.menu', compact('platillos', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nomb_Plati' => 'required|string|max:100',
            'Descrip_Plati' => 'required|string|max:200',
            'Precio_Plati' => 'required|numeric|min:0',
            'id_categoria' => 'required|exists:categorias,id_categoria',
        ]);

        Platillo::create([
        'Nomb_Plati' => $request->Nomb_Plati,
        'Descrip_Plati' => $request->Descrip_Plati,
        'Precio_Plati' => $request->Precio_Plati,
        'id_categoria' => $request->id_categoria, 
    ]);

        return redirect('/menu')->with('success', 'Platillo agregado exitosamente.');
    }

    public function destroy($id)
    {
        Platillo::where('ID_Platillo', $id)->delete();
        return redirect('/menu')->with('success', 'Platillo eliminado correctamente.');
    }

    public function edit($id)
{
    $platillo = Platillo::findOrFail($id);
    $categorias = Categoria::all();
    return view('pedidos.menu-edit', compact('platillo', 'categorias'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'Nomb_Plati' => 'required|string|max:100',
        'Descrip_Plati' => 'required|string|max:200',
        'Precio_Plati' => 'required|numeric|min:0',
        'id_categoria' => 'required|exists:categorias,id_categoria',
    ]);

    $platillo = Platillo::findOrFail($id);
    $platillo->update($request->all());

    return redirect('/menu')->with('success', 'Platillo actualizado correctamente.');
}

}
