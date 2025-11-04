<?php include("header.php");?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/Gallery.jpg" width="1920" height="547" alt="" />
    <div class="heading-image-inner">
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Infrastructure</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ===========breadcrumb   end============ -->
<section class="industries-we-serve-sec gallery-sec">
    <div class="container">
        <div class="page_title"><em>Corporate Office</em></div>
        <div class="row">
            <?php
            $nb_elem_per_page = 10;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/gallery/corporate-office/*.*");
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
        <!-- <p>&nbsp;</p>
        <div class="page_title"><em>Infrastructure & Production Facility</em></div>
        <div class="row">
            < ?php
            $nb_elem_per_page = 100;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/gallery/infrastructure-production-facility/*.*");
            $number_of_pages = intval(count($data)/$nb_elem_per_page)+1;
            ?>
            < ?php
            foreach (array_slice($data, $page*$nb_elem_per_page, $nb_elem_per_page) as $p) {
            ?>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <div class="featProductPositionWrap">
                    <a class="fancybox" data-fancybox="gallery" rel="gallery1" href="<?php echo $p; ?>">
                        <div class="featProductPosition">
                            <div class="featurePositionImage">
                                <img src="<?php echo $p; ?>?ver=2.0" alt="image" class="img-rounded img-responsive img-thumbnail" />
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            < ?php
            }
            ?>
            
        </div> -->
        <p>&nbsp;</p>
        <div class="page_title"><em>Manufacturing Facility</em></div>
        <div class="page_title"><em>UNIT -I (DOSING PUMP)</em></div>
        <div class="row">
            <?php
            $nb_elem_per_page = 100;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/gallery/infrastructure-production-facility/unit-1/*.*");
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
                                <img src="<?php echo $p; ?>?ver=2.0" alt="image"
                                    class="img-rounded img-responsive img-thumbnail" />
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <p>&nbsp;</p>
        <div class="page_title"><em>UNIT -II (AGITATOR)</em></div>
        <div class="row">
            <?php
            $nb_elem_per_page = 100;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/gallery/infrastructure-production-facility/unit-2/*.*");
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
                                <img src="<?php echo $p; ?>?ver=2.0" alt="image"
                                    class="img-rounded img-responsive img-thumbnail" />
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <p>&nbsp;</p>
        <div class="page_title"><em>UNIT -III (DOSING SYSTEM)</em></div>
        <div class="row">
            <?php
            $nb_elem_per_page = 100;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/gallery/infrastructure-production-facility/unit-3/*.*");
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
                                <img src="<?php echo $p; ?>?ver=2.0" alt="image"
                                    class="img-rounded img-responsive img-thumbnail" />
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <p>&nbsp;</p>
        <div class="page_title"><em>TESTING FACILITY</em></div>
        <div class="row">
            <?php
            $nb_elem_per_page = 10;
            $page = isset($_GET['page'])?intval($_GET['page']-1):0;
            $data = glob("img/gallery/in-house-testing-facility/*.*");
            $number_of_pages = intval(count($data)/$nb_elem_per_page)+1;
            ?>
            <?php
            foreach (array_slice($data, $page*$nb_elem_per_page, $nb_elem_per_page) as $p) {
            ?>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <div class="featProductPositionWrap">
                    <a class="fancybox" data-fancybox="gallery" rel="gallery1" href="<?php echo $p; ?>?ver=1.3">
                        <div class="featProductPosition">
                            <div class="featurePositionImage">
                                <img src="<?php echo $p; ?>?ver=1.4" alt="image"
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
            <div class="col-md-3 col-sm-4 col-xs-12">
                <div class="">
                    <div class="">
                        <div class="">
                            <video id="myVideo " muted="muted" playsinline="playsinline" autoplay="autoplay" loop="loop"
                                class="elementor-video" src="images/video/verito-agitators.mp4" style="
                                height: 100%;
                                width: 100%;
                            "></video>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 col-xs-12">
                <div class="">
                    <div class="">
                        <div class="">
                            <video id="myVideo " muted="muted" playsinline="playsinline" autoplay="autoplay" loop="loop"
                                class="elementor-video" src="images/video/WhatsApp Video 2024-07-04 at 8.07.59 PM.mp4"
                                style="
                                height: 100%;
                                width: 100%;
                            "></video>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p>&nbsp;</p>
    </div>
</section>
<?php include("footer.php");?>