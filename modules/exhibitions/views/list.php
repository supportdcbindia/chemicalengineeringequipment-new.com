<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
    Exhibitions
		<small>Exhibitions listing</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo Redirect::getLink("default", "default", "default"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
		<li class="active">Exhibitions</li>
	</ol>
</section>

<!-- Main content -->
<section class="content">
	<div class="row">
		<div class="col-xs-12">
			<?php Notification::display(); ?>

			<div class="box">
				<div class="box-header">
					<a href="#!" class="btn btn-danger multidelete d-none">Delete</a>
					<a href="<?php echo Redirect::getLink("exhibitions", "back", "add"); ?>" class="btn btn-primary f-right">Add New Exhibitions</a>
				</div>
				<!-- /.box-header -->
				<div class="box-body">
					<form id="frmBolkAction" method="POST">
						<input type="hidden" id="bulk_action" name="a" value="" />
						<div class="card shadow mb-4">
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-bordered" id="exhibitionsList" width="100%" cellspacing="0">
										<thead>
											<tr>
												<th class="sorting_disabled"><input id="check-all" class="chb_delete" type="checkbox" value="1" name="check-all"></th>
												<th>Id</th>
												<th>Exhibition</th>
												<th>Company Name</th>
												<th>First Name</th>
												<th>Last Name</th>
												<th>Address</th>
												<th>City</th>
												<th>State</th>
												<th>Zip</th>
												<th>Country</th>
												<th>Code</th>
												<th>Phone</th>
												<th>Mobile</th>
												<th>Email</th>
												<th>Interested Products</th>
												<th>Message</th>
												<th>Date</th>
												<th class="sorting_disabled">Action</th>
											</tr>
										</thead>
										<tbody></tbody>
									</table>
								</div>
							</div>
						</div>
					</form>
				</div>
				<!-- /.box-body -->
			</div>
			<!-- /.box -->
		</div>
	</div>
</section>

<?php
$requiredJS = array(
	$root_dir . "modules/exhibitions/views/assets/js/exhibitions_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>