<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name: * &nbsp;</label>
                    <input type="text" name="name" value="<?php echo $objUnit_wise_features->getName(); ?>" class="form-control" maxlength="200" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Description: * &nbsp;</label>
                    <textarea type="textarea" name="description" class="form-control"><?php echo $objUnit_wise_features->getDescription(); ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objUnit_wise_features->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/unit_wise_features/image/<?php echo $objUnit_wise_features->getImage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objUnit_wise_features->getImage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Pop Image:*</label>
                    <input type="file" name="popimage" class="form-control" accept="image/*" />
                    <?php if ($objUnit_wise_features->getPopimage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/unit_wise_features/popimage/<?php echo $objUnit_wise_features->getPopimage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="popimage" class="form-control" value="<?php echo $objUnit_wise_features->getPopimage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objUnit_wise_features->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("unit_wise_features", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                name: "required",
                description: "required"
            },
            messages: {
                name: "Please enter Name",
                description: "Please enter Description"
            },
        });
    });
</script>