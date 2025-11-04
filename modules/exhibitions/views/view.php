<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("exhibitions", "back", "edit", array("id" => $_GET['id']));?>" class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo  Redirect::getLink("exhibitions", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("exhibitions", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label>Exhibition:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getExhibition(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Company name:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getCompany_name(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>First Name:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getFirst_name(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Last Name:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getLast_name(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Address :</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getAddress(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>City:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getCity(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>State:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getState(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Zip:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getZip(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Country:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getCountry(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Code:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getCode(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Phone:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getPhone(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Mobile:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getMobile(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Email:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getEmail(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Interested products:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getInterested_products(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Date:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getDate(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Message:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objExhibitions->getMessage(); ?></p>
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
	$root_dir . "modules/exhibitions/views/assets/js/exhibitions_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>