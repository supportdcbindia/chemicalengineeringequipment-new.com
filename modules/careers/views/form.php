<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group " data-select2-id="29">
                    <label>Post Name:*</label>
                    <select name="job_post_name" class="form-control">
                        <option value="0">Generic</option>
                        <?php
                        $objJob_posting = Factory::getJob_posting();
                        $sql = "1=1";
                        $objJob_posting = $objJob_posting->getJob_postingList($sql);
                        ?>
                        <?php foreach ($objJob_posting as $Job_post) { ?>

                            <option value="<?php echo $Job_post['id']; ?>" <?php echo ($Job_post['id'] == $objCareers->getjob_post_id() ? 'selected' : '') ?>><?php echo $Job_post['jobName']; ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">First Name: * &nbsp;</label>
                    <input type="text" name="fname" value="<?php echo $objCareers->getFname(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Last Name: * &nbsp;</label>
                    <input type="text" name="lname" value="<?php echo $objCareers->getLname(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Address: * &nbsp;</label>
                    <input type="text" name="address" value="<?php echo $objCareers->getAddress(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">City: * &nbsp;</label>
                    <input type="text" name="city" value="<?php echo $objCareers->getCity(); ?>" class="form-control" />
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">State: * &nbsp;</label>
                    <input type="text" name="state" value="<?php echo $objCareers->getState(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Zip: * &nbsp;</label>
                    <input type="text" name="zip" value="<?php echo $objCareers->getZip(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Country: * &nbsp;</label>
                    <input type="text" name="country" value="<?php echo $objCareers->getCountry(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Phone: * &nbsp;</label>
                    <input type="text" name="phone" value="<?php echo $objCareers->getPhone(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Phone Code: * &nbsp;</label>
                    <input type="text" name="p_code" value="<?php echo $objCareers->getP_code(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Mobile: * &nbsp;</label>
                    <input type="text" name="mobile" value="<?php echo $objCareers->getMobile(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Email: * &nbsp;</label>
                    <input type="email" name="email" value="<?php echo $objCareers->getEmail(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Date Of Birth: * &nbsp;</label>
                    <input type="date" name="dob" id="date" placeholder="YYYY-MM-DD" value="<?php echo $objCareers->getDob(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Present Company: * &nbsp;</label>
                    <input type="text" name="present_company" value="<?php echo $objCareers->getPresent_company(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Present Designation: * &nbsp;</label>
                    <input type="text" name="present_designation" value="<?php echo $objCareers->getPresent_designation(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Present Job Location: * &nbsp;</label>
                    <input type="text" name="present_job_location" value="<?php echo $objCareers->getPresent_job_location(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Present Job Description / Role Responsibilities: * &nbsp;</label>
                    <input type="text" name="present_job_description" value="<?php echo $objCareers->getPresent_job_description(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Notice Period: * &nbsp;</label>
                    <input type="number" name="notice_period" value="<?php echo $objCareers->getNotice_period(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Qualification: * &nbsp;</label>
                    <input type="text" name="qualification" value="<?php echo $objCareers->getQualification(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Total Experience: * &nbsp;</label>
                    <input type="text" name="t_exp" value="<?php echo $objCareers->getT_exp(); ?>" class="form-control" />
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Present Ctc: * &nbsp;</label>
                    <input type="text" name="p_ctc" value="<?php echo $objCareers->getP_ctc(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Post Apply For: * &nbsp;</label>
                    <input type="text" name="post_apply" value="<?php echo $objCareers->getPost_apply(); ?>" class="form-control" />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Expected Ctc: * &nbsp;</label>
                    <input type="text" name="e_ctc" value="<?php echo $objCareers->getE_ctc(); ?>" class="form-control" />
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Image:*</label>
                    <input type="file" name="image" class="form-control" accept="image/*" />
                    <?php if ($objCareers->getImage()) { ?>
                        <div style="width: 150px;border: 1px solid #ddd;padding: 10px;margin-top: 1em;">
                            <img src="../upload/careers/image/<?php echo $objCareers->getImage(); ?>" style="width:100%">
                        </div>
                        <input type="hidden" name="image" class="form-control" value="<?php echo $objCareers->getImage(); ?>" accept="image/*" />
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label>Resume:*</label>
                    <input type="file" name="resume" class="form-control" style="margin-bottom: 5px;" />
                    <?php if ($objCareers->getId() != "" && $objCareers->getResume() != "") { ?>
                        <a href="../upload/careers/resume/<?php echo $objCareers->getResume();  ?>" target="blank" style="font-size: 15px;
                         border-bottom: 1px solid #347dc0;"><?php echo $objCareers->getResume();?></a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Message: * &nbsp;</label>
                    <textarea type="textarea" name="message" class="form-control"><?php echo $objCareers->getMessage(); ?></textarea>
                </div>
            </div>
        </div>

        <div class="row col-md-4">
            <div class="form-group mb-4">
                <input type="submit" value="<?php echo (($objCareers->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
                <?php if ($dxa != "profile") { ?>
                    <a href="<?php echo Redirect::getLink("careers", "back", "list"); ?>" class="btn btn-default">Back</a>
                <?php } ?>
            </div>
        </div>


    </form>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2()
        $('#form').validate({
            rules: {
                fname: "required",
                lname: "required",
                address: "required",
                city: "required",
                state: "required",
                zip: "required",
                country: "required",
                phone: "required",
                p_code: "required",
                mobile: "required",
                email: "required",
                dob: "required",
                present_company: "required",
                present_job_location: "required",
                present_job_description_role_responsibilities: "required",
                notice_period: "required",
                present_designation: "required",
                qualification: "required",
                t_exp: "required",
                p_ctc: "required",
                post_apply: "required",
                e_ctc: "required",
                message: "required"


            },

            messages: {

                fname: "Please enter First Name",
                lname: "Please enter Last Name",
                address: "Please enter Address",
                city: "Please enter City",
                state: "Please enter State",
                zip: "Please enter Zip",
                country: "Please enter Country",
                phone: "Please enter Phone",
                p_code: "Please enter Phone Code",
                mobile: "Please enter Mobile",
                email: "Please enter Email",
                dob: "Please enter Date of Birth",
                present_company: "Please enter Present Company",
                present_job_location: "Please enter Present Job Location",
                present_job_description_role_responsibilities: "Please enter Present Job Description / Role Responsibilities",
                notice_period: "Please enter Notice Period",
                present_designation: "Please enter Present Designation",
                qualification: "Please enter Qualification",
                t_exp: "Please enter Total Experience",
                p_ctc: "Please enter Present Ctc",
                post_apply: "Please enter Post Apply",
                e_ctc: "Please enter Expected Ctc",
                message: "Please enter Message"


            },
            submitHandler: function(form) {
                form.submit();
            }
        });


    });
    $('#date').Zebra_DatePicker({
        format: 'Y-m-d',
        pair: $('#Date'),
    });
</script>