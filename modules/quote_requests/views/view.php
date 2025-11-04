<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("quote_requests", "back", "edit", array("id" => $_GET['id'])); ?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("quote_requests", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("quote_requests", "back", "list");?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label for="image" class="col-md-2">Name :</label>
                            <div class="col-md-10 fvalue"><?php echo $objQuote_requests->getName();?></div>
                            </div>
                            <div class="form-group-view"><label for="status" class="col-md-2">Phone:</label>
                                <div class="col-md-10 fvalue"><?php echo $objQuote_requests->getPhone();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Email:</label>
                                <div class="col-md-10 fvalue"><?php echo $objQuote_requests->getEmail();?></div>
                            </div>
                            <div class="form-group-view"><label for="order_no" class="col-md-2">Message:</label>
                                <div class="col-md-10 fvalue"><?php echo $objQuote_requests->getMessage();?></div>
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
	$root_dir . "modules/quote_requests/views/assest/js/quote_requests_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>