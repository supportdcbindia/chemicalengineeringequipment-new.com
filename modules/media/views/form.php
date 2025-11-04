<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objMedia->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/media/image/<?php echo $objMedia->getImage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objMedia->getImage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Popup Image:*</label>
                    <input type="file" name="popup_image" class="form-control" accept="image/*" />
                    <?php if ($objMedia->getPopup_image()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/media/popup_image/<?php echo $objMedia->getPopup_image(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="popup_image" class="form-control" value="<?php echo $objMedia->getPopup_image(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Date: * &nbsp;</label>
                    <input type="text" name="date" value="<?php echo $objMedia->getDate(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Title: * &nbsp;</label>
                    <input type="text" name="title" value="<?php echo $objMedia->getTitle(); ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Short Description: * &nbsp;</label>
                    <textarea type="textarea" name="short_desc" class="form-control" ><?php echo $objMedia->getShort_desc(); ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Publish By: * &nbsp;</label>
                    <input type="text" name="publish_buy" value="<?php echo $objMedia->getPublish_buy(); ?>" class="form-control"  />
                </div>
            </div>
        </div>
</div>
<div class="row">
    <div class="col-md-4">
        <div class="form-group mb-3">
            <label class="form-label">Real Date: * &nbsp;</label>
            <input type="date" name="realdate" value="<?php echo $objMedia->getRealdate(); ?>" class="form-control"  />
        </div>
    </div>
</div>
<div class="form-group mb-3">
    <input type="submit" value="<?php echo (($objMedia->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
    <a href="<?php echo Redirect::getLink("media", "back", "list"); ?>" class="btn btn-default">Back</a>
</div>
</form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                
                title: "required",
                short_desc: "required",
                publish_buy: "required",
                date: "required",
                realdate:"required"
            },
            messages: {
                
                short_desc:"Please enter Short Description",
                title: "Please enter Title",
                publish_buy: "Please enter Publish By",
                date: "Please enter Date",
                realdate:"Please enter Realdate"

            },
        });
    });
</script>