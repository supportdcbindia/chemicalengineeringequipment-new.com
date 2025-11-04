<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objHome_sliders->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/home_sliders/image/<?php echo $objHome_sliders->getImage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objHome_sliders->getImage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
           
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Status:* &nbsp; &nbsp;</label>
                    <select name="status" class="form-control form-select">
                        <option value="1" <?php if (1 == $objHome_sliders->getStatus()) {
                                                echo "selected";
                                            } ?>>Active</option>
                        <option value="0" <?php if (0 == $objHome_sliders->getStatus()) {
                                                echo "selected";
                                            } ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Order No: * &nbsp;</label>
                    <input type="number" name="order_no" value="<?php echo $objHome_sliders->getOrder_no(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            
            <div class="col-md-12">
                <div class="form-group mb-3">
                    <label class="form-label">Html: * &nbsp;</label>
                    <textarea type="textarea" name="html" class="form-control homslid"><?php echo $objHome_sliders->getHtml(); ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objHome_sliders->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("home_sliders", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                // image:"required",
                html: "required",
                order_no: "required",
                status: "required"
            },
            messages: {
                // image:"Please selected Image",
                status: "Please enter Status",
                html: "Please enter Html",
                order_no: "Please enter Order No"

            },
        });
    });
</script>