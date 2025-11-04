<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>

<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("products", "back", "edit", array("id" => $_GET['id']));?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("products", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("products", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Unit wise features"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label for="status" class="col-md-2">Category :</label>
                                <div class="col-md-10 fvalue"><?php echo trim($pro_cat); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Endproduct :</label>
                                <div class="col-md-10 fvalue"><?php echo trim($end_pro); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Machineseries :</label>
                                <div class="col-md-10 fvalue"><?php echo trim($machiseri); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Unitwisefeatures :</label>
                                <div class="col-md-10 fvalue"><?php echo trim($unit_wise); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Name :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getName(); ?></div>
                            </div>
                            <?php if($objProducts->getImage() != "") {?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/products/image/<?php echo $objProducts->getImage(); ?>"><img src="../upload/products/image/<?php echo $objProducts->getImage(); ?>"></a></div>
                            </div>
                            <?php }?>
                            <div class="form-group-view"><label for="status" class="col-md-2">Image Html :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getImagehtml(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Image Highlight :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getImagehighlight(); ?></div>
                            </div>
                            <?php if ($objProducts->getBrochure() != "") { ?>
                                <div class="form-group-view"><label for="brochure" class="col-md-2" >Brochure :</label>
                                    <div class="col-md-10 fvalue"><a href="../upload/products/brochure/<?php echo $objProducts->getBrochure();  ?>" target="blank" style="font-size: 15px; border-bottom: 1px solid #347dc0;"><?php echo $objProducts->getBrochure();?></a></div>
                                </div>
                            <?php } ?>
                            <div class="form-group-view"><label for="status" class="col-md-2">advantages :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getAdvantages(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Upgrade :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getUpgrade(); ?></div>
                            </div>
                            <?php if($objProducts->getVideothumb() != "") {?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Video Thumb :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/products/videothumb/<?php echo $objProducts->getVideothumb(); ?>"><img src="../upload/products/videothumb/<?php echo $objProducts->getVideothumb(); ?>"></a></div>
                            </div>
                            <?php }?>
                            <div class="form-group-view"><label for="status" class="col-md-2">Video URL :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getvideourl(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Description :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getdescription(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Idealfor :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getidealfor(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Specification :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getspecification(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Slug :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getslug(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Meta Title :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getmeta_title(); ?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Meta Description :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getmeta_description(); ?></div>
                            </div>
                            <?php if($objProducts->getsmall_image() != "") {?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Small Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/products/small_image/<?php echo $objProducts->getsmall_image(); ?>"><img src="../upload/products/small_image/<?php echo $objProducts->getsmall_image(); ?>"></a></div>
                            </div>
                            <?php } ?>
                            <div class="form-group-view"><label for="status" class="col-md-2">Image Alt Text :</label>
                                <div class="col-md-10 fvalue"><?php echo $objProducts->getimage_alt_text(); ?></div>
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
	$root_dir . "modules/products/views/assest/js/products_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>