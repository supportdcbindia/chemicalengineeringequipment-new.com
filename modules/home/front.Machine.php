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
$bodycat = $ProductCategory->getProduct_categoriesList($sql, $order);

//$product = \App\Models\Product::where('slug',$id)->with(['image_path','videothumb_path'])->first();
if ($bodycat == '') {
    // Nathan 30 01 2023
    echo 'Product - 404 Page not found';
    // return redirect('/', 301);
    exit();
}

$Products =  Factory::getProducts();
$sql = '`slug`="'.$urlArray[4].'" AND '.' `category`=\'["'. $bodycat[0]['id'] .'"]\'  AND `deleted_at` IS NULL';
$order = 'tmp_sort asc';
$product = $Products->getProductsList($sql, $order);
// $product = \App\Models\Product::where(['slug' => $id, 'category' => '["' . $bodycat->id . '"]'])->orWhere('slug', str_replace('-', '_', $id))->orWhere('slug', str_replace('_', '-', $id))->with(['image_path', 'videothumb_path'])->first();

// echo "<pre>"; print_r($product); exit;

if (!empty($product)) {
    $product = $product[0];
    $body = '';
    $page_data = array(
        'menu' => $menu,
        'f_menu' => $f_menu,
        'product' => $product,
        'fo_menu' => $fo_menu,
        // Nathan 30 01 2023
        'SEO' => $product,
    );
    include('machinepage.php');
} else {
    // Nathan 30 01 2023
    // return redirect('/', 301);
    echo '404 Page not found';
    exit();
}

?>