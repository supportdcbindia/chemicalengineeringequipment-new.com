<?php include("header.php");?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/thankyou.jpg"  alt="" />
    <div class="heading-image-inner">
        <!-- <h1 class="heading-h1">Contact us</h1> -->
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Thank You</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ===========breadcrumb   end============ -->
<section>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="ttm-col-bgcolor-yes ttm-bg ttm-bgcolor-darkgrey-1 padding-8 pt-0 pb-0">
                    <div class="caption-thankyou">
                        <h1>Thankyou</h1>
                        <div> <a id="lnnk" href="<?php echo  $_REQUEST['varname']; ?>" style="display:block;" target="_blank" download>  <div class="message" style="display:block;margin:100px 0 13px;text-align:center;color:#000 !important;font-weight:bold !important;"><img src="img/download_gif.gif"  class="center-block" style="margin: 0px auto;">Click Here For Your  Requested Catalogue Download</div></a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="clearfix"></div>
<?php include("footer.php");?>
<script>

            var hreff = jQuery("#lnnk").attr('href');

            setTimeout(

            function() {

            window.location = hreff;

            }, 5000);

        </script>