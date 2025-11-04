<div class="frm-container">

    <form method="POST" enctype="multipart/form-data" id="form">

        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Job Name: * &nbsp;</label>
                    <input type="text" name="jobName" value="<?php echo $objJob_posting->getJobName(); ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Department: * &nbsp;</label>    
                    <input type="text" name="department" value="<?php echo $objJob_posting->getDepartment(); ?>" class="form-control"  />
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Experience: * &nbsp;</label>
                    <input type="text" name="postType" value="<?php echo $objJob_posting->getPostType(); ?>" class="form-control" />
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Job Position: * &nbsp;</label>
                    <input type="text" name="jobPosition" value="<?php echo $objJob_posting->getJobPosition(); ?>" class="form-control" />
                </div>
            </div>
       
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Location: * &nbsp;</label>
                    <textarea type="textarea" name="location" class="form-control"><?php echo $objJob_posting->getLocation(); ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Job Description: * &nbsp;</label>
                    <textarea type="textarea" name="jobDescription" class="form-control"><?php echo $objJob_posting->getJobDescription(); ?></textarea>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Job Requirements: * &nbsp;</label>
                    <textarea type="textarea" name="jobRequirements" class="form-control"><?php echo $objJob_posting->getJobRequirements(); ?></textarea>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Post Opning Date: * &nbsp;</label>
                    <input type="date" name="postOpning_date" value="<?php echo $objJob_posting->getPostOpning_date(); ?>" class="form-control"  />
                </div>
            </div>
           
        
         <div class="col-md-4">
                <div class="form-group mb-3">
                    <label class="form-label">Post Closing Date : * &nbsp;</label>
                    <input type="date" name="postClosing_date" value="<?php echo $objJob_posting->getPostClosing_date(); ?>" class="form-control"  />
                </div>
            </div>
        </div>
        <div class="row">
        <div class="col-md-4">
				<div class="form-group mb-3">
					<label class="form-label">Status: &nbsp; &nbsp;</label>
					<select name="status" class="form-control form-select">
						<option value="1" <?php if(1 == $objJob_posting->getStatus()){echo "selected";}?>>Active</option>
						<option value="0" <?php if(0 == $objJob_posting->getStatus()){echo "selected";}?>>Inactive</option>
					</select>
				</div>
			</div>
        </div>
                


    <div class="row col-md-4">
        <div class="form-group mb-4">
            <input type="submit" value="<?php echo (($objJob_posting->getId() != "") ? "Update" : "Add"); ?>" class="btn btn-primary">
            <?php if ($dxa != "profile") { ?>
                <a href="<?php echo Redirect::getLink("job_posting", "back", "list"); ?>" class="btn btn-default">Back</a>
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
                jobName: "required",
                department: "required",
                postType: "required",
                jobPosition: "required",
                location: "required",
                jobDescription: "required",
                jobRequirements: "required",
                postOpning_date: "required",
                postClosing_date: "required"
             
             
            },
        
            messages: {

                jobName: "Please enter Job Name",
                department: "Please enter Department",
                postType: "Please enter Post Type",
                jobPosition: "Please enter Job Position",
                location: "Please enter Location",
                jobDescription: "Please enter Job Description",
                jobRequirements: "Please enter Job Requirements",
                postOpning_date: "Please enter Post Opning Date",
                postClosing_date: "Please enter Post Closing Date"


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