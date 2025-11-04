<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name: * &nbsp;</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $objTestimonials->getName();
                                                                                ?>"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Designation: * &nbsp;</label>
                    <input type="text" name="designation" class="form-control" value="<?php echo $objTestimonials->getDesignation();
                                                                                        ?>"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Message: * &nbsp;</label>
                    <textarea type="textarea" name="message" class="form-control"><?php echo $objTestimonials->getMessage(); 
                                                                                                        ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objTestimonials->getImage()) { 
                    ?>
                    <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                        <img src="../upload/testimonials/image/<?php echo $objTestimonials->getImage();?>" 
                                                                 style="width:100%"> 
                    </div>
                    <input type="hidden" name="image" class="form-control" value="<?php echo $objTestimonials->getImage();
                                                                                    ?>" accept="image/*" />
                    <?php } 
                    ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Image Alt Text: * &nbsp;</label>
                    <input type="text" name="image_alt_text" class="form-control" value="<?php echo $objTestimonials->getImage_alt_text();
                                                                                        ?>"  />
                </div>
            </div>



        </div>

        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objTestimonials->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("testimonials", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                // image:"required",
                name: "required",
                designation: "required",
                message: "required",
                image_alt_text: "required",
                
            },
            messages: {
                // image:"Please selected Image",
                name: "Please enter Name",
                designation: "Please enter Designation",
                message: "Please enter Message",
                image_alt_text: "Please enter Image Alt Text",
               

            },
        });
    });
</script>