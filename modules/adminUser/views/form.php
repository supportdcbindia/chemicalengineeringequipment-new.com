<div class="frm-container">

	<form method="POST" enctype="multipart/form-data">

		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">First Name: * &nbsp;</label>
					<input type="text" name="firstName" value="<?php echo $objAdminUser->getFirstName(); ?>" class="form-control" maxlength="200"/>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Last Name: * &nbsp;</label>
					<input type="text" name="lastName" value="<?php echo $objAdminUser->getLastName(); ?>" class="form-control" maxlength="200"/>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Email: * &nbsp;</label>
					<input type="text" name="email" value="<?php echo $objAdminUser->getEmail(); ?>" class="form-control" maxlength="200"/>
				</div>
			</div>
		</div>
		

		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Password: * &nbsp;</label>
					<input type="password" name="password" value="" class="form-control" maxlength="100"/>
				</div>
			</div>
			<div class="col-md-4">	
				<div class="form-group mb-3">
					<label class="form-label">Confirm Password: * &nbsp;</label>
					<input type="password" name="conf_password" value="" class="form-control" maxlength="100"/>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Status: &nbsp; &nbsp;</label>
					<select name="status" class="form-control form-select">
						<option value="1" <?php if(1 == $objAdminUser->getStatus()){echo "selected";}?>>Active</option>
						<option value="0" <?php if(0 == $objAdminUser->getStatus()){echo "selected";}?>>Inactive</option>
					</select>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Role: * &nbsp;</label>
					<select class="form-control" data-placeholder="Select user type" name="role" id="role">
						<option value="0" <?php if(0 == $objAdminUser->getRole()){echo "selected";}?>>Admin</option>
						<option value="1" <?php if(1 == $objAdminUser->getRole()){echo "selected";}?>>HR</option>
					</select>
				</div>
			</div>
		</div>

		<div class="form-group mb-3">
			<input type="submit" value="<?php echo (($objAdminUser->getId()!="") ? "Update" : "Add" ); ?>" class="btn btn-primary">
			<?php if($dxa!="profile"){ ?>		
				<a href="<?php echo Redirect::getLink("adminUser","back","list"); ?>" class="btn btn-default">Back</a>
			<?php } ?>
		</div>
			

	</form>
</div>