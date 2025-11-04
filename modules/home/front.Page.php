<?php

// include('exhibition.php');

$menu =  Factory::getFront_menu();
$sql = "menu_type_id=1 AND parent=0";
$order = "hierarchy asc";
$menu = $menu->getFront_menuList($sql, $order);

$f_menu =  Factory::getFront_menu();
$sql = "menu_type_id=2 AND parent=0";
$order = "hierarchy asc";
$f_menu = $f_menu->getFront_menuList($sql, $order);

$fo_menu =  Factory::getFront_menu();
$sql = "menu_type_id=3 AND parent=0";
$order = "hierarchy asc";
$fo_menu = $fo_menu->getFront_menuList($sql, $order);

$slug = $urlArray[2];

$home =  Factory::getPages();
$sql = "`slug`='".$slug."'";
$home = $home->getPagesList($sql);


if(count($home) <= 0){
    $home =  Factory::getPages();
$sql = "`slug`='/'";
$home = $home->getPagesList($sql);
}


if (!empty($home)) {
    $home = $home[0];
    if ($home['image_1'] != "") {
        $pageImagePath = SITEURL.'upload/pages/image/'.$home['image_1'];
    } else {
        $pageImagePath = '';
    }
    if ($home['page_class'] == '' && $home['banner_video_url'] == '' && $home['banner_html'] == '') {
        $body = $home['desc_1'];
    } elseif ($home['banner_html'] != '') {
        $body = '<section class="services-inner-banner"  style="background: url(\'/upload/pages/image/' .$home['image_1'] . '\') no-repeat;background-size: cover;">
        <div class="wrapper">
            ' . $home['banner_html'] . '
        </div>
    </section>' . $home['desc_1'];
    } elseif ($home['banner_video_url'] != '') {
        $body = '<section id="content" class="inner-page ' . $home['page_class'] . '">
        <div class="inner-banner" style="background: url(/upload/pages/image/'.$home['image_1'] . ') no-repeat;background-size: cover;">
            <div class="inner-banner-wrap">	
                <div class="wrapper clearfix">
                    <div class="ibanner-left wow fadeInUp" data-wow-delay="0.2s">
                        <h1 class="page-title">' . $home['sub_title'] . '</h1>	
                    </div>
                    <div class="ibanner-right wow fadeInUp" data-wow-delay="0.4s">
                        <a class="video-play-btn popup-machines-video" href="#company-video-popup"></a>
                    </div>
                    <div id="company-video-popup" class="zoom-anim-dialog mfp-hide">
                        <iframe width="560" height="315" src="' . $home['banner_video_url'] . '" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>' . $home['desc_1'] . '</section>';
    } else {
        $body = '<section id="content" class="inner-page ' . $home['page_class'] . '">
        <div class="inner-banner blue-overlay" style="background: url(/upload/pages/image/'.$home['image_1'] . ') no-repeat;background-size: cover;">
            <div class="inner-banner-wrap">	
                <div class="wrapper clearfix">
                    <div class="ibanner-full text-center wow fadeInUp" data-wow-delay="0.2s">
                        <h1 class="page-title">' . $home['sub_title'] . '</h1>
                    </div>
                </div>
            </div>
        </div>' . $home['desc_1'] . '</section>';
    }

    preg_match_all("/\[[^\]]*\]/", $body, $matches);
    foreach ($matches[0] as $key => $value) {
        $analized_string = analize_string($value);
        if ($analized_string['type'] == 'widget') {
            $temp = make_widget($analized_string['full_keyword']);
            $body = str_replace($value, $temp, $body);
        } elseif ($analized_string['type'] == 'staticblock') {
            $temp = make_static_block($analized_string['full_keyword']);
            $body = str_replace($value, $temp, $body);
        }
    }

    $pages_array = ['Privacy', 'Spare Parts', 'Company', 'Contact', 'Media', 'Gallery', 'Customer Service', 'infrastructure', 'Quality Policy', 'Sitemap', 'Automation', 'Exhibition', 'Machine'];

    $seo_title = (in_array($home['title'], $pages_array)) ? $home['seo_title'] : "Line O Matic Graphic Industries - " . $home['seo_title'];
    
    $page_data = array(
        'menu' => $menu,
        'f_menu' => $f_menu,
        'body' => $body,
        'fo_menu' => $fo_menu,
        'page' => $home,
        // Nathan 30 01 2023
        'SEO' => $home,
        'SEO_title' => $seo_title,
    );

    // echo "<pre>"; print_r($arr['body']); exit;

    include('page.php');
} else if ($slug == 'widget') {
    
    include('widget_testing.php');

} else if ($slug == 'career') {

    $body = '';

    $objJob_posting = Factory::getJob_posting();
    $sql = "`status`=1 AND `deleted_at` IS NULL";
    $order = "id asc";
    $job_postingList = $objJob_posting->getJob_postingList($sql, $order);

    // Nathan 30 01 2023
    $seoarr = [];
    $seoarr['seo_title'] = 'Career | Line O Matic';
    $seoarr['meta_title'] = 'Career | Line O Matic';
    $seoarr['meta_description'] = 'Line O Matic believes that our employees are our greatest assets. Discover how we provide career development and learning opportunities tailored to your needs. Join our team today.';
    $seoarr['seo_keyword'] = '';

    // $seoarr = json_decode(json_encode($seoarr), FALSE);

    $page_data = array(
        'body' => $body,
        'menu' => $menu,
        'f_menu' => $f_menu,
        'fo_menu' => $fo_menu,
        'SEO' => $seoarr,
        'job_postingList' => $job_postingList
    );

    include('careerpage.php');
} else {
    echo "Redirection to root 301"; exit;
    // header("Location: /", true, 301);
    // exit();
}

