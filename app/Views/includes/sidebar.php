<?php $user = auth()->user(); ?>
<div class="sidebar bg-dark text-white" style="width:250px; min-height:100vh;">

    <h3 class="text-center py-3 border-bottom">
        Admin Panel
    </h3>

    <!-- Dashboard -->
    <a href="<?= site_url('dashboard') ?>"
       class="d-block text-white text-decoration-none p-3">
        🏠 Dashboard
    </a>

    <?php if ($user && $user->inGroup('superadmin', 'admin')) : ?>

        <!-- Employees -->
        <a href="<?= site_url('employees') ?>"
           class="d-block text-white text-decoration-none p-3">
            👥 Employees
        </a>

        <!-- User Management -->
        <a class="d-block text-white text-decoration-none p-3"
           data-bs-toggle="collapse"
           href="#userManagement">
            👤 User Management
        </a>

        <div class="collapse" id="userManagement">

            <a href="<?= site_url('users') ?>"
               class="d-block text-white text-decoration-none ps-5 py-2">
                Users
            </a>

            <a href="<?= site_url('roles') ?>"
               class="d-block text-white text-decoration-none ps-5 py-2">
                Roles
            </a>

            <a href="<?= site_url('permissions') ?>"
               class="d-block text-white text-decoration-none ps-5 py-2">
                Permissions
            </a>

            <a href="<?= site_url('user-activation') ?>"
               class="d-block text-white text-decoration-none ps-5 py-2">
                User Activation
            </a>

            <a href="<?= site_url('password-reset') ?>"
               class="d-block text-white text-decoration-none ps-5 py-2">
                Password Reset
            </a>

        </div>

    <?php endif; ?>

    <!-- Account -->
    <a class="d-block text-white text-decoration-none p-3"
       data-bs-toggle="collapse"
       href="#accountMenu">
        ⚙️ Account
    </a>

    <div class="collapse" id="accountMenu">

        <a href="<?= site_url('profile') ?>"
           class="d-block text-white text-decoration-none ps-5 py-2">
            My Profile
        </a>

        <a href="<?= site_url('change-password') ?>"
           class="d-block text-white text-decoration-none ps-5 py-2">
            Change Password
        </a>

    </div>

    <!-- Logout -->
    <a href="<?= site_url('logout') ?>"
       class="d-block text-white text-decoration-none p-3">
        🚪 Logout
    </a>

</div>