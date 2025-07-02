<select class="form-select select2 basic-select2" id="<?php echo e($select_name); ?>_<?php echo e(rand(100,10000)); ?>" name="<?php echo e($select_name); ?>">
    <option value="">Select as option</option>
    <?php $__currentLoopData = $groupedDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('pages.department.partials.department_option', ['department' => $department, 'level' => 0], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
