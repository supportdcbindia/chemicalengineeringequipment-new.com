<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>

<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
	<?php if (isset($_GET['dxa']) && $_GET['dxa'] == 'profile') {
			echo "Manage Profile";
		} else {
			echo (($objContact_Us_Messages->getId() != "") ? "Update" : "Add") . " Contact Us Messages ";
		} ?>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo Redirect::getLink("default", "default", "default"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
		<li class="active">Contact Us Messages</li>
	</ol>
</section>

<!-- Main content -->
<section class="content">
	<div class="row">
		<div class="col-xs-12">

			<?php Notification::display(); ?>

			<div class="box">
				<div class="box-header"></div>
				<!-- /.box-header -->
				<div class="box-body">
				<?php
					if (isset($_GET['dxa']) && $_GET['dxa'] == 'profile') {
						include("admin-profile.php");
					} else {
						include("form.php");
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>