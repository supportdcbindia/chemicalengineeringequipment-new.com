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
                <li class="breadcrumb-item active" aria-current="page">Bag Filter</li>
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
            <h1 class="m-product-detail-title">Bag Filter</h1>


            <section class="area-wysiwyg m-product-detail-content">
               
            <p>Our Bag Filter is a highly efficient filtration solution designed to meet the diverse needs of industrial and commercial applications. With its advanced design and superior performance, it effectively removes impurities, dust, and particulate matter from air or liquid streams, ensuring cleaner and safer processes.</p>


                <p>&nbsp;</p>
                <h2 class="page_title">Specifications: </h2>
                <ul class="SGBulletList mt-2">
                    <li>Material: High-quality stainless steel construction for durability and corrosion resistance.</li>
                    <li>Filter Media: Wide range of filter media options including polyester, polypropylene, nylon, and more, tailored to specific application requirements.</li>
                    <li>Filtration Efficiency: Achieves high-efficiency filtration ranging from 1 micron to 200 microns.</li>
                    <li>Flow Rate: Customizable flow rates to accommodate varying throughput demands.</li>
                    <li>Operating Temperature: Suitable for operation in a wide range of temperatures, ensuring versatility across industries.</li>
                    <li>Pressure Rating: Designed to withstand high-pressure environments, enhancing reliability and longevity.</li>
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
                      $data = glob('img/Inner-pages-products/strainer/bag-filter/*.*');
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
                      $data = glob('img/Inner-pages-products/strainer/bag-filter/*.*');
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
                      $data = glob('img/Inner-pages-products/strainer/bag-filter/*.*');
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
                <div class="page_title"><em>Features</em></div>
                <ul class="SGBulletList">
                    <li><b>Versatile Design:</b> Our Bag Filter is available in various sizes and configurations to suit different industrial processes, making it adaptable to diverse applications.</li>
                    <li><b>Easy Installation:</b> Simple and straightforward installation process, minimizing downtime and facilitating quick integration into existing systems.</li>
                    <li><b>Efficient Filtration:</b> Utilizes advanced filtration technology to effectively capture contaminants and ensure clean air or liquid output, promoting operational efficiency.</li>
                    <li><b>Low Maintenance:</b> Requires minimal maintenance, reducing operational costs and enhancing overall productivity.</li>
                    <li><b>Robust Construction:</b> Constructed from high-quality materials, our Bag Filter offers exceptional durability and longevity, even in demanding environments.</li>
                    <li><b>Customization Options:</b> Tailored solutions available to meet specific application requirements, including custom sizes, materials, and configurations.</li>
                    <li><b>Compliance:</b> Manufactured in accordance with industry standards and regulations, ensuring compliance with quality and safety requirements.</li>

                </ul>
            </div>
            <p>&nbsp;</p>
            <div class="row">
                <div class="page_title"><em>Benefits</em></div>
                <ul class="SGBulletList">
                    <li><b>Improved Product Quality:</b> By removing impurities and contaminants from air or liquid streams, our Bag Filter helps maintain product quality and consistency, enhancing customer satisfaction. </li>
                    <li><b>Enhanced Worker Safety:</b> Cleaner air in industrial environments promotes a healthier and safer workplace for employees, reducing the risk of respiratory issues and other health concerns. </li>
                    <li><b>Cost Savings:</b> The efficient filtration provided by our Bag Filter reduces the need for costly maintenance and replacement of equipment downstream, resulting in significant cost savings over time. </li>
                    <li><b>Environmental Sustainability:</b> By minimizing emissions and reducing the release of pollutants into the environment, our Bag Filter supports sustainable manufacturing practices, aligning with corporate responsibility initiatives. </li>
                   
                </ul>
            </div>
            <p>&nbsp;</p>
            <p>&nbsp;</p>

        </div>
    </div>
</section>
<!-- ===========product inner end============ -->
<?php include("footer.php");?>