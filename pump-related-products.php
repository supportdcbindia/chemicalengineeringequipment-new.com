<style>
.content-wrapper p {
    -webkit-line-clamp: 5;
    min-height: 180px;
    text-align: justify;
}

.center-title p {
    text-align: justify;
}

.wrapper-agigator-product .featurePositionImage {
    background: #fff;
}

@media (min-width: 1024px) {
    .owl-carousel video#myVideo\ video-height {
        height: 350px;
    }
}
</style>
<section class="certificate-slide wrapper-agigator-product">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="page-titles aos-init aos-animate" data-aos="fade-down">
                    Related Products
                </div>
            </div>
        </div>
        <?php
         $producturlArr =  explode("/",$_SERVER['REQUEST_URI']);
         $producturl = str_replace(".php","",$producturlArr[count($producturlArr)-1]);
         
         ?>
        <style>
        .<?=$producturl;

        ?> {
            display: none;
        }
        </style>
        <div id="certificate1" class="owl-carousel owl-theme">
            <div class="item electronic-dosing-pump">
                <div class="featProductPositionWrap">
                    <div class="featProductPosition">
                        <div class="featurePositionImage">
                            <video id="myVideo video-height" muted="muted" playsinline="playsinline" autoplay="autoplay"
                                loop="loop" class="elementor-video"
                                src="images/video/Electronic Dosing Pump.mp4"></video>
                        </div>
                        <div class="content-wrapper">
                            <h5>Electronic Metering Pump</h5>
                            <p>A versatile solenoid-driven Metering Pump are used to dispense or inject accurate volumes
                                of fluid into a process. Compact, Cost-Effective, adaptable to receive signal for
                                auto-flow. </p>
                            <a href="electronic-dosing-pump.php" class="btn-learn-more"> Learn more <span><i
                                        class="fa fa-chevron-right"></i></span></a>

                        </div>

                    </div>
                </div>
            </div>
            <div class="item plunger-pump">
                <div class="featProductPositionWrap">
                    <div class="featProductPosition">
                        <div class="featurePositionImage">
                            <video id="myVideo video-height" muted="muted" playsinline="playsinline" autoplay="autoplay"
                                loop="loop" class="elementor-video" src="images/video/Plunger Metering Pump.mp4"></video>
                        </div>
                        <div class="content-wrapper">
                            <h5>Plunger Metering Pump</h5>
                            <p>Verito Engineering Private Limited Plunger Metering Pump Conforms to API 675 standard. Our pump utilizes
                                a plunger mechanism that allows for precise dosing of a variety of chemicals, ensuring
                                optimal performance in your industrial processes. It comes in a variety of models and is
                                used by well-known customers for a variety of processes.</p>
                            <a href="plunger-pump.php" class="btn-learn-more"> Learn more <span><i
                                        class="fa fa-chevron-right"></i></span></a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="item hydraulically-operated-diaphragm-pump">
                <div class="featProductPositionWrap">
                    <div class="featProductPosition">
                        <div class="featurePositionImage">
                            <video id="myVideo video-height" muted="muted" playsinline="playsinline" autoplay="autoplay"
                                loop="loop" class="elementor-video"
                                src="images/video/Hydraulically Operated Diaphragm Pump.mp4"></video>
                        </div>
                        <div class="content-wrapper">
                            <h5>Hydraulically Operated Diaphragm Pump</h5>
                            <p>Verito Engineering Private Limited Hydraulic Diaphragm Metering Pump an extremely robust Conforms to API
                                675 standard. It meets with the strictest safety requirements and offers a very high
                                degree of flexibility which makes a perfect choice for various industrial processes.</p>
                            <a href="hydraulically-operated-diaphragm-pump.php" class="btn-learn-more"> Learn more
                                <span><i class="fa fa-chevron-right"></i></span></a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="item mechanically-actuated-diaphragm-pump">
                <div class="featProductPositionWrap">
                    <div class="featProductPosition">
                        <div class="featurePositionImage">
                            <video id="myVideo video-height" muted="muted" playsinline="playsinline" autoplay="autoplay"
                                loop="loop" class="elementor-video"
                                src="images/video/Mechanical-Dosing-Pump.mp4"></video>
                        </div>
                        <div class="content-wrapper">
                            <h5>Mechanically Actuated Diaphragm Pump </h5>
                            <p>A robust & Compact design of Mechanical Actuated Diaphragm Metering Pump is best suitable
                                for metering and pumping tasks in the low-pressure range. With robust mechanical
                                actuation mechanism, providing consistent and accurate dosing in various industrial
                                applications.</p>
                            <a href="mechanically-actuated-diaphragm-pump.php" class="btn-learn-more"> Learn more
                                <span><i class="fa fa-chevron-right"></i></span></a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="item progressive-cavity-screw-pump">
                <div class="featProductPositionWrap">
                    <div class="featProductPosition">
                        <div class="featurePositionImage">
                            <video id="myVideo video-height" muted="muted" playsinline="playsinline" autoplay="autoplay" loop="loop"
                                class="elementor-video"
                                src="img/Inner-pages-products/progressive-cavity-screw-pump/Screw Pump-1 6.mp4"></video>
                        </div>
                        <div class="content-wrapper">
                            <h5>Progressive Cavity Screw Pump</h5>
                            <p>Introducing Verito’s Progressive Cavity Screw Pump - the ultimate solution
                                for efficient and reliable fluid transfer. Our pump utilizes a progressive cavity design
                                with a screw rotor and stator, providing gentle and consistent flow for various fluids,
                                including viscous and abrasive substances.</p>
                            <a href="progressive-cavity-screw-pump.php" class="btn-learn-more"> Learn more <span><i
                                        class="fa fa-chevron-right"></i></span></a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<section class="industries-we-serve-sec gallery-sec">
    <div class="container-fluid">
    <div class="row">
            <div class="col-md-12">
                <div class="page-titles aos-init aos-animate" data-aos="fade-down">
                Manufacturing Facility
                </div>
            </div>
        </div>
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
                                <img src="<?php echo $p; ?>?ver=2.0" alt="image" class="img-rounded img-responsive img-thumbnail" />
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
        </div>
</section>