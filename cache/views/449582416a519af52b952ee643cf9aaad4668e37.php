

<?php $__env->startSection('content'); ?>
<h1>Add Student</h1>

<form method="POST" action="index.php?page=store">
    <p>
        <label>Name</label><br>
        <input type="text" name="name" required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </p>

    <p>
        <label>Course</label><br>
        <input type="text" name="course" required>
    </p>

    <button type="submit" class="btn btn-add">Save</button>
    <a href="index.php">Cancel</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Week8wpFullStack\app\views/students/create.blade.php ENDPATH**/ ?>