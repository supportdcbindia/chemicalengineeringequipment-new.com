<header class="main-header">
    <!-- Logo -->
    <a href="<?php echo Redirect::getLink("default", "default", "default"); ?>" class="logo">
       <img src="<?php echo $root_dir . BFNAME; ?>/img/footer.webp" style="max-width: 160px;">
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                <!-- User Account: style can be found in dropdown.less -->
                <li class="dropdown user user-menu">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <img src="<?php echo $root_dir; ?>dist/img/avatar.png" class="user-image" alt="User Image">
                        <span class="hidden-xs"><?php echo $_SESSION['admin_user']['userFirstName'] . ' ' . $_SESSION['admin_user']['userLastName']; ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- User image -->
                        <li class="user-header">
                            <img src="<?php echo $root_dir; ?>dist/img/avatar.png" class="img-circle" alt="User Image">

                            <p>
                                <?php echo $_SESSION['admin_user']['userFirstName'] . ' ' . $_SESSION['admin_user']['userLastName']; ?>
                            </p>
                        </li>
                        <!-- Menu Body -->
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-left">
                                <a href="<?php echo Redirect::getLink("adminUser", "back", "profile"); ?>" class="btn btn-default btn-flat">Profile</a>
                            </div>
                            <div class="pull-right">
                                <a href="logout.php" class="btn btn-default btn-flat">Logout</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>