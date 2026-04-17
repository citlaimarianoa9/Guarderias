@extends('layouts.template')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header text-white text-center fw-bold" style="background-color: #198754;">
            <h3 class="mb-0">Registro Diario de Comidas</h3>
        </div>
        <div class="card-body">
            <a href="{{ route('registro_comidas.create') }}" class="btn btn-success mb-3" style="background-color: #198754;">
                Nuevo Registro
            </a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Niño</th>
                            <th>Plato</th>
                            <th>Fecha</th>
                            <th>Cantidad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registros as $reg)
                        <tr>
                            {{-- Mostramos los nombres obtenidos mediante el JOIN en el controlador --}}
                            <td>{{ $reg->nombre_ninio }}</td>
                            <td>{{ $reg->nombre_plato }}</td>
                            <td>{{ $reg->fecha }}</td>
                            <td>{{ $reg->cantidad }}</td>
                            <td>
                                {{-- Usamos $reg->id_registrocomida para identificar el registro --}}
                                <a href="{{ route('registro_comidas.edit', $reg->id_registrocomida) }}" class="btn btn-warning btn-sm">
                                    Editar
                                </a>
                                
                                <form action="{{ route('registro_comidas.destroy', $reg->id_registrocomida) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar registro?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($registros->isEmpty())
                <p class="text-center mt-3">No hay registros de comidas disponibles hoy.</p>
            @endif
        </div>
    </div>
</div>
@endsection