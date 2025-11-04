<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Title: * &nbsp;</label>
                    <input type="text" name="title" value="<?php echo $objMachines->getTitle(); ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Small Description: * &nbsp;</label>
                    <textarea type="textarea" name="small_description" class="form-control" ><?php echo $objMachines->getSmall_description(); ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Description: * &nbsp;</label>
                    <textarea type="textarea" name="description" class="form-control" ><?php echo $objMachines->getDescription(); ?></textarea>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objMachines->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/machines/image/<?php echo $objMachines->getImage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objMachines->getImage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">URL: * &nbsp;</label>
                    <input type="text" name="url" value="<?php echo $objMachines->getUrl(); ?>" class="form-control"  />
                </div>
            </div>
        </div>
</div>
<div class="form-group mb-3">
    <input type="submit" value="<?php echo (($objMachines->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
    <a href="<?php echo Redirect::getLink("machines", "back", "list"); ?>" class="btn btn-default">Back</a>
</div>
</form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                // image:"required",
                title: "required",
                small_description: "required",
                description: "required",
                url:"required"
            },
            messages: {
                // image:"Please selected Image",
                description: "Please enter small Description",
                title: "Please enter Title",
                small_description: "Please enter Description",
                url:"Please enter Url"

            },
        });
    });
</script>