    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
        <div class="pull-right hidden-xs">
            <b>Version</b> 1.0.0
        </div>
        <strong>Copyright &copy; <?php echo date('Y'); ?> Dolphin Laser Machine Pvt.Ltd.</strong> All rights
        reserved.
    </footer>

    </div>
    <!-- ./wrapper -->


    <!-- jQuery UI 1.11.4 -->
    <script src="<?php echo $root_dir; ?>bower_components/jquery-ui/jquery-ui.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js" integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <!-- Bootstrap 3.3.7 -->
    <script src="<?php echo $root_dir; ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- daterangepicker -->
    <script src="<?php echo $root_dir; ?>bower_components/moment/min/moment.min.js"></script>
    <script src="<?php echo $root_dir; ?>bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- datepicker -->
    <script src="<?php echo $root_dir; ?>bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
    <!-- Bootstrap WYSIHTML5 -->
    <script src="<?php echo $root_dir; ?>plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
    <!-- Slimscroll -->
    <script src="<?php echo $root_dir; ?>bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <!-- DataTables -->
    <script src="<?php echo $root_dir; ?>bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo $root_dir; ?>bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

    <script src="<?php echo $root_dir; ?>bower_components/jquery-confirm/jquery-confirm.js"></script>

    <!-- AdminLTE App -->
    <script src="<?php echo $root_dir; ?>dist/js/adminlte.min.js"></script>


    <!-- <script src="https://cdn.tiny.cloud/1/your-api-key-goes-here/tinymce/5/tinymce.min.js" referrerpolicy="origin"> -->

    <script src="https://cdn.tiny.cloud/1/qagffr3pkuv17a8on1afax661irst1hbr4e6tbv888sz91jc/tinymce/4/tinymce.min.js" referrerpolicy="origin"></script>
    </script>
    <script>
        tinymce.init({
            selector: '.textarea_static_block',// change this value according to your HTML
            //height: 500,
            theme: 'modern',
            plugins: 'print preview fullpage powerpaste searchreplace autolink directionality advcode visualblocks visualchars fullscreen image link media template code codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists textcolor wordcount tinymcespellchecker a11ychecker imagetools mediaembed  linkchecker contextmenu colorpicker textpattern',
            toolbar1: 'formatselect | bold italic strikethrough forecolor backcolor | link | alignleft aligncenter alignright alignjustify  | numlist bullist outdent indent  | removeformat',
            image_advtab: true,
            templates: [{
                    title: 'Test template 1',
                    content: 'Test 1'
                },
                {
                    title: 'Test template 2',
                    content: 'Test 2'
                }
            ],
        });
    </script>



    <!-- droop box js -->
    <script src="<?php echo $root_dir; ?>bower_components/select2/dist/js/select2.full.min.js"></script>

    <?php
    if (isset($requiredJS)) {
        foreach ($requiredJS as $_jsFile) {
            echo '<script src="' . $_jsFile . '"></script>';
        }
    }
    ?>

    <script src="<?php echo $root_dir . BFNAME; ?>/js/custom.js"></script>
    </body>

    </html>