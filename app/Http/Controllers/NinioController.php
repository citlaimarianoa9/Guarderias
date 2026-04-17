<?php

namespace App\Http\Controllers;

use App\Models\Ninio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NinioController extends Controller
{
    public function index()
    {
        // Unimos ninios con personas para el nombre y con centros para el nombre del lugar
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->join('centros', 'ninios.id_centro', '=', 'centros.id_centro')
            ->select(
                'ninios.*', 
                'personas.nom as nombre_persona', // Nombre real (ej. Juan Carlos)
                'centros.nom as nombre_centro'     // Nombre del centro (ej. Mundo Feliz)
            )
            ->get();

        return view('ninios.index', compact('ninios'));
    }

    public function create()
    {
        $personas = DB::table('personas')->get();
        $centros = DB::table('centros')->get();
        return view('ninios.create', compact('personas', 'centros'));
    }

    public function store(Request $request)
    {
        $datos = $request->all();
        // Lógica para ID manual si no es autoincrementable
        $ultimoId = Ninio::max('id_ninio');
        $datos['id_ninio'] = ($ultimoId) ? $ultimoId + 1 : 1;

        Ninio::create($datos);
        return redirect()->route('ninios.index')->with('success', 'Guardado');
    }

    public function edit($id)
    {
        $ninio = Ninio::findOrFail($id);
        $personas = DB::table('personas')->get();
        $centros = DB::table('centros')->get();
        return view('ninios.edit', compact('ninio', 'personas', 'centros'));
    }

    public function update(Request $request, $id)
    {
        $ninio = Ninio::findOrFail($id);
        $ninio->update($request->all());
        return redirect()->route('ninios.index');
    }

    public function destroy($id)
    {
        $ninio = Ninio::findOrFail($id);
        $ninio->delete();
        return redirect()->route('ninios.index');
    }
}