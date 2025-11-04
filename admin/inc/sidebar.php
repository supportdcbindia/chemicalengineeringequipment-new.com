<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" style=" margin-top: 30px;">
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
            <li class="<?php echo (in_array($dxm, ['adminUser']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("adminUser", "back", "list"); ?>">
                    <i class="fa fa-users"></i> <span>Admins</span>
                </a>
            </li>

            <!-- <li class="<?php echo (in_array($dxm, ['home_sliders']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("home_sliders", "back", "list"); ?>">
                    <i class="fa fa fa-clone"></i> <span>Home Sliders</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['static_blocks']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("static_blocks", "back", "list"); ?>">
                    <i class="fa fa fa-square-o"></i> <span>Static Blocks</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['machines']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("machines", "back", "list"); ?>">
                    <i class="fa fa fa-cab"></i> <span>Machines</span>
                </a>
            </li> -->
            <li class="<?php echo (in_array($dxm, ['latest_news']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("latest_news", "back", "list"); ?>">
                    <i class="fa fa fa-newspaper-o"></i> <span>Blogs</span>
                </a>
            </li>
            <!-- <li class="<?php echo (in_array($dxm, ['testimonials']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("testimonials", "back", "list"); ?>">
                    <i class="fa fa fa-asterisk"></i> <span>Testimonials</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['galleries']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("galleries", "back", "list"); ?>">
                    <i class="fa fa fa-area-chart"></i><span>Galleries</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['gallery_images']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("gallery_images", "back", "list"); ?>">
                    <i class="fa fa fa-camera-retro"></i> <span>Gallery Images</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['media']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("media", "back", "list"); ?>">
                    <i class="fa fa fa-columns"></i> <span>Media</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['product_categories']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("product_categories", "back", "list"); ?>">
                    <i class="fa fa fa-chain"></i><span>Product categories</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['end_products']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("end_products", "back", "list"); ?>">
                    <i class="fa fa fa-database"></i> <span>End products</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['machine_series']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("machine_series", "back", "list"); ?>">
                    <i class="fa fa fa-maxcdn"></i> <span>Machine series</span>
                </a>
            </li>

            <li class="<?php echo (in_array($dxm, ['unit_wise_features']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("unit_wise_features", "back", "list"); ?>">
                    <i class="fa fa fa-empire"></i> <span>Unit wise features</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['products']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("products", "back", "list"); ?>">
                    <i class="fa fa fa-shopping-cart"></i><span>Products</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['careers']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("careers", "back", "list"); ?>">
                    <i class="fa fa fa-android"></i> <span>Careers</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['quote_requests']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("quote_requests", "back", "list"); ?>">
                    <i class="fa fa fa-bitcoin"></i> <span>Quote Requests</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['continents']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("continents", "back", "list"); ?>">
                    <i class="fa fa fa-cube"></i> <span>Continents</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['lom_leads']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("lom_leads", "back", "list"); ?>">
                    <i class="fa fa fa-adjust"></i> <span>Lom Leads</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['lom_represitatives']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("lom_represitatives", "back", "list"); ?>">
                    <i class="fa fa fa-bookmark"></i><span>Lom Representatives</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['countries']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("countries", "back", "list"); ?>">
                    <i class="fa fa fa-heart"></i><span>Countries</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['contact_us_messages']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("contact_us_messages", "back", "list"); ?>">
                    <i class="fa fa fa-copy"></i> <span>Contact Us Messages</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['states']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("states", "back", "list"); ?>">
                    <i class="fa fa fa-codepen"></i><span>States</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['exhibitions']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("exhibitions", "back", "list"); ?>">
                    <i class="fa fa fa-connectdevelop"></i> <span>Exhibitions</span>
                </a>
            </li>

            <li class="<?php echo (in_array($dxm, ['pages']) ? "active" : ""); ?>">
                <a href="<?php echo Redirect::getLink("pages", "back", "list"); ?>">
                    <i class="fa fa-copy"></i></i><span>Pages</span>
                </a>
            </li>
            <li class="<?php echo (in_array($dxm, ['job_posting']) ? "active" : ""); ?>">
                        <a href="<?php echo Redirect::getLink("job_posting", "back", "list"); ?>">
                            <i class="fa fa-adn"></i> <span>Job Posting</span> 
                        </a>
                    </li> -->

            <!-- <li class="treeview">
                <a href="<?php echo SITEURL;?>/#">
                    <i class="fa fa-align-justify"></i> <span>Menu</span>
                    <i class="fa fa-angle-left pull-right"></i>
                </a>
                <ul class="treeview-menu" style="display: none;">
                    <li class="<?php echo (in_array($dxm, ['menu_types']) ? "active" : ""); ?>">
                        <a href="<?php echo Redirect::getLink("menu_types", "back", "list"); ?>">
                            <i class="fa fa-adn"></i> <span>Menu Types</span>
                        </a>
                    </li>
                    <li class="<?php echo (in_array($dxm, ['front_menu']) ? "active" : ""); ?>">
                        <a href="<?php echo Redirect::getLink("front_menu", "back", "list"); ?>">
                            <i class="fa fa-adn"></i> <span>Front Menu</span> 
                        </a>
                    </li>
                    
                </ul>
            </li> -->
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>