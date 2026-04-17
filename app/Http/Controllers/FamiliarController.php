<?php

namespace App\Http\Controllers;

use App\Models\Familiar;
use App\Models\Ninio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamiliarController extends Controller
{
    public function index()
    {
        // Join con personas para el nombre del familiar 
        // y join con ninios->personas para el nombre del niño
        $familiares = Familiar::join('personas as p_familiar', 'familiares.id_persona', '=', 'p_familiar.id_persona')
            ->join('ninios', 'familiares.id_ninio', '=', 'ninios.id_ninio')
            ->join('personas as p_ninio', 'ninios.id_persona', '=', 'p_ninio.id_persona')
            ->select(
                'familiares.*', 
                'p_familiar.nom as nombre_familiar', 
                'p_ninio.nom as nombre_ninio'
            )
            ->get();

        return view('familiares.index', compact('familiares'));
    }

    public function create()
    {
        $personas = DB::table('personas')->get();
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();

        return view('familiares.create', compact('personas', 'ninios'));
    }

    public function store(Request $request)
    {
        Familiar::create($request->all());
        return redirect()->route('familiares.index')->with('success', 'Familiar registrado');
    }

    public function edit($id)
    {
        $familiar = Familiar::findOrFail($id);
        $personas = DB::table('personas')->get();
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();

        return view('familiares.edit', compact('familiar', 'personas', 'ninios'));
    }

    public function update(Request $request, $id)
    {
       $familiar = Familiar::findOrFail($id);
       $familiar->update($request->all());
       return redirect()->route('familiares.index')->with('success', 'Familiar actualizado');
    }

    public function destroy($id)
    {
        $familiar = Familiar::findOrFail($id);
        // Borramos registros dependientes en registro_cuentas
        DB::table('registro_cuentas')->where('id_fam', $id)->delete();
        $familiar->delete();

        return redirect()->route('familiares.index')->with('success', 'Familiar eliminado');
    }           
}