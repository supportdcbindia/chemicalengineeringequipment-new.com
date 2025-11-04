var sakthi=(function(){
  return{   
  
  stickyHead:function(){
      var previousScroll = 0;
      $(window).scroll(function(){
         var currentScroll = $(this).scrollTop();
         if (currentScroll > previousScroll){
              $(".top_head").addClass("sticky");
         } else {
           $(".top_head").removeClass("sticky");
         }
    });
    },
  
  backTop: function(){
      $(window).scroll(function () {
      if ($(this).scrollTop() > 100) {
        $('.backTop').fadeIn();
      } else {
        $('.backTop').fadeOut();
      }
    });
    // scroll body to 0px on click
      $('.backTop a').click(function () {
        $('body,html').animate({
          scrollTop: 0
        }, 1100);
        return false;
      });
   
    },    
    

    main_menu: function() {          
     
      $(".mBmW a.open").on("click", function() {
          $(".mainNav").toggleClass("open close");
          setTimeout(function() {
              $(".mBmW a").toggleClass("open active");
              $(".navOl").toggleClass("open close")
          }, 600)
      });
      
      $(".mainNav>ul").css({
          height: $(".mainNav").height() + "px"
      });

      $(window).resize(function() {
          $(".mainNav>ul").css({
              height: $(".mainNav").height() + "px"
          })
      });

      $(".mainNav>ul").css("overflow-y", "auto");
      $(".mainNav>ul").css("overflow-x", "hidden");

      $(".mainNav>ul").niceScroll({
          cursorwidth: "8px",
          cursorcolor: "#13bcd7",
          cursorborder: "medium",
          cursorborderradius: "0",
          zindex: "1999",
          touchbehavior: !1,
          gesturezoom: !0
      });            
  },

    hm_client:function(){
     $("#client_logo").owlCarousel({
        items : 6, //10 items above 1000px browser width
        itemsDesktop : [1024,6], //5 items between 1000px and 901px
        itemsDesktopSmall : [900,4], // betweem 900px and 601px
        itemsTablet: [670,2], //2 items between 600 and 0
        itemsMobile : [380,1], // itemsMobile disabled - inherit from itemsTablet option
        navigation : true,
        pagination : false,
        autoPlay: 3000,
        //autoPlay: false,
      }); 
	  $("#product_img").owlCarousel({
        items : 4, //10 items above 1000px browser width
        itemsDesktop : [1024,6], //5 items between 1000px and 901px
        itemsDesktopSmall : [900,4], // betweem 900px and 601px
        itemsTablet: [670,2], //2 items between 600 and 0
        itemsMobile : [380,1], // itemsMobile disabled - inherit from itemsTablet option
        navigation : true,
		
        pagination : false,
        //autoPlay: 3000,
        autoPlay: true,
		
		
		
		
      });  
	  
    }, 

    swing:function(){
     $("#swing_check").owlCarousel({
        items : 1, //10 items above 1000px browser width
        itemsDesktop : [1024,1], //5 items between 1000px and 901px
        itemsDesktopSmall : [900,1], // betweem 900px and 601px
        itemsTablet: [670,1], //2 items between 600 and 0
        itemsMobile : [380,1], // itemsMobile disabled - inherit from itemsTablet option
        navigation : false,
        pagination : false,
        autoPlay: 3000,
        //autoPlay: false,
      }); 
    },  


  } //return end


  
})();

