<h1>Crear Producto</h1>

<form action="{{ route('productos.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre"><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea><br>
    <input type="text" name="precio" placeholder="Precio"><br>

    <button type="submit">Guardar</button>
</form>