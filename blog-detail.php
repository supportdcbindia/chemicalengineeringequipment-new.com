<?php include("header.php");
include("db.php");
$id=$_GET['id'];
$query = "Select title,description,image from latest_news where id=$id";
$data = mysqli_query($conn,$query);
foreach($data as $blog){ 
?>




<div class="rs-breadcrumbs">
    <div class="breadcrumbs-image">
        <img src="img/breadcums/products.webp">
        <div class="breadcrumbs-inner">
            <div class="container">
                <div class="breadcrumbs-text">
                    <h1 class="breadcrumbs-title"><?=$blog['title']?></h1>
                    <ul class="breadcrumbs-subtitle">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="javascript:;"><?=$blog['title']?></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>



<!--Page Title end-->
<!--Page Info-->








<section class="about-section-two ">
    <div class="auto-container">
        <div class="row">
            <div class="col-xl-8">
                <h4><?=$blog['title']?></h4>
                <div class="about-style-image-box">
                    <ul>
                        <li>
                            <div class="image_box left">
                                <img style="max-height: 400px;" src="upload/latest_news/image/<?=$blog['image']?>" class="img-responsive" alt="">

                            </div>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-xl-12">
                <div class="about-style-content-box text-right-rtl">
                    <div class="sec-title1">
                        <div class="sub-title">
                            <span class="border-box"></span>

                        </div>
                    </div>
                    <div class="inner-content">
                        <p><?=$blog['description']?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-box pt-20 pb-20">
        <div class="auto-container">
            <div class="inner-box">
                <p class="text">We aim to become a global brand that assists millions of clients by providing
                </p>
                <div class="btn-box">
                    <i class="icon fa fa-phone"></i>
                    <a href="tel:+919998142609" class="theme-btn btn-style-one hover-dark" style="cursor: text;"><span
                            class="btn-title">+91
                            99981 42609</span></a>
                </div>
            </div>
        </div>
    </div>
</section>


<?php } ?>
<?php include ("footer.php");?>