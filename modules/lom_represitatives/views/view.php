<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("lom_represitatives", "back", "edit", array("id" => $_GET['id']));?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("lom_represitatives", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("lom_represitatives", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label class="col-md-2">Name:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objLom_represitatives->getName(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label class="col-md-2">Detail:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objLom_represitatives->getDetail(); ?></p>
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
	$root_dir . "modules/lom_represitatives/views/assets/js/lom_represitatives_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>