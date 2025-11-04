<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Name:* &nbsp;</label>
                    <input type="text" name="name" value="<?php echo $objLom_represitatives->getName(); ?>"
                        class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Detail: * &nbsp;</label>
                    <textarea type="textarea" name="detail" class="form-control"><?php echo $objLom_represitatives->getDetail(); ?></textarea>
                </div>
            </div>
           
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objLom_represitatives->getId()!="") ? "Update" : "Add" ); ?>"
                class="btn btn-primary">
            <?php if($dxa!="profile"){ ?>
            <a href="<?php echo Redirect::getLink("lom_represitatives","back","list"); ?>" class="btn btn-default">Back</a>
            <?php } ?>


        </div>


    </form>
</div>

<script>
$(document).ready(function() {
    $('#form').validate({
        rules: {
            name: "required",
            detail: "required",
            
          
        },
        messages: {
            name: "Please enter Name",
            detail:"Plase entre Detail"
          

        },
        
    });
});


</script>
