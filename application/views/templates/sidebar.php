 <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo base_url('user'); ?>">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-code"></i>
                </div>
                <div class="sidebar-brand-text mx-3">HRMS</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <?php 
                $role_id = $this->session->userdata('role_id');
                $query_menu = "SELECT `menu`.`id`, `nama_menu`
                                FROM `menu` JOIN `user_access_menu`
                                  ON `menu`.`id` = `user_access_menu`.`menu_id`
                               WHERE `user_access_menu`.`role_id` = $role_id
                            ORDER BY `user_access_menu`.`menu_id` ASC
                            ";
                $menu = $this->db->query($query_menu)->result_array();
                
            ?>



            <!-----LOOPING MENU----->
            <?php foreach($menu as $m) : ?>
            <div class="sidebar-heading">
                <?= $m['nama_menu'] ?>
            </div>
            <!-- SUB MENU SESUAI MENU -->
             <?php 
             $menu_id = $m['id'];
                $query_sub_menu = "SELECT *
                                   FROM `user_sub_menu` JOIN `menu`
                                     ON `user_sub_menu`.`menu_id` = `menu`.`id`
                                  WHERE `user_sub_menu`.`menu_id` = $menu_id
                                    AND `user_sub_menu`.`is_active` = 1
                                ";
                $sub_menu = $this->db->query($query_sub_menu)->result_array();
                ?>
                <?php foreach($sub_menu as $sm) : ?>
                    <?php if($title == $sm['title']) : ?>
                        <li class="nav-item active">
                    <?php else : ?>
                    <li class="nav-item">
                    <?php endif; ?>
                        <a class="nav-link" href="<?= base_url($sm['url']); ?>">
                            <i class="<?= $sm['icon']; ?>"></i>
                            <span><?= $sm['title']; ?></span></a>
                        </li>
            <?php endforeach; ?> 
            
            <!-- Divider -->
            <hr class="sidebar-divider">
            
            <?php endforeach; ?>    


            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('auth/logout'); ?>">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
            </li>

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->