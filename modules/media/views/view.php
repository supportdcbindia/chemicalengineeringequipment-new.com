<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("media", "back", "edit", array("id" => $_GET['id'])); ?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("media", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>

            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("media", "back", "list");?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            
                        <?php if($objMedia->getImage() != ""){?>
 <div class="form-group-view"><label for="image" class="col-md-2">Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/media/image/<?php echo  $objMedia->getImage();?>"><img src="../upload/media/image/<?php echo $objMedia->getImage();?>"></a></div>
                            </div>
                           <?Php }?>
                            
                            <?php
                            if($objMedia->getPopup_image() != ""){?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Popup Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/media/popup_image/<?php echo $objMedia->getPopup_image();?>"><img src="../upload/media/popup_image/<?php echo $objMedia->getPopup_image();?>"></a></div>
                            </div>
                            </div>
                           <?Php }?>
                            <div class="form-group-view"><label for="status" class="col-md-2">Date :</label>
                                <div class="col-md-10 fvalue"><?php echo $objMedia->getDate();?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Title :</label>
                                <div class="col-md-10 fvalue"><?php echo $objMedia->getTitle();?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Short desc :</label>
                                <div class="col-md-10 fvalue"><?php echo $objMedia->getShort_desc();?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Datefull :</label>
                                <div class="col-md-10 fvalue"><?php echo $objMedia->getDate_full();?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Publish_buy :</label>
                                <div class="col-md-10 fvalue"><?php echo $objMedia->getPublish_buy();?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Realdate :</label>
                                <div class="col-md-10 fvalue"><?php echo $objMedia->getRealdate();?></div>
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
	$root_dir . "modules/media/views/assest/js/media_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>