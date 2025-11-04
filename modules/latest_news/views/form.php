<div class="frm-container">
    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
        <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Title: * &nbsp;</label>
                    <input type="text" name="title" value="<?php echo $objLatest_news->getTitle(); ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Description: * &nbsp;</label>
					<textarea id="editor" type="textarea" name="description" class="form-control"  ><?php echo $objLatest_news->getDescription(); ?></textarea>
				</div>
			</div>
            <div class="col-md-4">
            <div class="form-group mb-3">
                  <label>Image:*</label>
                  <input type="file" name="image" class="form-control" accept="image/*" />
                  <?php if ($objLatest_news->getImage()) { ?>
                     <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                          <img src="../upload/latest_news/image/<?php echo $objLatest_news->getImage(); ?>" style="width:100%"> 
                  </div> 
                  <input type="hidden" name="image" class="form-control" value="<?php echo $objLatest_news->getImage();?>" accept="image/*" />
                  <?php } ?>
              </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <input type="submit" value="<?php echo (($objLatest_news->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <a href="<?php echo Redirect::getLink("latest_news", "back", "list"); ?>" class="btn btn-default">Back</a>
        </div>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#form').validate({
            rules: {
                // image:"required",
                title: "required",
                description: "required",
            },
            messages: {
                // image:"Please selected Image",
                description: "Please enter Description",
                title: "Please enter Title",

            },
        });
    });
</script>
<script>
    ClassicEditor
        .create( document.querySelector( '#editor' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
