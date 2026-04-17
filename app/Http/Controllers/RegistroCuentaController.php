<?php

namespace App\Http\Controllers;

use App\Models\RegistroCuenta;
use App\Models\Familiar;
use Illuminate\Http\Request;

class RegistroCuentaController extends Controller
{
    public function index()
    {
        // Unimos registro_cuentas con familiares y luego con personas
        // Usamos los nombres reales de tus tablas: id_fam e id_regcuenta
        $cuentas = RegistroCuenta::join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select(
                'registro_cuentas.*', 
                'personas.nom as nombre_familiar'
            )
            ->get();

        return view('registro_cuentas.index', compact('cuentas'));
    }

    public function create()
    {
        // Obtenemos los familiares con sus nombres reales de la tabla personas
        $familiares = Familiar::join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select('familiares.id_fam', 'personas.nom as nombre_familiar')
            ->get();

        return view('registro_cuentas.create', compact('familiares'));
    }

    public function store(Request $request)
    {
        $datos = $request->all();
        
        // Manejo manual del ID primario id_regcuenta
        $ultimoId = RegistroCuenta::max('id_regcuenta');
        $datos['id_regcuenta'] = ($ultimoId) ? $ultimoId + 1 : 1;

        RegistroCuenta::create($datos);
        return redirect()->route('registro_cuentas.index');
    }

    public function edit($id)
    {
        $cuenta = RegistroCuenta::findOrFail($id);
        $familiares = Familiar::join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select('familiares.id_fam', 'personas.nom as nombre_familiar')
            ->get();

        return view('registro_cuentas.edit', compact('cuenta', 'familiares'));
    }

    public function update(Request $request, $id)
    {
       $cuenta = RegistroCuenta::findOrFail($id);
       $cuenta->update($request->all());
       return redirect()->route('registro_cuentas.index');
    }

    public function destroy($id)
    {
        $cuenta = RegistroCuenta::findOrFail($id);
        $cuenta->delete();
        return redirect()->route('registro_cuentas.index');
    }
}