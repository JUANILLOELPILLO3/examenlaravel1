<h1>Editar Producto</h1>

<form method="POST" action="{{ route('productos.update', $producto) }}">
@csrf
@method('PUT')

Nombre: <input type="text" name="nombre" value="{{ $producto->nombre }}"><br>
Precio: <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}"><br>
Stock: <input type="number" name="stock" value="{{ $producto->stock }}"><br>

<button>Actualizar</button>
</form>
