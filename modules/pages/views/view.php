<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("pages", "back", "edit", array("id" => $_GET['id']));?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("pages", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("pages", "back", "list");?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <?php if($objPages->getImage_1() != ""){ ?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/pages/image/<?php echo $objPages->getImage_1();?>"><img src="../upload/pages/image/<?php echo $objPages->getImage_1();?>"></a></div>
                            </div>
                            <?php } ?>
                            
                            <div class="form-group-view"><label for="status" class="col-md-2">Title :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getTitle();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Sub Title  :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getSub_title();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Desc:</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getDesc_1();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Slug :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getSlug();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Seo Title :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getSeo_title();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Seo Keyword :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getSeo_keyword();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Banner VideoI Url :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getBanner_video_url();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Page Class :</label>
                                <div class="col-md-10 fvalue"><?php echo $objPages->getPage_class();?></div>
                            </div>
                            <div class="form-group-view"><label for="html" class="col-md-2">Banner Html :</label>
                                <div class="col-md-10 fvalue">
                                    <div>
                                    <?php echo $objPages->getBanner_html();?>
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
	$root_dir . "modules/pages/views/assets/js/pages_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>