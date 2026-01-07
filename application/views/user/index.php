       

        

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>
                    <div class="card mb-3" style="max-width: 540px;">
                    <div class="row g-0">
                        <div class="col-md">
                        <img src="assets/img/undraw_profile_2.svg" class="card-img"">
                        </div>
                        <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><?= $user['FirstName'] . ' ' . $user['LastName']; ?></h5>
                            <p class="card-text"><?= $user['NIM']; ?></p>
                            <p class="card-text"><?= $user['email']; ?></p>
                            <p class="card-text"><small class="text-body-secondary">Member since <?= date('d F Y', $user['date_created']); ?></small></p>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

