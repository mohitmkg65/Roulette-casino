<!-- Footer Start -->
<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <script>
                    document.write(new Date().getFullYear())
                </script> &copy; 80 Tech by <a target="_blank" href="https://www.mplussoft.com/">Mplussoft</a>
            </div>

        </div>
    </div>
</footer>
<!-- end Footer -->



<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>

<!-- Vendor -->
<script src="<?php echo e(URL::asset('package_assets/libs/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/simplebar/simplebar.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/node-waves/waves.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/waypoints/lib/jquery.waypoints.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/jquery.counterup/jquery.counterup.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/feather-icons/feather.min.js')); ?>"></script>

<!--Morris Chart-->
<script src="<?php echo e(URL::asset('package_assets/libs/morris.js06/morris.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/chart.js/Chart.bundle.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/raphael/raphael.min.js')); ?>"></script>

<!-- Init js -->
<script src="<?php echo e(URL::asset('package_assets/js/pages/chartjs.init.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/js/pages/morris.init.js')); ?>"></script>

<!-- App js -->
<script src="<?php echo e(URL::asset('package_assets/js/app.min.js')); ?>"></script>

<!-- knob plugin -->
<script src="<?php echo e(URL::asset('package_assets/libs/jquery-knob/jquery.knob.min.js')); ?>"></script>

<!-- Dashboar init js-->
<script src="<?php echo e(URL::asset('package_assets/js/pages/dashboard.init.js')); ?>"></script>

<!-- App js-->
<script src="<?php echo e(URL::asset('package_assets/js/pages/datatables.init.js')); ?>"></script>

<!-- third party js -->
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net/js/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-buttons/js/buttons.html5.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-buttons/js/buttons.flash.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-buttons/js/buttons.print.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/datatables.net-select/js/dataTables.select.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/pdfmake/build/pdfmake.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/pdfmake/build/vfs_fonts.js')); ?>"></script>
<!-- third party js ends -->

<!-- Plugins js -->
<script src="<?php echo e(URL::asset('package_assets/libs/dropzone/min/dropzone.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/dropify/js/dropify.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('package_assets/libs/tippy.js/tippy.all.min.js')); ?>"></script>
<!-- <script src="assets/libs/tippy.js/tippy.all.min.js"></script> -->

<!-- Init js-->
<script src="<?php echo e(URL::asset('package_assets/js/pages/form-fileuploads.init.js')); ?>"></script>

<!-- Toaster Js -->
<script src="<?php echo e(URL::asset('package_assets/libs/toastr/build/toastr.min.js')); ?>"></script>

<!-- Common Delete And Status Change Js -->
<script src="<?php echo e(URL::asset('admin_panel/Common/common.js')); ?>"></script>

<!-- Validation Js -->
<script src="<?php echo e(URL::asset('package_assets/libs/validation/validate.min.js')); ?>"></script>

<!-- Summernote Js -->
<script src="<?php echo e(URL::asset('package_assets/libs/summernote/summernote.min.js')); ?>"></script>

<!-- Toaster Code -->
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-bottom-right",
    }

    <?php if(Session::has('success')): ?>
    toastr.success("<?php echo e(Session::get('success')); ?>");
    <?php endif; ?>

    <?php if(Session::has('info')): ?>
    toastr.info("<?php echo e(Session::get('info')); ?>");
    <?php endif; ?>

    <?php if(Session::has('warning')): ?>
    toastr.warning("<?php echo e(Session::get('warning')); ?>");
    <?php endif; ?>

    <?php if(Session::has('error')): ?>
    toastr.error("<?php echo e(Session::get('error')); ?>");
    <?php endif; ?>
</script>

<script>
    function success_toast(title = '', message = '') {
        toastr.success(message);
    }

    function error_toast(title = '', message = '') {
        toastr.error(message);
    }
</script>

<?php echo $__env->yieldContent('script'); ?><?php /**PATH C:\xampp\htdocs\Mohit\Practice projects\testing-one\resources\views/Admin/Includes/footer.blade.php ENDPATH**/ ?>