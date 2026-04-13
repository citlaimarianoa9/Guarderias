<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Persona;
class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('personas.index', compact('personas'));
    }
    public function create()
    {
        return view('personas.create');
    }
    public function store(Request $request)
    {
        Persona::create($request->all());
        return redirect()->route('personas.index');
    }
    public function show(Persona $persona)
    {
        return "hola desde show";
    }
    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona)
    {
        $persona->update($request->all());
        return redirect()->route('personas.index');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();
        return redirect()->route('personas.index');
    }
}