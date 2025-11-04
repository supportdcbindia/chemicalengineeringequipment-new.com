<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("home_sliders", "back", "edit", array("id" => $_GET['id'])); ?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo Redirect::getLink("home_sliders", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>

            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("home_sliders", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <?php if($objHome_sliders->getImage() != ""){ ?>
                            <div class="form-group-view"><label for="image" class="col-md-2">Image :</label>
                                <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/home_sliders/image/<?php echo $objHome_sliders->getImage(); ?>"><img src="../upload/home_sliders/image/<?php echo $objHome_sliders->getImage(); ?>"></a></div>
                            </div>
                            <?php } ?>
                            <div class="form-group-view"><label for="html" class="col-md-2">HTML :</label>
                                <div class="col-md-10 fvalue">
                                    <div>
                                        <?php echo $objHome_sliders->getHtml(); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Status :</label>
                                <div class="col-md-10 fvalue"><?php $status = $objHome_sliders->getStatus();
                                                                if ($status == '1') {
                                                                    echo 'Active';
                                                                } else {
                                                                    echo 'Inactive';
                                                                }

                                                                ?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Order No :</label>
                                <div class="col-md-10 fvalue"><?php echo $objHome_sliders->getOrder_no(); ?></div>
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
	$root_dir . "modules/home_sliders/views/assest/js/home_sliders_list.js"
);

include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>