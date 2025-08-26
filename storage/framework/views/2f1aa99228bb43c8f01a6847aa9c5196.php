<?php $__env->startSection('meta_title'); ?>Carrer Path | Visual Settings <?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="page-header">
        <h3 class="header">Visual Settings</h3>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="<?php echo e(route('visual.settings.store')); ?>" method="post" id="visual_settings_form" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="id" name="id" value="<?php echo e(!empty($visual_settings->id) ? $visual_settings->id : ''); ?>">
                <div class="row mb-3">
                    <div class="col-3">
                        <input type="file" class="dropify" name="logo_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->logo_image_path) && Storage::exists($visual_settings->logo_image_path) ? url('/').Storage::url($visual_settings->logo_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->logo_image_name) ? $visual_settings->logo_image_name : ''); ?>" />
                        <p class="text-center mt-2 mb-0">Full Logo ( logo with text )</p>
                        <?php if($errors->has('logo_image_path')): ?>
                        <span class="text-danger"><b>*</b> <?php echo e($errors->first('logo_image_path')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="col-3">
                        <input type="file" class="dropify" name="mini_logo_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->mini_logo_image_path) && Storage::exists($visual_settings->mini_logo_image_path) ? url('/').Storage::url($visual_settings->mini_logo_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->mini_logo_image_path) ? $visual_settings->mini_logo_image_path : ''); ?>" />
                        <p class="text-center mt-2 mb-0">Mini Logo ( logo without text )</p>
                        <?php if($errors->has('mini_logo_image_path')): ?>
                        <span class="text-danger"><b>*</b> <?php echo e($errors->first('mini_logo_image_path')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="col-3">
                        <input type="file" class="dropify" name="favicon_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->favicon_image_path) && Storage::exists($visual_settings->favicon_image_path) ? url('/').Storage::url($visual_settings->favicon_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->favicon_image_path) ? $visual_settings->favicon_image_path : ''); ?>" />
                        <p class="text-center mt-2 mb-0">Favicon Logo ( logo for browser tab )</p>
                        <?php if($errors->has('favicon_image_path')): ?>
                        <span class="text-danger"><b>*</b> <?php echo e($errors->first('favicon_image_path')); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="col-3">
                        <input type="file" class="dropify" name="email_logo_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->email_logo_image_path) && Storage::exists($visual_settings->email_logo_image_path) ? url('/').Storage::url($visual_settings->email_logo_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->email_logo_image_path) ? $visual_settings->email_logo_image_path : ''); ?>" />
                        <p class="text-center mt-2 mb-0">Email Logo ( logo appear in mails )</p>
                        <?php if($errors->has('email_logo_image_path')): ?>
                        <span class="text-danger"><b>*</b> <?php echo e($errors->first('email_logo_image_path')); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <button class="btn btn-submit" type="submit"> <?php echo e(!empty($visual_settings) ? 'Update' : 'Submit'); ?> </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(".setting").addClass("active");
    $("#setting").addClass("show");
    $(".visual-setting").addClass("active");
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.Layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mohit/Projects/My Project/Roulette-casino/resources/views/admin/settings/visual-setting.blade.php ENDPATH**/ ?>