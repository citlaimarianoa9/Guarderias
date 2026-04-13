<h1>Lista de Productos</h1>

<a href="{{ route('productos.create') }}">Crear producto</a>

@foreach($productos as $producto)
    <p>
        {{ $producto->nombre }} - ${{ $producto->precio }}

        <a href="{{ route('productos.edit', $producto) }}">Editar</a>

        <form action="{{ route('productos.destroy', $producto) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    </p>
@endforeach