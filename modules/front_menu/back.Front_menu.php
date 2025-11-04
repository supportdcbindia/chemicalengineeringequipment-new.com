<?php
$seo_title = "Front Menu";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objMenu_types = Factory::getMenu_types();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);

        $objMenu_types->deleteMenu_types("id in (" . $_ckechIds . ")");


        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("Menu_types", "back", "list");
}


if ($dxa == "list") {

    $objFront_menu = Factory::getFront_menu();
    $sql = "1";
    $Front_menuList = $objFront_menu->getFront_menuList($sql);

    $objMenu_types = Factory::getMenu_types();
    $sql = "`deleted_at` IS NULL";
    $order = "id ASC";
    $Menu_typesList = $objMenu_types->getMenu_typesList($sql, $order);

    function MenuTreerender($parent_id = 0, $sub_mark = '', $menu_type_id)
    {
        $objFront_menu = Factory::getFront_menu();
        $sql = "parent = " . $parent_id . " AND menu_type_id = " . $menu_type_id;
        $order = "name ASC";
        $Front_menuList = $objFront_menu->getFront_menuList($sql, $order);
        if (count($Front_menuList) > 0) {
            foreach ($Front_menuList as $row) {
                echo '<option value="' . $row['id'] . '">' . $sub_mark . $row['name'] . '</option>';
                MenuTreerender($row['id'], $sub_mark . '&nbsp;&nbsp;&nbsp;', $menu_type_id);
            }
        }
    }

    function renderMenuItemrender($id, $label, $url)
    {
        // Model info
        $info = (object) array();
        $info->id = $id;
        $info->name = $label;
        $info->url = $url;

        // Menu Html
        $html = '<li class="dd-item dd3-item" data-id="' . $id . '" data-label="' . $label . '" data-url="' . $url . '">' .
            '<div class="dd-handle dd3-handle" ></div>
                    <div class="dd3-content">
                        <i class="fa fa-cube"></i>' . $label . '
                        
                        <button class="btn btn-xs btn-danger pull-right delete-btn" data-menu-id="' . $id . '">
                            <i class="fa fa-times"></i>
                        </button>
                        <a class="editMenuBtn btn btn-xs btn-success pull-right" info=\'' . json_encode($info) . '\'>
                            <i class="fa fa-edit"></i>
                        </a>
                    </div>';

        return $html;
    }

    function MenuTreeListrender($parent_id = 0, $menu_type_id)
    {
        $objFront_menu = Factory::getFront_menu();
        $sql = "parent = " . $parent_id . " AND menu_type_id = " . $menu_type_id;
        $order = "hierarchy ASC";
        $Front_menuList = $objFront_menu->getFront_menuList($sql, $order);
        $items = '';
        if (count($Front_menuList) > 0) {
            $items .= '<ol class="dd-list">';
            foreach ($Front_menuList as $row) {
                $items .= renderMenuItemrender($row['id'], $row['name'], $row['url']);
                $items .= MenuTreeListrender($row['id'], $menu_type_id);
                $items .= '</li>';
            }
            $items .= '</ol>';
        }
        return $items;
    }

    include("views/list.php");
} else if ($dxa == "ajaxMenuTree") {

    $menutree = MenuTree(0, '', $_POST['menu_type_id']);
    echo $menutree;
} else if ($dxa == "ajaxMenuList") {

    $menutreelist = MenuTreeList(0, $_POST['menu_type_id']);
    echo $menutreelist;
} else if ($dxa == "ajaxadd") {
    $objFront_menu = Factory::getFront_menu();
    $objFront_menu->setMenu_type_id($_POST['menu_type_id']);
    $objFront_menu->setName($_POST['name']);
    $objFront_menu->setUrl($_POST['url']);
    $objFront_menu->setParent($_POST['menu_type']);
    $objFront_menu->setHierarchy(0);
    $objFront_menu->setCreated_at(date("Y-m-d H:i:s"));
  	$objFront_menu->setUpdated_at(Null);
  
	
    $_validateOptions = true;
    if ($objFront_menu->validate($_validateOptions)) {
        if ($lastId = $objFront_menu->addFront_menu()) {

            $menutree = MenuTree(0, '', $_POST['menu_type_id']);
            $menutreelist = MenuTreeList(0, $_POST['menu_type_id']);
            // echo $menutreelist;
            $array['menutree'] = $menutree;
            $array['menutreelist'] = $menutreelist;

            echo json_encode($array);
        }
    } else {
        $html = Notification::displayErrorAjax();
        $array['notification'] = $html;
        echo json_encode($array);
    }
} else if ($dxa == "ajaxedit") {

    $objFront_menu = Factory::getFront_menu($_POST['menu_id']);
    $objFront_menu->setName($_POST['name']);
    $objFront_menu->setUrl($_POST['url']);

    $_validateOptions = true;
    if ($objFront_menu->validate($_validateOptions)) {
        if ($objFront_menu->updateFront_menu(array(), " id='" . $_POST['menu_id'] . "'")) {

            $menutree = MenuTree(0, '', $objFront_menu->getMenu_type_id());
            $menutreelist = MenuTreeList(0, $objFront_menu->getMenu_type_id());
            // echo $menutreelist;
            $array['menutree'] = $menutree;
            $array['menutreelist'] = $menutreelist;

            echo json_encode($array);
        }
    }
} else if ($dxa == "ajaxdelete") {

    $objFront_menuedit = Factory::getFront_menu();
    $where = "parent=" . $_POST['menuId'];
    $Front_menulist = $objFront_menuedit->getFront_menuList($where);

    if (!empty($Front_menulist)) {
        foreach ($Front_menulist as $front_menu) {
            $Front_menu_edit = Factory::getFront_menu($front_menu['id']);

            $checkFront_menuedit = Factory::getFront_menu();
            $where = "id=" . $Front_menu_edit->getParent();
            $Front_menu = $checkFront_menuedit->getFront_menuList($where);
            
            $parent = '';
            if(!empty($Front_menu)) {
                $parent = $Front_menu[0]['parent'];
            } else {
                $parent = 0;
            }

            $Front_menu_edit->setParent($parent);
            $Front_menu_edit->updateFront_menu(array(), " id='" . $front_menu['id'] . "'");
        }
    }

    $objFront_menu = Factory::getFront_menu($_POST['menuId']);
    $sql = 'id=' . $_POST['menuId'];
    $objFront_menu->deleteFront_menu($sql);

    $menutree = MenuTree(0, '', $objFront_menu->getMenu_type_id());
    $menutreelist = MenuTreeList(0, $objFront_menu->getMenu_type_id());
    // echo $menutreelist;
    $array['menutree'] = $menutree;
    $array['menutreelist'] = $menutreelist;

    echo json_encode($array);
} else if ($dxa == "menuupdate") {
    function update_hierarchy()
    {
        $parents = $_POST['menuJsonData'];
        //echo "<pre>";print_r($parents); exit;
        $parent_id = 0;
        for ($i = 0; $i < count($parents); $i++) {
            front_apply_hierarchy($parents[$i], $i + 1, $parent_id);
        }
        return $parents;
    }

    function front_apply_hierarchy($menuItem, $num, $parent_id)
    {
        $menu = Factory::getFront_menu($menuItem['id']);
        $menu->setParent($parent_id);
        $menu->setHierarchy($num);
        $menu->updateFront_menu(array(), " id='" . $menuItem['id'] . "'");


        if (isset($menuItem['children'])) {
            for ($i = 0; $i < count($menuItem['children']); $i++) {
                front_apply_hierarchy($menuItem['children'][$i], $i + 1, $menuItem['id']);
            }
        }
    }

    update_hierarchy();
}

// Common functions
function MenuTree($parent_id = 0, $sub_mark = '', $menu_type_id)
{
    $objFront_menu = Factory::getFront_menu();
    $sql = "parent = " . $parent_id . " AND menu_type_id = " . $menu_type_id;
    $order = "name ASC";
    $Front_menuList = $objFront_menu->getFront_menuList($sql, $order);
    $items = '';
    if (count($Front_menuList) > 0) {
        foreach ($Front_menuList as $row) {
            $items .= '<option value="' . $row['id'] . '">' . $sub_mark . $row['name'] . '</option>';
            $items .= MenuTree($row['id'], $sub_mark . '&nbsp;&nbsp;&nbsp;', $menu_type_id);
        }
    }

    return $items;
}

function renderMenuItem($id, $label, $url)
{
    // Model info
    $info = (object) array();
    $info->id = $id;
    $info->name = $label;
    $info->url = $url;

    // Menu HTML
    $html = '<li class="dd-item dd3-item" data-id="' . $id . '" data-label="' . $label . '" data-url="' . $url . '">' .
        '<div class="dd-handle dd3-handle" ></div>
                <div class="dd3-content">
                    <i class="fa fa-cube"></i>' . $label . '
                    <button class="btn btn-xs btn-danger pull-right delete-btn" data-menu-id="' . $id . '">
                        <i class="fa fa-times"></i>
                    </button>
                    <a class="editMenuBtn btn btn-xs btn-success pull-right" info=\'' . json_encode($info) . '\'>
                        <i class="fa fa-edit"></i>
                    </a>
                </div>';

    return $html;
}

function MenuTreeList($parent_id = 0, $menu_type_id)
{
    $objFront_menu = Factory::getFront_menu();
    $sql = "parent = " . $parent_id . " AND menu_type_id = " . $menu_type_id;
    $order = "hierarchy ASC";

    $Front_menuList = $objFront_menu->getFront_menuList($sql, $order);
    $items = '';
    if (count($Front_menuList) > 0) {
        $items .= '<ol class="dd-list">';
        foreach ($Front_menuList as $row) {
            $items .= renderMenuItem($row['id'], $row['name'], $row['url']);
            $items .= MenuTreeList($row['id'], $menu_type_id);
            $items .= '</li>';
        }
        $items .= '</ol>';
    }
    return $items;
}
