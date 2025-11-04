<?php include($root_dir . BFNAME . "/inc/admin_header.php"); ?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>Add Brochure</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo Redirect::getLink("default", "default", "default"); ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li class="active">Brochure</li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-xs-12">

            <?php Notification::display(); ?>

            <div class="box">
                <div class="box-header"></div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="frm-container">
                        <form method="POST" enctype="multipart/form-data" id="form">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Brochure:*</label>
                                    <input type="file" name="brochure" class="form-control" accept="application/pdf" />
                                </div>

                                <div class="form-group mb-3">
                                    <input type="submit" name="add" value="Add" class="btn btn-primary">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include($root_dir . BFNAME . "/inc/admin_footer.php"); ?>