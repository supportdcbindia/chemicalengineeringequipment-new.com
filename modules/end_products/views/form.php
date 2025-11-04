<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objEnd_products->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/end_products/image/<?php echo $objEnd_products->getImage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objEnd_products->getImage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name: * &nbsp;</label>
                    <input type="text" name="name" value="<?php echo $objEnd_products->getName(); ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Sort Order: * &nbsp;</label>
                    <input type="number" name="sortorder" value="<?php echo $objEnd_products->getSortorder(); ?>" class="form-control"  />
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objEnd_products->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("end_products", "back", "list"); ?>" class="btn btn-default">Back</a>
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