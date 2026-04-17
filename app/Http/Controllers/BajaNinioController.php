<?php

namespace App\Http\Controllers;

use App\Models\BajaNinio;
use App\Models\Ninio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BajaNinioController extends Controller
{
    public function index()
    {
        $bajas = BajaNinio::join('ninios', 'baja_ninios.id_ninio', '=', 'ninios.id_ninio')
            ->join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select(
                'baja_ninios.*', 
                'personas.nom as nombre_ninio', 
                'ninios.matricula'
            )
            ->get();

        return view('baja_ninios.index', compact('bajas'));
    }

    public function create()
    {
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio', 'ninios.matricula')
            ->get();
            
        return view('baja_ninios.create', compact('ninios'));
    }

    public function store(Request $request)
    {
        BajaNinio::create($request->all());
        return redirect()->route('baja_ninios.index')->with('success', 'Baja registrada');
    }

    public function edit($id)
    {
        $baja = BajaNinio::findOrFail($id);
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();
            
        return view('baja_ninios.edit', compact('baja', 'ninios'));
    }

    public function update(Request $request, $id)
    {
        $baja = BajaNinio::findOrFail($id);
        $baja->update($request->all());
        return redirect()->route('baja_ninios.index')->with('success', 'Actualizado');
    }

    public function destroy($id)
    {
        $baja = BajaNinio::findOrFail($id);
        $baja->delete();
        return redirect()->route('baja_ninios.index')->with('success', 'Eliminado');
    }
}