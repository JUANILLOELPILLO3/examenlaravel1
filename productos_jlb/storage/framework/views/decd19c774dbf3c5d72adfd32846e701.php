<h1>Editar Producto</h1>

<form method="POST" action="<?php echo e(route('productos.update', $producto)); ?>">
<?php echo csrf_field(); ?>
<?php echo method_field('PUT'); ?>

Nombre: <input type="text" name="nombre" value="<?php echo e($producto->nombre); ?>"><br>
Precio: <input type="number" step="0.01" name="precio" value="<?php echo e($producto->precio); ?>"><br>
Stock: <input type="number" name="stock" value="<?php echo e($producto->stock); ?>"><br>

<button>Actualizar</button>
</form>
<?php /**PATH C:\Users\CampusFP\productos_jlb\resources\views/productos/edit.blade.php ENDPATH**/ ?>