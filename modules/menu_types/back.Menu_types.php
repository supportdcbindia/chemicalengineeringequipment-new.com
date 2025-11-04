<?php
$seo_title = "Manage Menu Types";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objMenu_types = Factory::getMenu_types();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);

        $objMenu_types->deleteMenu_types("id in (" . $_ckechIds . ")");


        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("menu_types", "back", "list");
}


if ($dxa == "list") {

    $objMenu_types = Factory::getMenu_types();
    $sql = " `deleted_at` IS NULL";

    $Menu_typesList = $objMenu_types->getMenu_typesList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objMenu_types = Factory::getMenu_types();


    if ($_POST) {

        $objMenu_types->setName($_POST['name']);
        $objMenu_types->setCreated_at(date("Y-m-d H:i:s"));
        $objMenu_types->setDeleted_at(Null);
        $objMenu_types->setUpdated_at(Null);


        $_validateOptions = true;



        if ($objMenu_types->validate($_validateOptions)) {
            if ($lastId = $objMenu_types->addMenu_types()) {
                Notification::pushMessage("Menu Type has been added successfully");
                Redirect::to("menu_types", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMenu_types = Factory::getMenu_types($_GET['id']);
    if ($_POST) {

        $objMenu_types->setName($_POST['name']);
        $objMenu_types->setUpdated_at(date("Y-m-d H:i:s"));


        $_validateOptions = array('duplicatekey' => true);


        if ($objMenu_types->validate($_validateOptions)) {

            if ($objMenu_types->updateMenu_types(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Menu Type has been updated successfully");
                Redirect::to("menu_types", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


    $objMenu_types = Factory::getMenu_types($_GET['id']);
    $objMenu_types->setDeleted_at(date("Y-m-d H:i:s"));
    $objMenu_types->updateMenu_types(array(), " id = '" . $_GET['id'] . "' ");




    Notification::pushMessage("Menu Type has been deleted successfully.");
    Redirect::to("menu_types", "back", "list");
} else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $objMenu_types = Factory::getMenu_types($_GET['id']);
    $sql = "1=1";
    $Menu_typesList = $objMenu_types->getMenu_typesList($sql);

    include("views/view.php");
} else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'name'


    );


    $objMenu_types = Factory::getMenu_types();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( id LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR name LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $menu_typesList = $objMenu_types->getMenu_typesList($sql);
    $totalFiltered = count($menu_typesList);
    $totalData = count($menu_typesList);


    if (isset($requestData['order'][1])) {
        $order_by = $columns[$requestData['order'][1]['column']] . " " . $requestData['order'][0]['dir'];
    } else {
        $order_by = "id desc";
    }

    if (isset($requestData['start'])) {
        $start = $requestData['start'];
    } else {
        $start = 0;
    }

    if (isset($requestData['length'])) {
        $length = $requestData['length'];
    } else {
        $length = 0;
    }

    $Menu_typesList = $objMenu_types->getMenu_typesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($Menu_typesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("menu_types", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("menu_types", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("menu_types", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';
            
        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row["id"];
        $nestedData[] = '<a href="' . $_view . '" >' . $row["name"] . '</a>';
        $nestedData[] = $_actionHTML;

        $data[] = $nestedData;
    }

    $json_data = array(
        "draw"            => intval($requestData['draw']),
        "recordsTotal"    => intval($totalData),
        "recordsFiltered" => intval($totalFiltered),
        "data"            => $data
    );

    echo json_encode($json_data);
}
