<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Plato;
use App\Models\Ingrediente; // <--- ESTA ES LA LÍNEA QUE FALTABA
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Unimos con platos e ingredientes para obtener los nombres reales
        $menus = Menu::join('platos', 'menus.id_plato', '=', 'platos.id_plato')
            ->join('ingredientes', 'menus.id_ingrediente', '=', 'ingredientes.id_ingrediente')
            ->select(
                'menus.*', 
                'platos.nombre as nombre_plato', 
                'ingredientes.nombre as nombre_ingrediente'
            )
            ->get();

        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $platos = Plato::all();
        $ingredientes = Ingrediente::all(); 
        return view('menus.create', compact('platos', 'ingredientes'));
    }

    public function store(Request $request)
    {
        $datos = $request->all();
        
        // Parche por si no tienes AUTO_INCREMENT en id_menu
        $ultimoId = Menu::max('id_menu');
        $datos['id_menu'] = ($ultimoId) ? $ultimoId + 1 : 1;

        Menu::create($datos);
        return redirect()->route('menus.index');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $platos = Plato::all();
        $ingredientes = Ingrediente::all();
        return view('menus.edit', compact('menu', 'platos', 'ingredientes'));
    }

    public function update(Request $request, $id)
    {
       $menu = Menu::findOrFail($id);
       $menu->update($request->all());
       return redirect()->route('menus.index');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('menus.index');
    }
}