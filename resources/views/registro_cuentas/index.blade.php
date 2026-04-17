@extends('layouts.template')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        {{-- Encabezado con el estilo verde de tus capturas --}}
        <div class="card-header text-white text-center fw-bold" style="background-color: #198754;">
            <h3 class="mb-0">Registro de Cuentas Bancarias</h3>
        </div>
        
        <div class="card-body">
            {{-- Botón para nuevo registro --}}
            <a href="{{ route('registro_cuentas.create') }}" class="btn btn-success mb-3" style="background-color: #198754; border: none;">
                Registrar Nueva Cuenta
            </a>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Registro</th>
                            <th>Familiar (Titular)</th>
                            <th>Número de Cuenta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cuentas as $c)
                        <tr>
                            {{-- ID principal: id_regcuenta --}}
                            <td class="fw-bold">{{ $c->id_regcuenta }}</td>
                            
                            {{-- Nombre del familiar obtenido mediante el JOIN en el controlador --}}
                            <td style="color: #000;">{{ $c->nombre_familiar }}</td>
                            
                            {{-- Número de cuenta: columna 'cuenta' --}}
                            <td style="color: #000;">{{ $c->cuenta }}</td>
                            
                            <td>
                                {{-- Botón Editar --}}
                                <a href="{{ route('registro_cuentas.edit', $c->id_regcuenta) }}" 
                                   class="btn btn-warning btn-sm fw-bold shadow-sm" 
                                   style="background-color: #ffc107; border: none;">
                                    Editar
                                </a>
                                
                                {{-- Formulario para Eliminar --}}
                                <form action="{{ route('registro_cuentas.destroy', $c->id_regcuenta) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold shadow-sm" 
                                            style="background-color: #dc3545; border: none;"
                                            onclick="return confirm('¿Seguro que desea eliminar esta cuenta bancaria?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mensaje en caso de que la tabla esté vacía --}}
            @if($cuentas->isEmpty())
                <div class="alert alert-info text-center mt-3">
                    No hay cuentas bancarias registradas actualmente.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection