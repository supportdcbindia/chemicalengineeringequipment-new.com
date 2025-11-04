<?php include("header.php");?>

<!-- ===========breadcrumb start============ -->

<div class="heading-image">
    <img src="img/breadcrumb/career.jpg?ver=1.2" width="1920" height="547" alt="" />

    <div class="heading-image-inner">
        <nav aria-label="breadcrumb" class="breadcrumb-bg">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>

                <li class="breadcrumb-item active" aria-current="page">Gallery</li>
            </ol>
        </nav>
    </div>
</div>

<!-- ===========breadcrumb   end============ -->

<section class="industries-we-serve-sec">
    <div class="container">
        <div class="row">
         <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12 contact-info">
            <ul>
               <li>
                  <div class="icon-box">
                     <i class="fa fa-map-marker"></i>
                  </div>
                  <div class="text-box">
                    <p><b>Verito Engineering Private Limited.</b></p>
                     <p>Plot No-02 ,Verito  Tower  Near Express <br> Highway, Ramol Garnala, Vatva GIDC,<br> Phase-IV, Ahmedabad-382449. <br> Gujarat, India.</p>
                  </div>
               </li>
               <li>
                  <div class="icon-box">
                     <i class="fa fa-phone"></i>
                  </div>
                  <div class="text-box">
                     <p><a href="tel:+919265419413" onclick="gtag('event', 'send', { 'event_category': 'click on Mobile', 'event_action': 'Mobile', 'event_label': '+91 92654 19413' });">+91 92654 19413</a></p>
                  </div>
               </li>
               <li>
                  <div class="icon-box">
                     <i class="fa fa-envelope-o"></i>
                  </div>
                  <div class="text-box">
                     <p><a href="mailto:verito.hr@veritoengineering.com" onclick="gtag('event', 'send', { 'event_category': 'click on mail', 'event_action': 'mailto', 'event_label': 'verito.hr@veritoengineering.com' });">verito.hr@veritoengineering.com</a></p>
                  </div>
               </li>
            </ul>
         </div>
         <div class="col-md-7 col-sm-7 col-xs-12">
            <div class="p-a30 bg-gray clearfix radius-sm">
               <h3 class="m-b10">Join Us</h3>
               <div class="dzFormMsg"></div>
               <form class="form-horizontal form5 my-custom-modal" action="career-action.php" method="post" novalidate="novalidate" enctype="multipart/form-data">
                 
                  <div class="form-group has-feedback">
                     <input name="name" id="name" type="text" placeholder="Name" class="form-control">
                  </div>
                  <div class="form-group has-feedback">
                     <input name="email" id="email" type="text" placeholder="E-Mail Address" class="form-control">
                  </div>
                  <div class="form-group has-feedback">
                     <input name="city" id="city" type="text" placeholder="City" class="form-control">
                  </div>
                  <div class="form-group has-feedback">
                     <input name="number" id="number" type="tel" placeholder="Phone" maxlength="10" minlength="10" class="form-control number21">
                  </div>
                  <div class="form-group has-feedback">
                     <div class="levv_inn career-page-custom">
                        <label for="file-upload" class="custom-file-upload">
                           <i class="fa fa-cloud-upload iclass"></i>Upload Resume
                        </label>
                        <input id="file-upload" class="form-control" name="userFile" type="file">
                     </div>
                  </div>
                  <div class="form-group has-feedback">
                     <textarea class="form-control" name="message" id="message" placeholder="Requirement"></textarea>
              
                  </div>
                  <div class="form-group has-feedback">
                     <div class="row">
                        <div class="col-md-8 ">
                           <input name="captcha" id="captcha" placeholder="Captcha Code" class="form-control" type="text">
                    
                        </div>
                        <div class="col-md-4">
                           <img src="captcha.php" style="float:left;margin-top: 5px;margin-bottom: 15px;">
                        </div>
                     </div>
                  </div>
                  <div class="form-group has-feedback">
                     <div class="col-md-3 col-sm-3 col-xs-12 px-0">
                        <input name="submit" class="submit submit class-submit dark-submit" type="submit" value="SUBMIT">
                     </div>
                  </div>
               </form>
            </div>
         </div>
      </div>
    </div>
</section>
<?php include("footer.php");?>
