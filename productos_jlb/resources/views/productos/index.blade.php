<h1>Productos - JLB</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('productos.create') }}">Nuevo producto</a>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Precio</th>
    <th>Stock</th>
    <th>Acciones</th>
</tr>

@foreach($productos as $producto)
<tr>
    <td>{{ $producto->nombre }}</td>
    <td>{{ $producto->precio }}</td>
    <td>{{ $producto->stock }}</td>
    <td>
        <a href="{{ route('productos.edit', $producto) }}">Editar</a>

        <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button>Eliminar</button>
        </form>
    </td>
</tr>
@endforeach
</table>
