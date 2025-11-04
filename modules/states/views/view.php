<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>

<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("states", "back", "edit", array("id" => $_GET['id']));?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("states", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("states", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label class="col-md-2">Lom Leads:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $lom_leads->getName(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label class="col-md-2">Lom Represitatives:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $lom_represitatives->getName(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label class="col-md-2">State Name:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objStates->getState_name(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label class="col-md-2">Sort Order:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objStates->getSort_order(); ?></p>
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
	$root_dir . "modules/states/views/assets/js/states_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>