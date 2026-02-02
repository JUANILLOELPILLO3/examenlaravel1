<h1>Nuevo Producto</h1>

<?php if($errors->any()): ?>
<ul>
<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li><?php echo e($error); ?></li>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php endif; ?>

<form method="POST" action="<?php echo e(route('productos.store')); ?>">
<?php echo csrf_field(); ?>

Nombre: <input type="text" name="nombre"><br>
Precio: <input type="number" step="0.01" name="precio"><br>
Stock: <input type="number" name="stock"><br>

<button>Guardar</button>
</form>
<?php /**PATH C:\Users\CampusFP\productos_jlb\resources\views/productos/create.blade.php ENDPATH**/ ?>