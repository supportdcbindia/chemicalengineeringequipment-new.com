<?php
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

    $machineCate_name = str_replace('-', ' ', $urlArray[3]);
    $category_slug = ucwords($machineCate_name);

    $ProductCategory =  Factory::getProduct_categories();
    $sql = "`name`='".$category_slug."' AND `deleted_at` IS NULL";
    $order = 'sortorder asc';
    $body = $ProductCategory->getProduct_categoriesList($sql, $order);

    if (!empty($body)) {
        $Products =  Factory::getProducts();
        $sql = '`category`=\'["'. $body[0]['id'] .'"]\'  AND `deleted_at` IS NULL';
        $order = 'tmp_sort asc';
        $product = $Products->getProductsList($sql, $order);

        $category =  Factory::getProduct_categories();
        $sql = "`deleted_at` IS NULL";
        $order = 'sortorder asc';
        $category = $category->getProduct_categoriesList($sql, $order);

        $End_Product =  Factory::getEnd_products();
		$sql = "`deleted_at` IS NULL";
		$order = 'sortorder asc';
		$End_Product = $End_Product->getEnd_productsList($sql, $order);

        $machineseries =  Factory::getMachine_series();
        $sql = "`deleted_at` IS NULL";
        $order = 'sortorder asc';
        $Machine_Series = $machineseries->getMachine_seriesList($sql, $order);

        $category_seo_title = [
            1 => 'Paper Stationery Machinery | Line O Matic', //'paper-stationery-machinery'
            2 => 'Paper Converting Machinery | Line O Matic', //'paper-converting-machinery'
            3 => 'Packaging Machinery | Line O Matic', //'packaging-machinery'
            4 => 'Other Attachments | Line O Matic', //'other-attachments'
            5 => 'Printing Machinery | Line O Matic' // printing-machinery
        ];
        $category_seo_description = [
            1 => 'Enjoy excellence with our premium packing equipment. We have the best option for your business, including sealing tools and shrink wraps. Visit our selection right away to enhance your packaging practices.', //'paper-stationery-machinery'
            2 => 'Explore our range of paper converting machinery to find the perfect solution for your business. From the FSS to the Terra, we have machines to meet your needs. Contact us today!', //'paper-converting-machinery'
            3 => 'Explore top-quality packaging machinery at Lineomatic. Enhance efficiency with our advanced solutions. Discover your ideal packaging solution today!', //'packaging-machinery'
            4 => 'Discover a wide range of high-quality attachments for your paper converting and packaging machinery. Browse our collection of other attachments now.', //'other-attachments'
            5 => 'Discover cutting-edge printing machinery at Lineomatic. Elevate your printing processes with our high-performance solutions. Find your perfect fit now!' // printing-machinery
        ];

        $seoarr['seo_title'] = $category_seo_title[$body[0]['id']];
        $seoarr['meta_title'] = $category_seo_title[$body[0]['id']];
        $seoarr['meta_description'] = $category_seo_description[$body[0]['id']];
        $seoarr['seo_title'] = $category_seo_title[$body[0]['id']];
        $seoarr['seo_keyword'] = $category_seo_description[$body[0]['id']];

        // $seoarr = json_decode(json_encode($seoarr), FALSE);

        $page_data = array(
            'menu' => $menu,
            'f_menu' => $f_menu,
            'product' => $product,
            'fo_menu' => $fo_menu,
            'categorys' => $category,
            'urlname' => $category_slug,
            'End_Product' => $End_Product,
            'Machine_Series' => $Machine_Series,
            // Nathan 30 01 2023
            'SEO' => $seoarr,
            'SEO_title' => $seoarr['seo_title'],
        );
        include('machinecategorypage.php');
    } else {
        echo "Cateory - Page not found";
        // return redirect('/', 301);
        exit();
    }

?>