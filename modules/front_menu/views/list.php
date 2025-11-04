<?php
$requiredCSS = array(
	$root_dir . "modules/front_menu/views/assets/css/nestable.css"
); ?>
<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>

<!-- Content Header (Page header) -->
<section class="content-header">
	<h1>
		Menus
		<small>Editor</small>
	</h1>
	<ol class="breadcrumb">
		<li><a href="<?php echo Redirect::getLink("default", "default", "default"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
		<li class="active"></li>
	</ol>
</section>
<!-- Main content -->
<section class="content">
	<div class="notification">
	</div>

	<div class="box box-success menus">
		<!--<div class="box-header"></div>-->
		<div class="box-body">
			<div class="row">
				<div class="col-md-4 col-lg-4">
					<form method="POST" id="menu-custom-form">
						<input type="hidden" name="type" value="custom">
						<div class="form-group">
							<label for="url" style="font-weight:normal;">URL</label>
							<input class="form-control valid" placeholder="http://" name="url" type="text">
						</div>
						<div class="form-group">
							<label for="name" style="font-weight:normal;">Label</label>
							<input class="form-control" placeholder="Label" name="name" type="text">
						</div>

						<div class="form-group">
							<label for="change-menu-type" style="font-weight:normal;">Modules</label>
							<select name="menu_type" class="form-control" data-placeholder="Select menu type" rel="select2" id="change-menu-type">
								<option value="0">None</option>
								<?php MenuTreerender(0, '', 1); ?>
							</select>
						</div>

						<input type="hidden" name="menu_type_id" class="btn btn-primary pull-right mr10" value="1">
						<button type="submit" id="add_to_menu" class="btn btn-primary pull-right mr10" value="Add to menu">Add to menu</button>
					</form>
				</div>
				<div class="col-md-4 col-lg-4">
					<div class="dd">
						<?php
						echo MenuTreeListrender(0, 1);
						?>
					</div>
				</div>
				<div class="col-md-4 col-lg-4">
					<div class="form-group">
						<label for="menu_role">Menu Type * :</label>
						<select class="form-control" data-placeholder="Select menu type" name="menu_type_id" id="menu_role">
							<?php foreach ($Menu_typesList as $menutypes) { ?>
								<option value="<?php echo $menutypes['id']; ?>"><?php echo $menutypes['name']; ?></option>
							<?php } ?>
						</select>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<div class="modal fade" id="EditModal" role="dialog" aria-labelledby="myModalLabel">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				<h4 class="modal-title" id="myModalLabel">Edit Menu Item</h4>
			</div>
			<form id="menu-edit-form">
				<div class="modal-body">
					<div class="box-body">
						<input type="hidden" name="menu_id">
						<div class="form-group">
							<label for="url" style="font-weight:normal;">URL</label>
							<input class="form-control" placeholder="http://" name="url" type="text">
						</div>
						<div class="form-group">
							<label for="name" style="font-weight:normal;">Label</label>
							<input class="form-control" placeholder="Label" name="name" type="text">
						</div>
						
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-success">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Nestable/2012-10-15/jquery.nestable.min.js"></script>
<script>
	// $("[name=menu_type]").on('change', function() {
	// 	var selectedValue = $(this).find(":selected").text();
	// });
</script>

<?php
$requiredJS = array(
	$root_dir . "modules/front_menu/views/assets/js/front_menu_list.js"
);

include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>