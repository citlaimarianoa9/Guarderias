@extends("layouts.template")

@section("content")
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        {{-- Encabezado verde según tus capturas --}}
        <div class="card-header text-white text-center fw-bold" style="background-color: #198754;">
            <h3 class="mb-0">Lista de Niños</h3>
        </div>
        
        <div class="card-body">
            <a href="{{ route('ninios.create') }}" class="btn btn-success mb-3 fw-bold" style="background-color: #198754; border: none;">
                Registrar Nuevo Niño
            </a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Matrícula</th>
                            <th>Nombre Persona</th>
                            <th>Centro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ninios as $ninio)
                        <tr>
                            {{-- Matrícula en negrita --}}
                            <td class="fw-bold">{{ $ninio->matricula }}</td>
                            
                            {{-- Nombre de la persona (sin negrita, color negro) --}}
                            <td style="color: #000;">{{ $ninio->nombre_persona }}</td>
                            
                            {{-- Nombre del centro (sin negrita, color negro) --}}
                            <td style="color: #000;">{{ $ninio->nombre_centro }}</td>
                            
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('ninios.edit', $ninio->id_ninio) }}" 
                                       class="btn btn-warning btn-sm fw-bold shadow-sm" 
                                       style="background-color: #ffc107; border: none; color: #000;">
                                        Editar
                                    </a>
                                    
                                    <form action="{{ route('ninios.destroy', $ninio->id_ninio) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold shadow-sm" 
                                                style="background-color: #dc3545; border: none;"
                                                onclick="return confirm('¿Eliminar registro?')">
                                            Borrar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection