<?php $__env->startSection('meta_title'); ?> System User | Construction Inventory <?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="mt-0 header-title">System User</h4>
                        <a href="<?php echo e(url('admin/system-user/add')); ?>" class="btn btn-success waves-effect waves-light add-btn" ><span class="btn-label"> <i class="fas fa-plus "></i></span>Add</a>
                    </div>
                    <div class="card">
                        <div class="card-body table-responsive department-card">
                            <table id="casino_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                <thead class="table-light">
                                    <tr role="row">
                                        <th >Sr No</th>
                                        <th >Name</th>
                                        <th >Role</th>
                                        <th >Mobile No</th>
                                        <th >Email ID</th>
                                        <th >Status</th>
                                        <th >Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div> 
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(URL::asset('admin_panel/controller_js/cn_system_user.js')); ?>"></script>

<script>
    $(".system-user").addClass("active");
    $("#system-user").addClass("show");
    $(".user-list").addClass("active");
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.Layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mohit/Projects/My Project/Roulette-casino/resources/views/Admin/System-users/system-user.blade.php ENDPATH**/ ?>