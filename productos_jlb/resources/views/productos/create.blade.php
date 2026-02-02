<h1>Nuevo Producto</h1>

@if($errors->any())
<ul>
@foreach($errors->all() as $error)
    <li>{{ $error }}</li>
@endforeach
</ul>
@endif

<form method="POST" action="{{ route('productos.store') }}">
@csrf

Nombre: <input type="text" name="nombre"><br>
Precio: <input type="number" step="0.01" name="precio"><br>
Stock: <input type="number" name="stock"><br>

<button>Guardar</button>
</form>
