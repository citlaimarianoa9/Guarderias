@extends("layouts.template")

@section("content")
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        {{-- Encabezado Verde Estilo Profesional --}}
        <div class="card-header text-white text-center fw-bold" style="background-color: #198754;">
            <h3 class="mb-0">Lista de Abonos Realizados</h3>
        </div>
        
        <div class="card-body">
            <a href="{{ route('abonos.create') }}" class="btn btn-success mb-3 fw-bold" style="background-color: #198754; border: none;">
                Registrar Nuevo Abono
            </a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Familiar</th>
                            <th>Niño Beneficiario</th>
                            <th>Cuenta</th>
                            <th>Cantidad</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($abonos as $abono)
                        <tr>
                            {{-- ID en negrita --}}
                            <td class="fw-bold">{{ $abono->id_abono }}</td>
                            
                            {{-- Datos sin negrita, color negro --}}
                            <td style="color: #000;">{{ $abono->nombre_familiar }}</td>
                            <td style="color: #000;">{{ $abono->nombre_ninio }}</td>
                            <td style="color: #000;">{{ $abono->numero_cuenta }}</td>
                            <td style="color: #000;">${{ number_format($abono->cantidad, 2) }}</td>
                            <td style="color: #000;">{{ $abono->fecha }}</td>
                            
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('abonos.edit', $abono->id_abono) }}" 
                                       class="btn btn-warning btn-sm fw-bold shadow-sm" 
                                       style="background-color: #ffc107; border: none; color: #000;">
                                        Editar
                                    </a>
                                    
                                    <form action="{{ route('abonos.destroy', $abono->id_abono) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold shadow-sm" 
                                                style="background-color: #dc3545; border: none;"
                                                onclick="return confirm('¿Desea eliminar este registro?')">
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