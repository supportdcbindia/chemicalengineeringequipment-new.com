<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name:* &nbsp;</label>
                    <input type="text" name="name" value="<?php echo $objMenu_types->getName(); ?>"
                        class="form-control"  />
                </div>
            </div>
           
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objMenu_types->getId()!="") ? "Update" : "Add" ); ?>"
                class="btn btn-primary">
            <?php if($dxa!="profile"){ ?>
            <a href="<?php echo Redirect::getLink("menu_types","back","list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>


        </div>


    </form>
</div>

<script>
$(document).ready(function() {
    $('#form').validate({
        rules: {
            name: "required",
            
          
        },
        messages: {
            name: "Please enter Name",
          

        },
        submitHandler: function(form) {
            form.submit();
        }
    });
});


</script>
