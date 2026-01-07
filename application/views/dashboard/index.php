<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <small class="text-muted">Welcome, <?= $user['username']; ?></small>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="row">
                <?php if ($user['role'] === 'employee'): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Monthly attendance</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($attendance_count) ? $attendance_count : '0'; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Leave Requests</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">3</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Payroll This Month</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp 120.000.000</div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="col-6 col-lg-3 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Employees</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">25</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Attendance Today</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">20</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Leave Requests</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">3</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3 mb-4">
                        <div class="card border-left-danger shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Payroll This Month</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp 120.000.000</div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($user['role'] === 'employee'): ?>

    <div class="text-center my-4">
    <?php if (!empty($attendance_today) && !empty($attendance_today['check_in'])): ?>
        <p class="text-muted">Checked in at: <strong><?= isset($attendance_today['check_in_wib']) ? $attendance_today['check_in_wib'] : $attendance_today['check_in'] . ' WIB' ?></strong></p>
    <?php endif; ?>
    <?php if (!empty($attendance_today) && !empty($attendance_today['check_out'])): ?>
        <p class="text-muted">Checked out at: <strong><?= isset($attendance_today['check_out_wib']) ? $attendance_today['check_out_wib'] : $attendance_today['check_out'] . ' WIB' ?></strong></p>
    <?php endif; ?>
    <?php if (empty($attendance_today)): ?>
        <!-- BELUM CHECK IN -->
        <form action="<?= base_url('attendance/check_in'); ?>" method="post" class="d-inline-block">
            <button class="btn btn-success btn-lg">Check In</button>
        </form>

    <?php elseif (!empty($attendance_today) && $attendance_today['check_out'] === NULL): ?>
        <!-- SUDAH CHECK IN, BELUM CHECK OUT -->
        <form action="<?= base_url('attendance/check_out'); ?>" method="post" class="d-inline-block">
            <button class="btn btn-danger btn-lg">Check Out</button>
        </form>

    <?php else: ?>
        <!-- SUDAH CHECK OUT -->
        <div class="d-inline-block">
            <button class="btn btn-secondary btn-lg" disabled>
                Attendance Completed
            </button>
        </div>
    <?php endif; ?>
    </div>


            <?php else: ?>
                <!-- For admin/HR show employee overview table -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Employee Overview</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Department</th>
                                        <th>Position</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?= $user['full_name'] ?></td>
                                        <td><?= $user['department'] ?></td>
                                        <td><?= $user['position'] ?></td>
                                        <td><span class="badge badge-success"><?= $user['status'] ?></span></td>
                                    </tr>
                                    <tr>
                                        <td>Jane Smith</td>
                                        <td>HR</td>
                                        <td>HR Manager</td>
                                        <td><span class="badge badge-success">Active</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <div class="col-lg-4">
            <!-- Right column: quick actions / profile -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body text-center">
                    <img src="<?= base_url('assets/img/undraw_profile_2.svg'); ?>" alt="profile" class="img-fluid mb-3" style="max-width:120px">
                    <h5 class="mb-0"><?= htmlspecialchars($user['username']); ?></h5>
                    <p class="text-muted small mb-2"><?= $user['role']; ?></p>
                    <a href="<?= base_url('profile'); ?>" class="btn btn-outline-primary btn-sm">View Profile</a>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="font-weight-bold">Quick Actions</h6>
                    <div class="list-group list-group-flush">
                        <a href="<?= base_url('attendance'); ?>" class="list-group-item list-group-item-action">Attendance</a>
                        <a href="<?= base_url('leave'); ?>" class="list-group-item list-group-item-action">Leave Requests</a>
                        <a href="<?= base_url('payroll'); ?>" class="list-group-item list-group-item-action">Payroll</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
