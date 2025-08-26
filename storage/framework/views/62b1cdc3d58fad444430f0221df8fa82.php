<?php $__env->startSection('content'); ?>
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">Visual Settings</h4>
                    </div>
                    <div class="card department-card">
                        <div class="card-body">
                            <form action="<?php echo e(route('visual.settings.store')); ?>" method="post" id="visual_settings_form" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" id="id" name="id" value="<?php echo e(!empty($visual_settings->id) ? $visual_settings->id : ''); ?>">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="mt-1">
                                            <input type="file" data-plugins="dropify" name="logo_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->logo_image_path) && Storage::exists($visual_settings->logo_image_path) ? url('/').Storage::url($visual_settings->logo_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->logo_image_name) ? $visual_settings->logo_image_name : ''); ?>" />
                                            <p class="text-center mt-2 mb-0">Full Logo ( logo with text )</p>
                                            <?php if($errors->has('logo_image_path')): ?>
                                            <span class="text-danger"><b>*</b> <?php echo e($errors->first('logo_image_path')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mt-1">
                                            <input type="file" data-plugins="dropify" name="mini_logo_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->mini_logo_image_path) && Storage::exists($visual_settings->mini_logo_image_path) ? url('/').Storage::url($visual_settings->mini_logo_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->mini_logo_image_path) ? $visual_settings->mini_logo_image_path : ''); ?>" />
                                            <p class="text-center mt-2 mb-0">Mini Logo ( logo without text )</p>
                                            <?php if($errors->has('mini_logo_image_path')): ?>
                                            <span class="text-danger"><b>*</b> <?php echo e($errors->first('mini_logo_image_path')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mt-1">
                                            <input type="file" data-plugins="dropify" name="favicon_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->favicon_image_path) && Storage::exists($visual_settings->favicon_image_path) ? url('/').Storage::url($visual_settings->favicon_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->favicon_image_path) ? $visual_settings->favicon_image_path : ''); ?>" />
                                            <p class="text-center mt-2 mb-0">Favicon Logo ( logo for browser tab )</p>
                                            <?php if($errors->has('favicon_image_path')): ?>
                                            <span class="text-danger"><b>*</b> <?php echo e($errors->first('favicon_image_path')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mt-1">
                                            <input type="file" data-plugins="dropify" name="logo_email_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($visual_settings->logo_email_image_path) && Storage::exists($visual_settings->logo_email_image_path) ? url('/').Storage::url($visual_settings->logo_email_image_path) : ''); ?>" alt="<?php echo e(!empty($visual_settings->logo_email_image_path) ? $visual_settings->logo_email_image_path : ''); ?>" />
                                            <p class="text-center mt-2 mb-0">Email Logo ( logo appear in mails )</p>
                                            <?php if($errors->has('logo_email_image_path')): ?>
                                            <span class="text-danger"><b>*</b> <?php echo e($errors->first('logo_email_image_path')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn  btn-success mt-4" type="submit"> <?php echo e(!empty($visual_settings) ? 'Update' : 'Submit'); ?> </button>
                            </form>
                        </div>
                    </div> <!-- end card-body -->
                </div>
            </div>
        </div> <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(".setting").addClass("menuitem-active");
    $(".visual-setting").addClass("menuitem-active");
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.Layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Mohit\Practice projects\testing-one\resources\views/admin/settings/visual-setting.blade.php ENDPATH**/ ?>