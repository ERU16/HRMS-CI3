<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard'); ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="sidebar-brand-text mx-3">HRMS</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="<?= base_url('dashboard'); ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Employee -->
    <div class="sidebar-heading">
        Employee
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('employee/profile'); ?>">
            <i class="fas fa-fw fa-user"></i>
            <span>Edit Profile</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Attendance</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-plane-departure"></i>
            <span>Leave</span>
        </a>
    </li>


    <!-- Admin Only -->
    <?php if ($this->session->userdata('role') === 'admin'): ?>
    <div class="sidebar-heading">
        Administration
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('employee'); ?>">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Employees</span>
        </a>
    </li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Logout -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout'); ?>">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

</ul>
<!-- End Sidebar -->


