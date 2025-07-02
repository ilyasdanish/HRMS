<option value="<?php echo e($department['id']); ?>" <?php echo e(isset($department['selected']) && $department['selected'] ? "selected" : ""); ?>>
    <?php echo e($department['name']); ?>

</option>

<?php if(!empty($department['children'])): ?>
    <?php $__currentLoopData = $department['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('pages.department.partials.department_option', ['department' => $child], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
