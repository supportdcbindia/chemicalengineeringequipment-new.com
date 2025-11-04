<div class="frm-container">
	<form method="POST" enctype="multipart/form-data" id="form">

		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Name: * &nbsp;</label>
					<input type="text" name="name" value="<?php echo $objQuote_requests->getName(); ?>" class="form-control"  />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Email: * &nbsp;</label>
					<input type="text" name="email" value="<?php echo $objQuote_requests->getEmail(); ?>" class="form-control"  />
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Phone: * &nbsp;</label>
					<input type="number" name="phone" value="<?php echo $objQuote_requests->getPhone(); ?>" class="form-control" />
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Meassage: * &nbsp;</label>
					<textarea type="textarea" name="message" class="form-control"  ><?php echo $objQuote_requests->getMessage(); ?></textarea>
				</div>
			</div>
		</div>

		<div class="form-group mb-3">
			<input type="submit" value="<?php echo (($objQuote_requests->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
			<a href="<?php echo Redirect::getLink("quote_requests", "back", "list"); ?>" class="btn btn-default">Back</a>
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
				message: "required"
			},
			messages: {
				name: "Please Enter Name",
				phone: "Please Enter Phone Number",
				message: "Please Enter Meaasage",
				email: "Please Enter Email"

			},
		});
	});
</script>