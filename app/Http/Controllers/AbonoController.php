<?php
namespace App\Http\Controllers;
use App\Models\Abono;
use Illuminate\Http\Request;
class AbonoController extends Controller
{
    public function index()
    {
        $abonos = Abono::all();
        return view('abonos.index', compact('abonos'));
    }
    public function create()
    {
        return view('abonos.create');
    }
    public function store(Request $request)
    {
        Abono::create($request->all());
        return redirect()->route('abonos.index');
    }
    public function show(Abono $abono)
    {
        return "hola desde show";
    }
    public function edit(Abono $abono)
    {
        return view('abonos.edit', compact('abono'));
    }
    public function update(Request $request, Abono $abono)
    {
       $abono->update($request->all());
       return redirect()->route('abonos.index');
    }
    public function destroy(Abono $abono)
    {
        $abono->delete();
        return redirect()->route('abonos.index');
    }
}