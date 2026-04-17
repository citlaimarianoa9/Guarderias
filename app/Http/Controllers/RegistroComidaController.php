<?php

namespace App\Http\Controllers;

use App\Models\RegistroComida;
use App\Models\Ninio;
use App\Models\Plato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistroComidaController extends Controller
{
    public function index()
    {
        // Traemos los registros uniendo tablas para mostrar nombres reales
        $registros = RegistroComida::join('ninios', 'registro_comidas.id_ninio', '=', 'ninios.id_ninio')
            ->join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->join('platos', 'registro_comidas.id_plato', '=', 'platos.id_plato')
            ->select(
                'registro_comidas.*', 
                'personas.nom as nombre_ninio', 
                'platos.nombre as nombre_plato'
            )
            ->get();

        return view('registro_comidas.index', compact('registros'));
    }

    public function create()
    {
        // Cargamos niños y platos para los selects del formulario
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();
            
        $platos = Plato::all();

        return view('registro_comidas.create', compact('ninios', 'platos'));
    }
public function store(Request $request)
{
    $datos = $request->all();

    // Generamos el ID manualmente ya que la DB no tiene AUTO_INCREMENT
    $ultimoId = RegistroComida::max('id_registrocomida');
    $datos['id_registrocomida'] = ($ultimoId) ? $ultimoId + 1 : 1;

    RegistroComida::create($datos);

    return redirect()->route('registro_comidas.index')->with('success', 'Guardado con éxito');
}
    public function edit($id)
    {
        // Buscamos el registro y cargamos los datos para los selects
        $registro = RegistroComida::findOrFail($id);
        
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', 'personas.nom as nombre_ninio')
            ->get();
            
        $platos = Plato::all();

        return view('registro_comidas.edit', compact('registro', 'ninios', 'platos'));
    }

    public function update(Request $request, $id)
    {
        $registro = RegistroComida::findOrFail($id);
        $registro->update($request->all());
        return redirect()->route('registro_comidas.index')->with('success', 'Registro actualizado');
    }

    public function destroy($id)
    {
        // Eliminación segura por ID
        $registro = RegistroComida::findOrFail($id);
        $registro->delete();
        
        return redirect()->route('registro_comidas.index')->with('success', 'Registro eliminado');
    }
}