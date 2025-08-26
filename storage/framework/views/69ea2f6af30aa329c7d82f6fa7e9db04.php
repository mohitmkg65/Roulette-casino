<style>
    #sidebar-menu #side-menu li a {
        display: flex !important;
    }

    #sidebar-menu>ul>li>a i {
        line-height: unset;
    }
</style>

<div class="navbar-custom">
    <ul class="list-unstyled topnav-menu float-end mb-0">

        <li class="dropdown notification-list topbar-dropdown">
            <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="<?php echo e(!empty(Auth::guard('admin')->user()->user_profile_image_path) && Storage::exists(Auth::guard('admin')->user()->user_profile_image_path) ? url('/').Storage::url(Auth::guard('admin')->user()->user_profile_image_path) : URL::asset('package_assets/images/default-images/profile-image.png')); ?>" alt="user-image" class="rounded-circle">
                <span class="pro-user-name ms-1"> <?php echo e(!empty(Auth::guard('admin')->user()->user_name) ? Auth::guard('admin')->user()->user_name : ''); ?> <i class="mdi mdi-chevron-down"></i></span>
            </a>
            <div class="dropdown-menu dropdown-menu-end profile-dropdown ">
                <div class="dropdown-header noti-title">
                    <h6 class="text-overflow m-0">Welcome <?php echo e(!empty(Auth::guard('admin')->user()->user_name) ? Auth::guard('admin')->user()->user_name : ''); ?>!</h6>
                    <div class="text-center mt-1" style="background-color: #f3f9ff;"><span><?php echo e(Auth::guard('admin')->user()->isSystemUser ? App\Helpers\Helpers\Helper::getRoleName() : "Admin"); ?></span></div>
                </div>

                <a href="Javascript:;" class="dropdown-item notify-item">
                    <i class="fe-user"></i>
                    <span>My Account</span>
                </a>

                

                <div class="dropdown-divider"></div>

                <a href="<?php echo e(url('admin/logout')); ?>" class="dropdown-item notify-item">
                    <i class="fe-log-out"></i>
                    <span>Logout</span>
                </a>

            </div>
        </li>
    </ul>

    <div class="logo-box">
        <a href="<?php echo e(url('/admin/dashboard')); ?>" class="logo logo-light text-center">
            <span class="logo-sm">
                <img src="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) : URL::asset('package_assets/images/construction_inventory_old.png')); ?>" alt="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name : ''); ?>" height="22">
            </span>
            <span class="logo-lg">
                <img src="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) : URL::asset('package_assets/images/construction_inventory_old.png')); ?>" alt="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name : ''); ?>" height="16">
            </span>
        </a>
        <a href="<?php echo e(url('/admin/dashboard')); ?>" class="logo logo-dark text-center">
            <span class="logo-sm">
                <img src="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_path) : URL::asset('package_assets/images/construction_inventory_old.png')); ?>" alt="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->mini_logo_image_name : ''); ?>" height="22">
            </span>
            <span class="logo-lg text-dark fs-4">
                <img src="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) && Storage::exists(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) ? url('/').Storage::url(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_path) : URL::asset('package_assets/images/construction_inventory_old.png')); ?>" alt="<?php echo e(!empty(App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name) ? App\Helpers\Helpers\Helper::getVisualImages()->logo_image_name : ''); ?>" height="35">
            </span>
        </a>
    </div>

    <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">
        <li>
            <button class="button-menu-mobile disable-btn waves-effect">
                <i class="fe-menu"></i>
            </button>
        </li>
    </ul>

</div>
<!-- end Topbar -->

<!-- ========== Left Sidebar Start ========== -->
<!-- <?php echo e(dd(Auth::guard('admin')->user()->admin)); ?> -->
<?php
$role_id = Auth::guard('admin')->user()->admin->roleId;
$RolesPrivileges = App\Models\RolePrivilege::where('status', 'active')->where('id', $role_id)->select('privileges')->first();
?>
<div class="left-side-menu">
    <div class="h-100" data-simplebar>
        <div id="sidebar-menu">
            <ul id="side-menu">
                <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'dashboard_view')): ?>
                <li>
                    <a href="<?php echo e(url('/admin/dashboard')); ?>">
                        <i class="mdi mdi-view-dashboard-outline"></i>
                        <span> Dashboard </span>
                    </a>
                </li>
                <?php endif; ?>
                <li class="master">
                    <a href="#master" data-bs-toggle="collapse">
                        <i class="mdi mdi-chart-pie"></i>
                        <span> Master</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="master">
                        <ul class="nav-second-level">
                            <li class="service-list">
                                <a href="<?php echo e(url('admin/category')); ?>">
                                    <span> Category </span>
                                </a>
                            </li>
                           
                            
                        </ul>
                    </div>

                </li>
                <li class="Blog">
                    <a href="<?php echo e(url('admin/blogs')); ?>" class="d-flex">
                        <i class="mdi mdi-file-document-edit"></i>
                        <span> Blogs </span>
                    </a>
                </li>

                <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'training_view')): ?>
                <li class="training">
                    <a href="<?php echo e(url('admin/contact')); ?>">
                        <i class="mdi mdi-contacts"></i>
                        <span>Contact</span>
                    </a>
                </li>
                <?php endif; ?>

                <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'system_users_view')): ?>
                <li class="system-user">
                    <a href="#system-user" data-bs-toggle="collapse">
                        <i class="mdi mdi-account-circle"></i>
                        <span> System Users</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="system-user">
                        <ul class="nav-second-level">
                            <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'user_view')): ?>
                            <li class="system-user-list">
                                <a href="<?php echo e(url('admin/system-user')); ?>">
                                    <span> System Users </span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'role_privileges_view')): ?>
                            <li class="role-privileges">
                                <a href="<?php echo e(url('/admin/roles-privileges')); ?>">
                                    <span> Role Privileges </span>
                                </a>
                            </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>
                <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'settings_view')): ?>
                <li class="setting">
                    <a href="#setting" data-bs-toggle="collapse">
                        <i class="mdi mdi-chart-pie"></i>
                        <span> Settings </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="setting">
                        <ul class="nav-second-level">
                            <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'general_setting_view')): ?>
                            <li class="general-setting">
                                <a href="<?php echo e(url('/admin/general-setting')); ?>">
                                    <span> General Settings</span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(!empty($RolesPrivileges) && str_contains($RolesPrivileges, 'visual_setting_view')): ?>
                            <li class="visual-setting">
                                <a href="<?php echo e(url('/admin/visual-setting')); ?>">
                                    <span> Visual Settings</span>
                                </a>
                            </li>
                            <?php endif; ?>
                            <li class="change-password">
                                <a href="<?php echo e(url('/admin/change-password')); ?>">
                                    <span> Change Password</span>
                                </a>
                            </li>
                            <li class="logout">
                                <a href="<?php echo e(url('admin/logout')); ?>">
                                    <span> Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\Mohit\Practice projects\testing-one\resources\views/Admin/Includes/navbar.blade.php ENDPATH**/ ?>