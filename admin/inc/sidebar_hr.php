<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel">
            <div class="pull-left image">
                <img src="<?php echo $root_dir; ?>dist/img/avatar.png" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
                <p><?php echo $_SESSION['admin_user']['userFirstName'] . ' ' . $_SESSION['admin_user']['userLastName']; ?></p>
                <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
            </div>
        </div>

        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN NAVIGATION</li>
            <li class="<?php echo (in_array($dxm, ['default']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("default", "default", "default"); ?>">
                    <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['careers']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("careers", "back", "list"); ?>">
                    <i class="fa fa fa-android"></i> <span>Careers</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['job_posting']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("job_posting", "back", "list"); ?>">
                    <i class="fa fa-briefcase" aria-hidden="true"></i> <span>Job Posting</span>
                </a>
            </li>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>