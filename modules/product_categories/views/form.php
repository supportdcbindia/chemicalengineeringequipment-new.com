<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Name: * &nbsp;</label>
					<input type="test" name="name" value="<?php echo $objProduct_categories->getName(); ?>" class="form-control"  />
				</div>
			</div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Sort Order: * &nbsp;</label>
                    <input type="number" name="sortorder" value="<?php echo $objProduct_categories->getSortorder(); ?>" class="form-control"  />
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objProduct_categories->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("product_categories", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                name: "required",
                sortorder: "required"
            },
            messages: {
                // image:"Please selected Image",
                name: "Please enter Name",
                sortorder: "Please enter Sort Order"
            },
        });
    });
</script>