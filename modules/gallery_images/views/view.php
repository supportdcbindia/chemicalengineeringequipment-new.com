<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("gallery_images", "back", "edit", array("id" => $_GET['id'])); ?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("gallery_images", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("gallery_images", "back", "list");?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                        <div class="form-group-view"><label for="date" class="col-md-2">Gallery :</label>
                                <div class="col-md-10 fvalue"><?php echo $objgalleries->getTitle();?></div>
                            </div>
                            <?php if($objGallery_images->getImage() != ""){ ?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/gallery/image/<?php echo $objGallery_images->getImage();?>"><img src="../upload/gallery/image/<?php echo $objGallery_images->getImage();?>"></a></div>
                            </div>
                            <?php } ?>                           
                            
                            <div class="form-group-view"><label for="date" class="col-md-2">Date :</label>
                                <div class="col-md-10 fvalue"><?php echo $objGallery_images->getDate();?></div>
                            </div>
                            <div class="form-group-view"><label for="title" class="col-md-2">Title :</label>
                                <div class="col-md-10 fvalue"><?php echo $objGallery_images->getTitle();?></div>
                            </div>
                            <div class="form-group-view"><label for="location" class="col-md-2">Location :</label>
                                <div class="col-md-10 fvalue"><?php echo $objGallery_images->getLocation();?></div>
                            </div>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>


<?php 
$requiredJS = array(
	$root_dir . "modules/gallery_images/views/assets/js/gallery_images_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>