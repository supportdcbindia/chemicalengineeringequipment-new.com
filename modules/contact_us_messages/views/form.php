<div class="frm-container">
	<form method="POST" enctype="multipart/form-data" id="form">

		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Name: * &nbsp;</label>
					<input type="text" name="name" value="<?php echo $objContact_Us_Messages->getName(); ?>" class="form-control" />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Company Name: * &nbsp;</label>
					<input type="text" name="company_name" value="<?php echo $objContact_Us_Messages->getcompany_name(); ?>" class="form-control"  />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Address: * &nbsp;</label>
					<input type="textarea" name="address" value="<?php echo $objContact_Us_Messages->getAddress(); ?>" class="form-control"  />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Contact Number: * &nbsp;</label>
					<input type="textarea" name="contact_number" value="<?php echo $objContact_Us_Messages->getcontact_number(); ?>" class="form-control"  />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Email: * &nbsp;</label>
					<input type="textarea" name="email" value="<?php echo $objContact_Us_Messages->getEmail(); ?>" class="form-control"  />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Subject: * &nbsp;</label>
					<input type="textarea" name="subject" value="<?php echo $objContact_Us_Messages->getSubject(); ?>" class="form-control"  />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Message: * &nbsp;</label>
					<textarea name="message" class="form-control"  ><?php echo $objContact_Us_Messages->getMessage(); ?></textarea>
				</div>
			</div>
		</div>
		<div class="form-group mb-3">
			<input type="submit" value="<?php echo (($objContact_Us_Messages->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
			<a href="<?php echo Redirect::getLink("contact_us_messages", "back", "list"); ?>" class="btn btn-default">Back</a>
		</div>
	</form>
</div>

<script>
	$(document).ready(function() {
		$('#form').validate({
			rules: {
				name: "required",
				email: {
					required: true,
					email: true
				},
				phone: "required",
				company_name: "required",
				contact_number:"required",
				subject: "required",
				address:"required",
				message: "required"
			},
			messages: {
				name: "Please enter Name",
				contact_number: "Please enter Contact Number",
				company_name:"Please enter Company Name",
				subject:"Please enter Subject",
				address:"Please enter Address",
				email:"Please enter Email",
				message: "Please enter Meaasage"

			},
		});
	});
</script>