<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Key:* &nbsp;</label>
                    <input type="text" name="key" value="<?php echo $objStatic_blocks->getKey(); ?>"
                        class="form-control"  />
                </div>
            </div>
            <div class="col-md-8">
                <div class="form-group mb-3">
                    <label class="form-label">Value: * &nbsp;</label>
                    <textarea type="textarea" name="value" class="form-control static textarea_static_block"><?php echo $objStatic_blocks->getValue(); ?></textarea>
                </div>
            </div>
           
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objStatic_blocks->getId()!="") ? "Update" : "Add" ); ?>"
                class="btn btn-primary">
            <?php if($dxa!="profile"){ ?>
            <a href="<?php echo Redirect::getLink("static_blocks","back","list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>


        </div>


    </form>
</div>

<script>
$(document).ready(function() {
    $('#form').validate({
        rules: {
            key: "required",
            value: "required",
            
          
        },
        messages: {
            key: "Please enter Key",
            value:"Please enter Value"
          

        },
        submitHandler: function(form) {
            form.submit();
        }
    });
});


</script>
