<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("testimonials", "back", "edit", array("id" => $_GET['id'])); ?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo Redirect::getLink("testimonials", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("testimonials", "back", "list");?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                        <div class="form-group-view"><label for="name" class="col-md-2">name:</label>
                                <div class="col-md-10 fvalue"><?php echo $objTestimonials->getName();?></div>
                            </div>
                            <div class="form-group-view"><label for="designation" class="col-md-2"> designation :</label>
                                <div class="col-md-10 fvalue"><?php echo $objTestimonials->getDesignation();?></div>
                            </div>
                            <div class="form-group-view"><label for="message" class="col-md-2">message :</label>
                                <div class="col-md-10 fvalue"><?php echo $objTestimonials->getMessage();?></div>
                            </div>
                             <?php if($objTestimonials->getImage() != ""){ ?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/testimonials/image/<?php echo $objTestimonials->getImage();?>"><img src="../upload/testimonials/image/<?php echo $objTestimonials->getImage();?>"></a></div>
                            </div>
                            <?php } ?>
                            <div class="form-group-view"><label for="image_alt_text" class="col-md-2">image alt text :</label>
                                <div class="col-md-10 fvalue">
                                    <div>
                                    <?php echo $objTestimonials->getImage_alt_text();?>
                                    </div>
                                </div>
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
	$root_dir . "modules/testimonials/views/assets/js/testimonials_list.js"
);

include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>