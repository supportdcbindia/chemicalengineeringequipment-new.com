<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("job_posting", "back", "edit", array("id" => $_GET['id']));?> " class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo Redirect::getLink("job_posting", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("job_posting", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label>Job Name:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getJobName();; ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Department:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getDepartment(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Experience:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getPostType(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Job Position:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getJobPosition(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Location :</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getLocation(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Job Description:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getJobDescription(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Job Requirements:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getJobRequirements(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Post Opning Date:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getPostOpning_date(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Post Closing date:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php echo $objJob_posting->getPostClosing_date(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Status:</label>
                                <div class="col-md-10 fvalue">
                                        <p><?php if(1 == $objJob_posting->getStatus()){
                                            echo "Active";
                                        }else{
                                            echo "Inactive";
                                        }

                                         ?></p>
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
	$root_dir . "modules/job_posting/views/assets/js/job_posting_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>