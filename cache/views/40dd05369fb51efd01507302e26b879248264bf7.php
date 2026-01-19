<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
        }
        h1 {
            margin-bottom: 20px;
        }
        a {
            text-decoration: none;
            color: #0066cc;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #eee;
        }
        .btn {
            padding: 6px 10px;
            border-radius: 4px;
            color: #fff;
        }
        .btn-add { background: green; }
        .btn-edit { background: orange; }
        .btn-delete { background: red; }
    </style>
</head>
<body>

<div class="container">
    <?php echo $__env->yieldContent('content'); ?>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\Week8wpFullStack\app\views/layouts/master.blade.php ENDPATH**/ ?>