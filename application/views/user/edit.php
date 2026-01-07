       

        

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
                    <?= $this->session->flashdata('message'); ?>

                    <div class="card mb">
                    <div class="row g-0">
                        <div class="col-md-4 text-center p-3">
                            <img src="<?= base_url('assets/img/undraw_profile_2.svg') ?>" class="img-fluid rounded-circle" style="max-width:150px">
                        </div>
                        <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><?= $user['FirstName'] . ' ' . $user['LastName']; ?></h5>
                            <p class="card-text">NIM: <?= $user['NIM']; ?></p>
                            <p class="card-text">Email: <?= $user['email']; ?></p>
                            <p class="card-text"><small class="text-body-secondary">Member since <?= date('d F Y', $user['date_created']); ?></small></p>

                            <hr>

                            <form method="post" action="" class="user">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" id="email" name="email" value="<?= set_value('email', $user['email']); ?>">
                                    <?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <label for="FirstName">First Name</label>
                                    <input type="text" class="form-control" id="FirstName" name="FirstName" value="<?= set_value('FirstName', $user['FirstName']); ?>">
                                    <?= form_error('FirstName', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <div class="form-group">
                                    <label for="LastName">Last Name</label>
                                    <input type="text" class="form-control" id="LastName" name="LastName" value="<?= set_value('LastName', $user['LastName']); ?>">
                                    <?= form_error('LastName', '<small class="text-danger pl-3">', '</small>'); ?>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                <a href="<?= base_url('user'); ?>" class="btn btn-secondary">Cancel</a>
                            </form>

                        </div>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

