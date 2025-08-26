<script src="<?php echo e(URL::asset('assets/js/jquery.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/common.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/fontawesome.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/dataTables.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/dataTables.bootstrap.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/dropify.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/jquery-textarea.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/toastr.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/select2.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/quill.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/validate.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('assets/js/sweetalert.min.js')); ?>"></script>
<script>
    $('.dropify').dropify();
    $(".textarea").jqte();
</script>

<script>
    const textMaxLength = parseInt(<?php echo json_encode(config('constant.validation.text.maxlength'), 15, 512) ?>, 10);
    const textMaxLengthMessage = <?php echo json_encode(config('constant.validation.text.maxlength_message'), 15, 512) ?>;
    const textRegex = <?php echo json_encode(config('constant.validation.text.regex'), 15, 512) ?>;
    const textRegexMessage = <?php echo json_encode(config('constant.validation.text.regex_message'), 15, 512) ?>;
    const textareaMaxLength = parseInt(<?php echo json_encode(config('constant.validation.textarea.maxlength'), 15, 512) ?>, 10);
    const textareaMaxLengthMessage = <?php echo json_encode(config('constant.validation.textarea.maxlength_message'), 15, 512) ?>;
    const addressMaxLength = parseInt(<?php echo json_encode(config('constant.validation.address.maxlength'), 15, 512) ?>, 10);
    const addressMaxLengthMessage = <?php echo json_encode(config('constant.validation.address.maxlength_message'), 15, 512) ?>;
    const phoneMinLength = parseInt(<?php echo json_encode(config('constant.validation.phone.minlength'), 15, 512) ?>, 10);
    const phoneMinLengthMessage = <?php echo json_encode(config('constant.validation.phone.minlength_message'), 15, 512) ?>;
    const phoneMaxLength = parseInt(<?php echo json_encode(config('constant.validation.phone.maxlength'), 15, 512) ?>, 10);
    const phoneMaxLengthMessage = <?php echo json_encode(config('constant.validation.phone.maxlength_message'), 15, 512) ?>;
    const emailMaxLength = parseInt(<?php echo json_encode(config('constant.validation.email.maxlength'), 15, 512) ?>, 10);
    const emailMaxLengthMessage = <?php echo json_encode(config('constant.validation.email.maxlength_message'), 15, 512) ?>;
    const emailRegex = <?php echo json_encode(config('constant.validation.email.regex'), 15, 512) ?>;
    const emailRegex_message = <?php echo json_encode(config('constant.validation.email.regex_message'), 15, 512) ?>;
    const passwordMinLength = parseInt(<?php echo json_encode(config('constant.validation.password.minlength'), 15, 512) ?>, 10);
    const passwordMinLengthMessage = <?php echo json_encode(config('constant.validation.password.minlength_message'), 15, 512) ?>;
    const passwordMaxLength = parseInt(<?php echo json_encode(config('constant.validation.password.maxlength'), 15, 512) ?>, 10);
    const passwordMaxLengthMessage = <?php echo json_encode(config('constant.validation.password.maxlength_message'), 15, 512) ?>;
    const imageMaxsize = parseInt(<?php echo json_encode(config('constant.validation.image.maxsize'), 15, 512) ?>, 10);
    const imageMaxsizeMessage = <?php echo json_encode(config('constant.validation.image.maxsize_message'), 15, 512) ?>;
    const imageAllowedType = <?php echo json_encode(config('constant.validation.image.allowedtype'), 15, 512) ?>;
    const imageAllowedTypeMessage = <?php echo json_encode(config('constant.validation.image.allowedtype_message'), 15, 512) ?>;
    const videoMaxsize = parseInt(<?php echo json_encode(config('constant.validation.video.maxsize'), 15, 512) ?>, 10);
    const videoMaxsizeMessage = <?php echo json_encode(config('constant.validation.video.maxsize_message'), 15, 512) ?>;
    const videoAllowedType = <?php echo json_encode(config('constant.validation.video.allowedtype'), 15, 512) ?>;
    const videoAllowedTypeFrontend = <?php echo json_encode(config('constant.validation.video.allowedtypefrontend'), 15, 512) ?>;
    const videoAllowedTypeMessage = <?php echo json_encode(config('constant.validation.video.allowedtype_message'), 15, 512) ?>;

    function VideoValidator(file){
        if (file.size > videoMaxsize*1024) {
            return videoMaxsizeMessage
        }
        if (!videoAllowedTypeFrontend.includes(file.type)) {
            return videoAllowedTypeMessage;
        }
        return null;
    }

    $.validator.addMethod("checkFileType", function(value, element) {
        if (element.files.length > 0) {
            var fileType = element.files[0].type;
            return imageAllowedType.includes(fileType);
        }
        return true;
    }, imageAllowedTypeMessage);

    $.validator.addMethod("checkImageSize", function(value, element) {
        if (element.files.length > 0) {
            var fileSize = element.files[0].size;
            return fileSize <= imageMaxsize;
        }
        return true;
    }, imageMaxsizeMessage);

    $.validator.addMethod("regex", function(value, element) {
        var re = new RegExp(emailRegex.replace(/^\/|\/$/g, ""));
        return this.optional(element) || re.test(value);
    }, emailRegex_message);
    
    $.validator.addMethod("text_regex", function(value, element) {
        var re = new RegExp(textRegex.replace(/^\/|\/$/g, ""));
        return this.optional(element) || re.test(value);
    }, textRegexMessage);
</script>

<script>
    var element = document.getElementById('editor-container')
    if(element != null){
        var quill = new Quill(element, {
            theme: 'snow',
            placeholder: 'Write your content here ...',
        });
    }
</script>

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

    function success_toast(title = '', message = '') {
        toastr.success(message);
    }

    function error_toast(title = '', message = '') {
        toastr.error(message);
    }
</script>
<?php echo $__env->yieldContent('script'); ?><?php /**PATH /Users/mohit/Projects/My Project/Roulette-casino/resources/views/Admin/Includes/scripter.blade.php ENDPATH**/ ?>