<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbonoController extends Controller
{
    public function index()
    {
        // Consulta uniendo abonos, cuentas, familiares y los nombres de las personas (familiar y niño)
        $abonos = Abono::join('registro_cuentas', 'abonos.id_regcuenta', '=', 'registro_cuentas.id_regcuenta')
            ->join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona') // Nombre del Familiar
            ->join('ninios', 'familiares.id_ninio', '=', 'ninios.id_ninio')
            ->join('personas as p_ninio', 'ninios.id_persona', '=', 'p_ninio.id_persona') // Nombre del Niño
            ->select(
                'abonos.*',
                'personas.nom as nombre_familiar',
                'p_ninio.nom as nombre_ninio',
                'registro_cuentas.cuenta as numero_cuenta'
            )
            ->get();

        return view('abonos.index', compact('abonos'));
    }

    public function create()
    {
        $cuentas = DB::table('registro_cuentas')->get();
        return view('abonos.create', compact('cuentas'));
    }

    public function store(Request $request)
    {
        $datos = $request->all();
        $ultimoId = Abono::max('id_abono');
        $datos['id_abono'] = ($ultimoId) ? $ultimoId + 1 : 1;

        Abono::create($datos);
        return redirect()->route('abonos.index')->with('success', 'Abono registrado');
    }

    public function edit($id)
    {
        $abono = Abono::findOrFail($id);
        $cuentas = DB::table('registro_cuentas')->get();
        return view('abonos.edit', compact('abono', 'cuentas'));
    }

    public function update(Request $request, $id)
    {
        $abono = Abono::findOrFail($id);
        $abono->update($request->all());
        return redirect()->route('abonos.index');
    }

    public function destroy($id)
    {
        $abono = Abono::findOrFail($id);
        $abono->delete();
        return redirect()->route('abonos.index');
    }
}