<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
        <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Date: * &nbsp;</label>
                    <input type="date" name="date" id="date" placeholder="YYYY-MM-DD" value="<?php echo $objGalleries->getDate(); 
                      ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Title: * &nbsp;</label>
                    <input type="text" name="title" class="form-control" value="<?php echo $objGalleries->getTitle();
                                                                                        ?>"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Location: * &nbsp;</label>
                    <input type="text" name="location" class="form-control" value="<?php echo $objGalleries->getLocation();
                                                                                        ?>"  />
                </div>
            </div>
           
        </div>

        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objGalleries->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("galleries", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                // image:"required",
                date: "required",
                title: "required",
                location: "required"
                
                
            },
            messages: {
                // image:"Please selected Image",
                date: "Please enter Date",
                title: "Please enter Title",
                location: "Please enter Location"
                
               

            },
        });
    });
</script>