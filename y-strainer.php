<?php include("header.php");?>
<?php include("onload.php");?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/strainers.jpg" alt="" />
    <div class="heading-image-inner">
        <!-- <h1 class="heading-h1">Lined Safety Relief Valve</h1> -->
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="our-products.php">Our Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">Y-Strainer</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ===========breadcrumb   end============ -->
<!-- ===========product inner start============ -->
<div class="l-hero-block m-product-detail">
    <div class="l-hero-block-lhs m-product-detail-content" style="position: relative;">
        <div class="l-hero-block-lhs-inner m-landing-hero-content-content-inner">
            <ul class="m-breadcrumbs">
                <li class="m-breadcrumbs-item">
                    <a class="m-breadcrumbs-item-link" href="javascript:;">
                        &nbsp;
                    </a>
                </li>
            </ul>
            <h1 class="m-product-detail-title">Y-Strainer</h1>


            <section class="area-wysiwyg m-product-detail-content">
                <p>Strainers are essential components in many industrial
                    processes that involve the transfer of fluids. They are
                    used to remove debris, particles, and impurities from the
                    flowing fluid to protect downstream equipment from
                    damage and clogging. Strainers come in various
                    designs, materials, and sizes to suit different
                    applications and flow rates.</p>
                <p>&nbsp;</p>
                <h2 class="page_title">Verito Strainer range includes the following types: </h2>
                <ul class="SGBulletList mt-2">
                    <li>Magnetic Strainer</li>
                    <li>Basket Straine</li>
                    <li>Y-Strainer</li>
                </ul>
                <?php include("inner-button.php");?>
            </section>
        </div>



        <div class="m-product-detail-nav-wrapper">
            <button class="m-product-detail-nav-arrow-left">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10"
                    height="18" viewBox="0 0 10 18">
                    <defs>
                        <path id="a-chevron-left"
                            d="M1.038 18a1.045 1.045 0 0 1-.734-1.78L7.494 9 .305 1.78a1.045 1.045 0 0 1 0-1.475 1.035 1.035 0 0 1 1.468 0l7.924 7.958a1.045 1.045 0 0 1 0 1.473l-7.924 7.958a1.03 1.03 0 0 1-.734.306z" />
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <use fill="#FFF" fill-rule="nonzero" transform="rotate(-180 5 9)"
                            xlink:href="#a-chevron-left" />
                    </g>
                </svg>
            </button>
            <div class="m-product-detail-nav">
                <?php 
                      $data = glob('img/Inner-pages-products/strainer/y-strainer/*.*');
                    ?>
                <?php
                       foreach($data as $p){
                    ?>

                <div class="m-product-detail-nav-outside">
                    <div class="m-product-detail-nav-inside">
                        <img alt="" src="<?php echo $p;?>">
                    </div>
                </div>
                <?php
                 }?>


            </div>
            <button class="m-product-detail-nav-arrow-right">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10"
                    height="18" viewBox="0 0 10 18">
                    <defs>
                        <path id="a-chevron-right"
                            d="M1.038 18a1.045 1.045 0 0 1-.734-1.78L7.494 9 .305 1.78a1.045 1.045 0 0 1 0-1.475 1.035 1.035 0 0 1 1.468 0l7.924 7.958a1.045 1.045 0 0 1 0 1.473l-7.924 7.958a1.03 1.03 0 0 1-.734.306z" />
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <use fill="#FFF" fill-rule="nonzero" xlink:href="#a-chevron-right" />
                    </g>
                </svg>
            </button>
        </div>

    </div>
    <div class="l-hero-block-rhs m-product-detail-image">
        <div class="m-product-detail-image-wrapper">
            <div class="m-product-detail-image-window">
                <?php 
                      $data = glob('img/Inner-pages-products/strainer/y-strainer/*.*');
                    ?>
                <?php
                       foreach($data as $p){
                    ?>


                <div class="m-product-detail-image-window-outside">
                    <div class="m-product-detail-image-window-inside">
                        <img alt="" src="<?php echo $p;?>">
                    </div>
                </div>
                <?php

                       }
                ?>

            </div>
        </div>


        <div class="m-product-detail-nav-warning">
            <!-- <p>All images representative only. Not all models shown.</p> -->
        </div>
        <div class="m-product-detail-nav-mobile-wrapper">
            <button class="m-product-detail-nav-mobile-arrow-left">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10"
                    height="18" viewBox="0 0 10 18">
                    <defs>
                        <path id="a-chevron-left"
                            d="M1.038 18a1.045 1.045 0 0 1-.734-1.78L7.494 9 .305 1.78a1.045 1.045 0 0 1 0-1.475 1.035 1.035 0 0 1 1.468 0l7.924 7.958a1.045 1.045 0 0 1 0 1.473l-7.924 7.958a1.03 1.03 0 0 1-.734.306z" />
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <use fill="#FFF" fill-rule="nonzero" transform="rotate(-180 5 9)"
                            xlink:href="#a-chevron-left" />
                    </g>
                </svg>
            </button>
            <div class="m-product-detail-nav-mobile">
                <?php 
                      $data = glob('img/Inner-pages-products/strainer/y-strainer/*.*');
                    ?>
                <?php
                       foreach($data as $p){
                    ?>

                <div class="m-product-detail-nav-outside">
                    <div class="m-product-detail-nav-inside">
                        <img alt="" src="<?php echo $p;?>">
                    </div>
                </div>
                <?php
                 }?>

            </div>
            <button class="m-product-detail-nav-mobile-arrow-right">
                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="10"
                    height="18" viewBox="0 0 10 18">
                    <defs>
                        <path id="a-chevron-right"
                            d="M1.038 18a1.045 1.045 0 0 1-.734-1.78L7.494 9 .305 1.78a1.045 1.045 0 0 1 0-1.475 1.035 1.035 0 0 1 1.468 0l7.924 7.958a1.045 1.045 0 0 1 0 1.473l-7.924 7.958a1.03 1.03 0 0 1-.734.306z" />
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <use fill="#FFF" fill-rule="nonzero" xlink:href="#a-chevron-right" />
                    </g>
                </svg>
            </button>
        </div>
    </div>
</div>
<div class="clearfix"></div>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>



<section class="m-product-detail l-hero-block-lhs1">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="container-fluid">
            <div class="row">
                <div class="page_title"><em>Specifications</em></div>
                <ul class="SGBulletList">
                    <li><b>Sizes: </b>1" to 48"</li>
                    <li><b> Materials of Construction: </b> Carbon steel, Stainless steel, Mild Steel</li>
                    <li><b>Mesh sizes:</b> 10 mesh to 400 mesh </li>
                    <li><b>Connection types:</b>Flanged, Threaded, Butt-weld</li>
                    <li><b>Pressure ratings:</b> ANSI Class 150 to 2500, PN10 to PN250</li>

                </ul>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="page_title"><em>Features and Benefits</em></div>
                <ul class="SGBulletList">
                    <li>Reliable protection for downstream equipment</li>
                    <li>Cost-effective solution for debris removal</li>
                    <li>Easy installation and maintenance</li>
                    <li>Wide range of sizes, materials, and designs</li>
                    <li>Can be customized to suit specific requirements</li>
                </ul>
            </div>
            <p>&nbsp;</p>
            <p>&nbsp;</p>

        </div>
    </div>
</section>
<!-- ===========product inner end============ -->
<?php include("footer.php");?>