<?php $__env->startSection('meta_title'); ?> Add System User | Construction Inventory <?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="header-title ">Add System User</h4>
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-secondary waves-effect waves-light add-btn"><span class="btn-label"> <i class="fas fa-long-arrow-alt-left"></i></span>Back</a>
                    </div>
                    <div class="card department-card">
                        <div class="card-body">
                            <form action="<?php echo e(route('system-user.store')); ?>" method="post" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" class="form-control" id="id" name="id" value="<?php echo e(!empty($user) ? $user->id : ''); ?>">
                                <div class="row">
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="mb-2 col-6">
                                                <label for="role" class="form-label"> Role </label>
                                                <select class="form-select" id="role" name="role">
                                                    <option value="">Select Role</option>
                                                    <?php if(!empty($all_roles)): ?>
                                                    <?php $__currentLoopData = $all_roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($role->id); ?>" <?php echo e(!empty($user->admin->role_id) && ($user->admin->role_id == $role->id) ? 'selected' : ''); ?>><?php echo e($role->role); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    <?php endif; ?>
                                                </select>
                                                <?php if($errors->has('role')): ?>
                                                <span class="text-danger"><b>* <?php echo e($errors->first('role')); ?></b></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-2 col-6">
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" class="form-control" id="name" name="name" value="<?php echo e(!empty($user->admin->name) ? $user->admin->name : old('name')); ?>">
                                                <?php if($errors->has('name')): ?>
                                                <span class="text-danger"><b>* <?php echo e($errors->first('name')); ?></b></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mb-2 col-6">
                                                <label for="mobile" class="form-label">Mobile</label>
                                                <input type="text" class="form-control" id="mobile" name="mobile" value="<?php echo e(!empty($user->mobile) ? $user->mobile : old('mobile')); ?>">
                                                <?php if($errors->has('mobile')): ?>
                                                <span class="text-danger"><b>* <?php echo e($errors->first('mobile')); ?></b></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="mb-2 col-6">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="text" class="form-control" id="email" name="email" value="<?php echo e(!empty($user->email) ? $user->email : old('email')); ?>">
                                                <span class="text-danger d-none" id="email_existence_message"></span>
                                                <?php if($errors->has('email')): ?>
                                                <span class="text-danger"><b>* <?php echo e($errors->first('email')); ?></b></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php if(empty($user->id)): ?>
                                            <div class="mb-2 col-6">
                                                <label for="password" class="form-label"> Password </label>
                                                <input type="text" class="form-control" id="password" name="password">
                                                <?php if($errors->has('password')): ?>
                                                <span class="text-danger"><b>* <?php echo e($errors->first('password')); ?></b></span>
                                                <?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="mb-3 col-12">
                                            <label for="address" class="form-label">Address</label>
                                            <textarea type="text" class="form-control" id="address" name="address"><?php echo e(!empty($user->admin->address) ? $user->admin->address : old('address')); ?></textarea>
                                            <?php if($errors->has('address')): ?>
                                            <span class="text-danger"><b>* <?php echo e($errors->first('address')); ?></b></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-4 add-ticket-image-upload">
                                        <div class="mt-3">
                                            <input type="file" class="dropify" name="profile_image_path" size="40" accept="image/*" data-default-file="<?php echo e(!empty($user->admin->profile_image_path) && Storage::exists($user->admin->profile_image_path) ? url('/').Storage::url($user->admin->profile_image_path) : ''); ?>" alt="<?php echo e(!empty($user->admin->profile_image_name) ? $user->admin->profile_image_name : ''); ?>" />
                                            <p class="text-center mt-2 mb-0">Profile Image</p>
                                            <?php if($errors->has('profile_image_path')): ?>
                                            <span class="text-danger"><b>*</b> <?php echo e($errors->first('profile_image_path')); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-success" type="submit"> <?php echo e(!empty($user) ? 'Update' : 'Submit'); ?> </button>
                                <?php if(empty($user)): ?> <button type="reset" class="btn btn-danger"> Cancel </button> <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(".system-user").addClass("active");
    $("#system-user").addClass("show");
    $(".user-list").addClass("active");
</script>

<script>
    $(document).ready(function() {
        $("#email").on("keyup", function() {
            $.ajax({
                type: "get",
                url: "<?php echo e(url('/admin/system-user/check-user-exist')); ?>",
                data: {
                    email: $(this).val(),
                    user_id: $("#id").val()
                },
                success: function(response) {
                    if (response.trim() == "true") {
                        $("#submit-btn").attr("disabled", true);
                        $("#email_existence_message").removeClass("d-none");
                        $("#email_existence_message").html("<b>*</b> This Email has already been taken");
                    } else {
                        $("#email_existence_message").addClass("d-none");
                        $("#email_existence_message").html("");
                        $("#submit-btn").removeAttr("disabled");
                    }
                }
            })
        })
    })
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.Layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\Mohit\Practice projects\testing\resources\views/Admin/System-users/add-system-user.blade.php ENDPATH**/ ?>