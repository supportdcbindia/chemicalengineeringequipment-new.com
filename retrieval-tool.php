<?php include("header.php");?>
<?php include("onload.php");?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
<img src="img/breadcrumb/injectors.jpg" alt="" />
    <div class="heading-image-inner">
        <!-- <h1 class="heading-h1">Diaphragm Valve </h1> -->
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="our-products.php">Our Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">Retrieval Tool</li>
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
            <h1 class="m-product-detail-title">Retrieval Tool</h1>

            <section class="area-wysiwyg m-product-detail-content">
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <p>This retrieval tool for an injection quill is specifically engineered to eliminate the
need to depressurize or divert the process line fluid while retrieving the quill. This
can be useful when dealing with chemicals that are prone to clogging, such as sodium
hypochlorite, ammonia, and polymer.<br /><br />
This feature is particularly valuable in scenarios where the preservation of specific
pressure levels is crucial for the proper functioning and integrity of the system. The
tool's dual functionality enhances operational efficiency and safety in processes that
demand precise pressure control.</p>
                <p>&nbsp;</p>
                <?php include("button-injection-quills.php");?>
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
                      $data = glob('img/Inner-pages-products/injector/retrieval-tool/*.*');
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
                      $data = glob('img/Inner-pages-products/injector/retrieval-tool/*.*');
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
                      $data = glob('img/Inner-pages-products/injector/retrieval-tool/*.*');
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
<section class="m-product-detail l-hero-block-lhs1 mb-40">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="container-fluid">
            <div class="row">
                <div class="page_title"><em>Specifications</em></div>
                <ul class="SGBulletList">

                    <li><b>Type:</b> Tee Type, Retrievable, Access Fitting</li>
                    <li><b>Material Of Construction:</b> SS304, SS304L, SS316, SS316L, Super Duplex Stainless Steel, Hast Alloy, Inconel Alloy, Special Alloy.</li>
                    <li><b>Operating Pressure:</b> 0 - 250 Bar Max.</li>
                    <li><b>Design Temp:</b> -20℃ to 200℃</li>
                    <li><b>Certificates:</b>
(I) Type 3.1 - EN10204 For Pressure Containing Parts
(II) Type 2.2- EN10204 For Non-Pressure Containing Parts + Gaskets, Seals, Cover,
Etc.</li>
<li><b>Maximum Pipe Line Size:</b> designed upto 40”</li>
<li><b>Retrieval Tool Overall Length:</b> designed upto 2800 mm</li>
<li><b>Code Compliant:</b> ASME, code B31.3, ISO</li>
                </ul>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="page_title"><em>Features</em></div>
                <ul class="SGBulletList">

                    <li>Can be used with multiple injection quill</li>
<li>Top-Wheel Manipulation to Allow Safe Operation.</li>
<li>Compact design to allow retrieval in minimum clearance areas.</li>
<li>Lightweight construction for single person operation.</li>
<li>Ensures effective sealing when closing the valve, preventing leaks and maintaining
the integrity of the system.</li>
<li>Engineered to handle high pressure ratings</li>
<li>Incorporates safety features such as locking mechanisms to prevent accidental
releases and ensure secure operation.</li>

                </ul>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="page_title"><em>Application</em></div>
                <ul class="SGBulletList">

                    <li>Oil & Gas</li>
                    <li>Pharmaceuticals</li>
                    <li>Power</li>
                    <li>Chemicals & Fertilizers</li>
                    <li>Paper Industries</li>
                    <li>Water, Waste Water, Sewage</li>
                    <li>Petrochemicals</li>
                    <li>Food & Beverages</li>

                </ul>
            </div>


        </div>
    </div>
</section>


<!-- ===========product inner end============ -->
<?php include("footer.php");?>