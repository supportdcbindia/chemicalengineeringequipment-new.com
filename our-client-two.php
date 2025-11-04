<?php include "header.php"; ?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/clients.jpg" alt="" />
    <div class="heading-image-inner">
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Our Clients</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ===========breadcrumb   end============ -->
<div class="page-section section-three-columns bg-white padding-top padding-bottom">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="center-title" style="padding-left: 15px; padding-bottom:20px">
                    <div class="page_title"><em>Clients</em></div>
                </div>
                <?php
                $nb_elem_per_page = 50;
                $page = isset($_GET['page']) ? intval($_GET['page'] - 1) : 0;
                $data = glob("img/our-clients/client/*.*");
                $number_of_pages = intval(count($data) / $nb_elem_per_page) + 1;
                ?>
                <?php
                foreach (array_slice($data, $page * $nb_elem_per_page, $nb_elem_per_page) as $p) {
                  
                ?>
                    <div class="col-md-3 col-sm-3 col-xs-12">
                        <div class="client-img-wrapper">
                        <a class="fancybox thumbnail" data-fancybox="gallery" rel="gallery1" href="<?php echo $p; ?>">
                            <img src="<?php echo $p; ?>" alt="image" class="img-rounded img-responsive">
                        </a>
                        <div class="client-name">
                            
                            <?php 
                                $img = explode("/",str_replace('.jpg',' ',$p)); 
                                echo $img[count($img)-1];
                            ?>
                        </div>
                        </div>
                      
                    </div>
                <?php
                }
                ?>
            </div>
            <div class="col-sm-12">
                <div class="center-title" style="padding-left: 15px; padding-bottom:20px">

                    <div class="page_title"><em>Consultant</em></div>
                </div>
                <?php
                $nb_elem_per_page = 50;
                $page = isset($_GET['page']) ? intval($_GET['page'] - 1) : 0;
                $data = glob("img/our-clients/Consultant/*.*");
                $number_of_pages = intval(count($data) / $nb_elem_per_page) + 1;
                ?>
                <?php
                foreach (array_slice($data, $page * $nb_elem_per_page, $nb_elem_per_page) as $p) {
                ?>
                    <div class="col-md-3 col-sm-3 col-xs-12">
                    <div class="client-img-wrapper">
                        <a class="fancybox thumbnail" data-fancybox="gallery" rel="gallery1" href="<?php echo $p; ?>">
                            <img src="<?php echo $p; ?>" alt="image" class="img-rounded img-responsive">
                        </a>
                        <div class="client-name">
                            
                            <?php 
                                $img = explode("/",str_replace('.jpg',' ',$p)); 
                                echo $img[count($img)-1];
                            ?>
                        </div>
                    </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>