<?php

namespace App\Http\Controllers;

use App\Models\Alergia;
use App\Models\Ninio;
use App\Models\Ingrediente;
use Illuminate\Http\Request;

class AlergiaController extends Controller
{
    public function index()
    {
        // Esta consulta une las tablas usando los nombres de columnas de tus capturas
        $alergias = Alergia::join('ingredientes', 'alergias.id_ingrediente', '=', 'ingredientes.id_ingrediente')
            ->join('ninios', 'alergias.id_ninio', '=', 'ninios.id_ninio')
            ->join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select(
                'alergias.*', 
                'ingredientes.nombre as nombre_ingrediente', 
                'personas.nom as nombre_ninio'
            )
            ->get();

        return view('alergias.index', compact('alergias'));
    }

    public function create()
    {
        $ingredientes = Ingrediente::all();
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();

        return view('alergias.create', compact('ingredientes', 'ninios'));
    }

    public function store(Request $request)
    {
        $datos = $request->all();
        
        // Manejo manual del ID si no es autoincremental
        $ultimoId = Alergia::max('id_alergia');
        $datos['id_alergia'] = ($ultimoId) ? $ultimoId + 1 : 1;

        Alergia::create($datos);
        return redirect()->route('alergias.index');
    }

    public function edit($id)
    {
        $alergia = Alergia::findOrFail($id);
        $ingredientes = Ingrediente::all();
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();

        return view('alergias.edit', compact('alergia', 'ingredientes', 'ninios'));
    }

    public function update(Request $request, $id)
    {
       $alergia = Alergia::findOrFail($id);
       $alergia->update($request->all());
       return redirect()->route('alergias.index');
    }

    public function destroy($id)
    {
        $alergia = Alergia::findOrFail($id);
        $alergia->delete();
        return redirect()->route('alergias.index');
    }
}