<?php
$seo_title = "Manage End Product";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objEnd_products = Factory::getEnd_products();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objEnd_products->deleteQuote_requests("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("end_products", "back", "list");
}

if ($dxa == "list") {

    $objEnd_products = Factory::getEnd_products();
    $sql = "1=1";
    $end_productsList = $objEnd_products->getEnd_productsList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objEnd_products = Factory::getEnd_products();

    if ($_POST) {

        $objEnd_products->setImage($_FILES['image']);
        $objEnd_products->setname($_POST['name']);
        $objEnd_products->setSortorder($_POST['sortorder']);
        $objEnd_products->setCreated_at(date("Y-m-d H:i:s"));
        $objEnd_products->setDeleted_at(NULL);
        $objEnd_products->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/end_products/image/");
            if ($res['1'] == "") {
                $objEnd_products->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objEnd_products->validate($_validateOptions)) {
            if ($lastId = $objEnd_products->addEnd_products()) {
                Notification::pushMessage("End Product has been added successfully");
                Redirect::to("end_products", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objEnd_products = Factory::getEnd_products($_GET['id']);

    if ($_POST) {

        $objEnd_products->setImage($objEnd_products->getImage());
        $objEnd_products->setname($_POST['name']);
        $objEnd_products->setSortorder($_POST['sortorder']);
        $objEnd_products->setCreated_at(date("Y-m-d H:i:s"));
        $objEnd_products->setDeleted_at(NULL);
        $objEnd_products->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();

        
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/end_products/image/");
            if ($res['1'] == "") {
                $objEnd_products->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objEnd_products->validate($_validateOptions)) {
            if ($objEnd_products->updateEnd_products(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("End Product has been updated successfully");
                Redirect::to("end_products", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objEnd_products = Factory::getEnd_products($_GET['id']);
    $objEnd_products->setDeleted_at(date("Y-m-d H:i:s"));
    $objEnd_products->updateEnd_products(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("end Product has been deleted successfully.");
    Redirect::to("end_products", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objEnd_products = Factory::getEnd_products($_GET['id']);
    $sql = "1=1";
    $end_productsList = $objEnd_products->getEnd_productsList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'image',
        'name',
        'sortorder',
    );

    $objEnd_products = Factory::getEnd_products();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR sortorder LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $end_productsList = $objEnd_products->getEnd_productsList($sql);
    $totalFiltered = count($end_productsList);
    $totalData = count($end_productsList);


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

    $end_productsList = $objEnd_products->getEnd_productsList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($end_productsList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("end_products", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("end_products", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("end_products", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . strip_tags($row['name']) . '</a>';
        $nestedData[] = $row["sortorder"];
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
