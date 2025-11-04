<?php include("header.php");?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/about-us.jpg" width="1920" height="547" alt="" />
    <div class="heading-image-inner">
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Installation</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ===========breadcrumb   end============ -->
<section class="industries-we-serve-sec gallery-sec">
    <div class="container">
    <p>&nbsp;</p>
        <div class="page_title" style="margin-bottom:30px;"><em>Installation Video</em></div>
        <div class="row">
            <div class="clearfix"></div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <video id="myVideo " muted="muted" playsinline="playsinline" autoplay="autoplay" loop="loop"
                    class="elementor-video" src="images/video/WhatsApp Video 2024-06-24 at 10.51.35 PM.mp4"
                    style="height:100%;width: 100%;">
                </video>
            </div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <video id="myVideo " muted="muted" playsinline="playsinline" autoplay="autoplay" loop="loop"
                    class="elementor-video" src="images/video/WhatsApp Video 2024-06-24 at 11.11.33 PM.mp4"
                    style="height:100%;width: 100%;">
                </video>
            </div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <video id="myVideo " muted="muted" playsinline="playsinline" autoplay="autoplay" loop="loop"
                    class="elementor-video" src="images/video/WhatsApp Video 2024-06-24 at 11.07.50 PM.mp4"
                    style="height:100%;width: 100%;">
                </video>
            </div>
        </div>
        <p>&nbsp;</p>
        <div class="page_title"><em>Installation Images</em></div>
        <div class="row">
            <?php
            $nb_elem_per_page = 100;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/installations/*.*");
            $number_of_pages = intval(count($data)/$nb_elem_per_page)+1;
            ?>
            <?php
            foreach (array_slice($data, $page*$nb_elem_per_page, $nb_elem_per_page) as $p) {
            ?>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <div class="featProductPositionWrap">
                    <a class="fancybox" data-fancybox="gallery" rel="gallery1" href="<?php echo $p; ?>">
                        <div class="featProductPosition">
                            <div class="featurePositionImage">
                                <img src="<?php echo $p; ?>?ver=1.5" alt="image"
                                    class="img-rounded img-responsive img-thumbnail" />
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php
            }
            ?>
            <div class="clearfix"></div>
        </div>
        


</section>
<?php include("footer.php");?>