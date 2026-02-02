<h1>Productos - JLB</h1>

<?php if(session('success')): ?>
    <p style="color:green"><?php echo e(session('success')); ?></p>
<?php endif; ?>

<a href="<?php echo e(route('productos.create')); ?>">Nuevo producto</a>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Precio</th>
    <th>Stock</th>
    <th>Acciones</th>
</tr>

<?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $producto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($producto->nombre); ?></td>
    <td><?php echo e($producto->precio); ?></td>
    <td><?php echo e($producto->stock); ?></td>
    <td>
        <a href="<?php echo e(route('productos.edit', $producto)); ?>">Editar</a>

        <form action="<?php echo e(route('productos.destroy', $producto)); ?>" method="POST" style="display:inline">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button>Eliminar</button>
        </form>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php /**PATH C:\Users\CampusFP\productos_jlb\resources\views/productos/index.blade.php ENDPATH**/ ?>