<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title><?php echo $__env->yieldContent('meta_title'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php echo $__env->make('Admin.Includes.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .marginL{
            margin-left: 0rem !important;
        }
    </style>
</head>

<body>
    <?php echo $__env->make('Admin.Includes.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <main class="main-wrapper">
        <input type="hidden" value="<?php echo e(url('/')); ?>" id="base_url" />
        <input type="hidden" value="<?php echo e(auth()->guard('admin')->user()->role); ?>" id="login_user_role" />
        <section class="d-flex">
            <aside class="sidebar invisible-scrollbar">
                <?php echo $__env->make('Admin.Includes.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </aside>
            <article class="page-content">
                <div class="marginL">
                    <?php echo $__env->yieldContent('content'); ?>   
                </div>
                <?php echo $__env->make('Admin.Includes.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </article>
        </section>
    </main>
    <?php echo $__env->make('Admin.Includes.scripter', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>

</html><?php /**PATH /Users/mohit/Projects/My Project/Roulette-casino/resources/views/Admin/Layouts/layout.blade.php ENDPATH**/ ?>