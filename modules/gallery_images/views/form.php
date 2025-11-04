<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <label>Galleries</label>
                <select name="gallery_id" class="form-control form-select">
                    <option disabled selected>Select Galleries</option>
                    <?php
                    $objGalleries = Factory::getGalleries();
                    $galleriesList = $objGalleries->getGalleriesList();

                    ?>
                    <?php foreach ($galleriesList as $galleries) { ?>

                        <option value="<?php echo $galleries['id'];  ?>" <?php echo ($galleries['id'] ==  $objGallery_images->getGallery_id() ? 'selected' : '') ?>>
                            <?php echo $galleries['title'];  ?>

                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objGallery_images->getImage()) { 
                    ?>
                    <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                        <img src="../upload/gallery/image/<?php echo $objGallery_images->getImage();?>" 
                                                                 style="width:100%"> 
                    </div>
                    <input type="hidden" name="image" class="form-control" value="<?php echo $objGallery_images->getImage();
                                                                                    ?>" accept="image/*" />
                    <?php } 
                    ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Date: * &nbsp;</label>
                    <input type="date" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo $objGallery_images->getDate(); ?>" class="form-control" maxlength="100" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Title: * &nbsp;</label>
                    <input type="text" name="title" value="<?php echo $objGallery_images->getTitle(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Location: * &nbsp;</label>
                    <input type="text" name="location" value="<?php echo $objGallery_images->getLocation(); ?>" class="form-control" />
                </div>
            </div>

        </div>
</div>

<div class="form-group mb-3">
    <input type="submit" value="<?php echo (($objGallery_images->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
    <a href="<?php echo Redirect::getLink("gallery_images", "back", "list"); ?>" class="btn btn-default">Back</a>
</div>
</form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                gallery_id:"required",
                date:"required",
                title: "required",
                location: "required",
            },
            messages: {
                gallery_id:"Please select Gallery",
                date:"Please enter Date",
                title: "Please enter Title",
                location: "Please enter Location",

            },
        });
    });
</script>