<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name:* &nbsp;</label>
                    <input type="text" name="name" value="<?php echo $objContinents->getName(); ?>"
                        class="form-control"/>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Sort Order: * &nbsp;</label>
                    <input type="text" name="sort_order" value="<?php echo $objContinents->getSort_order(); ?>"
                        class="form-control" />
                </div>
            </div>

        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objContinents->getId()!="") ? "Update" : "Add" ); ?>"
                class="btn btn-primary">
            <?php if($dxa!="profile"){ ?>
            <a href="<?php echo Redirect::getLink("continents","back","list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>


        </div>


    </form>
</div>

<script>
$(document).ready(function() {
    $('#form').validate({
        rules: {
            name: "required",
            sort_order: "required",
            
          
        },
        messages: {
            name: "Please enter Name",
            sort_order:"Plase entre Sort Order"
          

        },
        submitHandler: function(form) {
            form.submit();
        }
    });
});


</script>
