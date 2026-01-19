

<?php $__env->startSection('content'); ?>
<h1>Edit Student</h1>

<form method="POST" action="index.php?page=update&id=<?php echo e($student['id']); ?>">
    <p>
        <label>Name</label><br>
        <input type="text" name="name" value="<?php echo e($student['name']); ?>" required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" value="<?php echo e($student['email']); ?>" required>
    </p>

    <p>
        <label>Course</label><br>
        <input type="text" name="course" value="<?php echo e($student['course']); ?>" required>
    </p>

    <button type="submit" class="btn btn-edit">Update</button>
    <a href="index.php">Cancel</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Week8wpFullStack\app\views/students/edit.blade.php ENDPATH**/ ?>