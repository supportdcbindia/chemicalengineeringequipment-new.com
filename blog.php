<?php include "header.php"; ?>
<?php include "onload.php"; ?>
<!-- ===========breadcrumb start============ -->
<div class="heading-image">
    <img src="img/breadcrumb/about-us.jpg" alt="" />
    <div class="heading-image-inner">
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dosing Pumps</li>
            </ol>
        </nav>
    </div>
</div>



<style>
.wrapper-agigator-product .featurePositionImage {
    background: #fff;
    border: 1px solid #d4d4d436;
}

@media (min-width: 1024px) {
    .featurePositionImage video {
        height: 500px;
        width: 100%;
    }

}

@media (max-width: 768px) {
    .featurePositionImage video {

        width: 100%;
    }

}
</style>
<style>
.center-title p {
    text-align: justify;
}

.content-wrapper p {
    -webkit-line-clamp: 5;
    min-height: 180px;
    text-align: justify;
}

.center-title p {
    text-align: justify;
}
</style>


<!-- ===========breadcrumb   end============ -->
<section class="product-main-category">
  
    <div class="container-fluid">
        <div class="wrapper-agigator-product">

            <div class="row">


            <?php 
                        include('db.php');
                        $query = "Select id,title,description,image from latest_news where deleted_at IS NULL";
                        $data = mysqli_query($conn,$query);
                        foreach($data as $blog){
                    ?>


                <div class="col-lg-4 ">
                    <div class="featProductPositionWrap">
                        <div class="featProductPosition">
                            <div class="featurePositionImage">
                            <img src="upload/latest_news/image/<?=$blog['image']?>" alt="image"
                            class="img-rounded thumbnail img-responsive" style="min-height: 250px;max-height: 250px;">
                            </div>
                            <div class="content-wrapper">
                                <h5><?=$blog['title']?></h5>
                               


                                    <a class="btn-learn-more" href="blog-detail.php?id=<?=$blog['id']?>">Read More<span><i
                                    class="fa fa-chevron-right"></i></span></a>
                            

                            </div>

                        </div>
                    </div>
                </div>

                <?php } ?>
           
         
           
             
            </div>

        </div>

    </div>
</section>

<?php include("footer.php");?>