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

$home =  Factory::getPages();
$sql = "id=1";
$home = $home->getPagesList($sql);

$body = $home[0]['desc_1'];

preg_match_all("/\[[^\]]*\]/", $body, $matches);
foreach ($matches[0] as $key => $value) {
    // echo $value; exit;
    $analized_string = analize_string($value);
    if ($analized_string['type'] == 'widget') {
        $temp = make_widget($analized_string['full_keyword']);
        $body = str_replace($value, $temp, $body);
    } elseif ($analized_string['type'] == 'staticblock') {
        $temp = make_static_block($analized_string['full_keyword']);
        $body = str_replace($value, $temp, $body);
    }
}

// $arr = [];
$page_data = array(
    'menu' => $menu,
    'f_menu' => $f_menu,
    'body' => $body,
    'fo_menu' => $fo_menu,
    'page' => $home[0],
    // Nathan 30 01 2023
    'SEO' => $home[0],
);

include('default.php');