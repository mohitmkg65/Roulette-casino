<?php $__env->startSection('meta_title'); ?> Roles & Privileges | Construction Inventory <?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="mb-2 justify-content-between d-flex align-items-center">
                        <h4 class="mt-0 header-title">Roles & Privileges</h4>
                        <a href="<?php echo e(url('admin/roles-privileges/add')); ?>" class="btn btn-success waves-effect waves-light add-btn" ><span class="btn-label"> <i class="fas fa-plus "></i></span>Add</a>
                    </div>
                    <div class="card">
                        <div class="card-body table-responsive department-card">
                            <table id="casino_data_table" class="table table-bordered table-bordered dt-responsiv w-100 ">
                                <thead class="table-light">
                                    <tr role="row">
                                        <th width="10%">Sr. No.</th>
                                        <th width="15%">Name</th>
                                        <th width="60%">Privileges</th>
                                        <th width="5%">Status</th>
                                        <th width="10%">Action</th>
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
<script src="<?php echo e(URL::asset('admin_panel/controller_js/cn_roles_previllages.js')); ?>"></script>

<script>
    $(".system-user").addClass("active");
    $("#system-user").addClass("show");
    $(".role-privilege").addClass("active");
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Admin.Layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mohit/Projects/My Project/Roulette-casino/resources/views/Admin/System-users/roles-privileges.blade.php ENDPATH**/ ?>