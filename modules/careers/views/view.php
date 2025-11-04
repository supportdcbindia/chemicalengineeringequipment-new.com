<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>


<section class="content no-padding">
    <div id="page-content" class="profile2">
        <div class="bg-primary clearfix">
            <div class="col-md-1 actions">
                <a href="<?php echo Redirect::getLink("careers", "back", "edit", array("id" => $_GET['id'])); ?> " class="btn btn-xs btn-edit btn-default"><i class="fa fa-pencil"></i></a><br>
                <a href="<?php echo Redirect::getLink("careers", "back", "delete", array("id" => $_GET['id'])); ?>" class="btn btn-default btn-delete btn-xs confirmdelete">
                    <i class="fa fa-times"></i></a>
            </div>
        </div>
        <ul data-toggle="ajax-tab" class="nav nav-tabs profile" role="tablist">
            <li class=""><a href="<?php echo Redirect::getLink("careers", "back", "list"); ?>" data-toggle="tooltip" data-placement="right" title="Back to Home Sliders"><i class="fa fa-chevron-left"></i></a></li>
        </ul>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active fade in" id="tab-info">
                <div class="tab-content">
                    <div class="panel infolist">
                        <div class="panel-default panel-heading">
                            <h4>General Info</h4>
                        </div>
                        <div class="panel-body">
                            <div class="form-group-view"><label>First Name:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getFname();; ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Last Name:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getLname(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>City:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getCity(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>State:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getState(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Zip :</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getZip(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Country:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getCountry(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Phone:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getPhone(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Phone Code:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getP_code(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Mobile:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getMobile(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Email:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getEmail(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Date Of Birth:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getDob(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Present Company:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getPresent_company(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Present Designation:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getPresent_designation(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Present Job Location:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getPresent_job_location(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Present Job Description:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getPresent_job_description(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Notice Period:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getNotice_period(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Qualification:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getQualification(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Total Experience:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getT_exp(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Present Ctc:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getP_ctc(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Post apply:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getPost_apply(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Expected Ctc:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getE_ctc(); ?></p>
                                </div>
                            </div>
                            <?php if ($objCareers->getImage() != "") { ?>
                                <div class="form-group-view"><label for="image" class="" style="padding: 0;">Image :</label>
                                    <div class="col-md-10 fvalue"><a class="preview" target="_blank" href="../upload/careers/image/<?php echo $objCareers->getImage(); ?>"><img src="../upload/careers/image/<?php echo $objCareers->getImage(); ?>"></a></div>
                                </div>
                            <?php } ?>
                            <?php if ($objCareers->getResume() != "") { ?>
                                <div class="form-group-view"><label for="resume" class="" style="padding: 0;">Resume :</label>
                                    <div class="col-md-10 fvalue"><a href="../upload/careers/resume/<?php echo $objCareers->getResume();  ?>" target="blank" style="font-size: 15px; border-bottom: 1px solid #347dc0;"><?php echo $objCareers->getResume();?></a></div>
                                </div>
                            <?php } ?>
                            <div class="form-group-view"><label>Message:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getMessage(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Job Post Id:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getjob_post_id(); ?></p>
                                </div>
                            </div>
                            <div class="form-group-view"><label>Job Post Name:</label>
                                <div class="col-md-10 fvalue">
                                    <p><?php echo $objCareers->getjob_post_name(); ?></p>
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
	$root_dir . "modules/careers/views/assets/js/careers_list.js"
);
include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>