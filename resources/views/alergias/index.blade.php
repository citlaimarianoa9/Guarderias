@extends('layouts.template')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header text-white text-center fw-bold" style="background-color: #198754;">
            <h3 class="mb-0">Lista de Alergias</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('alergias.create') }}" class="btn btn-success mb-3" style="background-color: #198754;">
                Registrar
            </a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Ingrediente</th>
                            <th>Niño</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach($alergias as $alergia)
<tr>
    <td>{{ $loop->iteration }}</td>
    {{-- Texto negro normal --}}
    <td>{{ $alergia->nombre_ingrediente }}</td>
    <td>{{ $alergia->nombre_ninio }}</td>
    <td>
        <a href="{{ route('alergias.edit', $alergia->id_alergia) }}" class="btn btn-warning btn-sm">Editar</a>
        <form action="{{ route('alergias.destroy', $alergia->id_alergia) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
    </td>
</tr>
@endforeach
                    </tbody>
                </table>
            </div>

            @if($alergias->isEmpty())
                <p class="text-center mt-3">No hay alergias registradas.</p>
            @endif
        </div>
    </div>
</div>
@endsection