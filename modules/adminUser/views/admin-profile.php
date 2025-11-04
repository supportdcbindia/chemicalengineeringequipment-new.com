<div class="frm-container">

	<form method="POST" enctype="multipart/form-data">
		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">First Name: * &nbsp;</label>
					<input type="text" name="firstName" value="<?php echo $objAdminUser->getFirstName(); ?>" class="form-control" />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Last Name: * &nbsp;</label>

					<input type="text" name="lastName" value="<?php echo $objAdminUser->getLastName(); ?>" class="form-control" />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Email: * &nbsp;</label>

					<input type="text" name="email" value="<?php echo $objAdminUser->getEmail(); ?>" class="form-control" disabled />
				</div>
			</div>
		</div>


		<div class="row">
			<div class="col-md-6">
				<div class="form-group mb-3">
					<label class="form-label">Password: * &nbsp;</label>

					<input type="password" name="password" value="" class="form-control" />
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group mb-3">
					<label class="form-label">Confirm Password: * &nbsp;</label>
					<input type="password" name="conf_password" value="" class="form-control" />
				</div>
			</div>
		</div>

		<div class="form-group mb-3">
			<label class="form-label"></label>
			<input type="submit" value="<?php echo (($objAdminUser->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
			<input type="button" value="Back" class="btn" onclick="history.back();">
		</div>

	</form>
</div>