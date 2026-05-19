<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'ONGC DMS'); ?></title>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f3f4f6; }
        .navbar { background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%); padding: 15px 30px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { font-size: 20px; }
        .nav-links a { color: white; text-decoration: none; padding: 8px 16px; margin-left: 10px; border-radius: 6px; background: rgba(255,255,255,0.1); }
        .nav-links a:hover { background: rgba(255,255,255,0.2); }
        .container { padding: 20px; max-width: 1400px; margin: 0 auto; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>ONGC Document Management System</h1>
        <div class="nav-links">
            <a href="/documents">Documents</a>
            <a href="/organogram">Organogram</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;"><?php echo csrf_field(); ?><button type="submit" style="background:none;border:none;color:white;cursor:pointer;padding:8px 16px;margin-left:10px;border-radius:6px;background:rgba(255,255,255,0.1);">Logout</button></form>
        </div>
    </nav>
    <div class="container">
        <?php echo e($slot); ?>

    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html><?php /**PATH D:\laravel_projects\cpdocs\resources\views\layouts\app.blade.php ENDPATH**/ ?>