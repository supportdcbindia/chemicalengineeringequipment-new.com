<?php
$seo_title = "Manage Unit wise feature";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objUnit_wise_features = Factory::getUnit_wise_features();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objUnit_wise_features->deleteUnit_wise_features("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("unit_wise_features", "back", "list");
}

if ($dxa == "list") {

    $objUnit_wise_features = Factory::getUnit_wise_features();
    $sql = "1=1";
    $unit_wise_featuresList = $objUnit_wise_features->getUnit_wise_featuresList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objUnit_wise_features = Factory::getUnit_wise_features();

    if ($_POST) {

        $objUnit_wise_features->setImage($_FILES['image']);
        $objUnit_wise_features->setPopimage($_FILES['popimage']);
        $objUnit_wise_features->setname($_POST['name']);
        $objUnit_wise_features->setDescription($_POST['description']);
        $objUnit_wise_features->setCreated_at(date("Y-m-d H:i:s"));
        $objUnit_wise_features->setDeleted_at(NULL);
        $objUnit_wise_features->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/unit_wise_features/image/");
            if ($res['1'] == "") {
                $objUnit_wise_features->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        if (isset($_FILES['popimage']) && $_FILES['popimage']['name'] != "") {
            $res = uploadImage($_FILES['popimage'], "../upload/unit_wise_features/popimage/");
            if ($res['1'] == "") {
                $objUnit_wise_features->setPopimage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objUnit_wise_features->validate($_validateOptions)) {
            if ($lastId = $objUnit_wise_features->addUnit_wise_features()) {
                Notification::pushMessage("Unit wise feature has been added successfully");
                Redirect::to("unit_wise_features", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objUnit_wise_features = Factory::getUnit_wise_features($_GET['id']);

    if ($_POST) {

        $objUnit_wise_features->setImage($objUnit_wise_features->getImage());
        $objUnit_wise_features->setPopimage($objUnit_wise_features->getPopimage());
        $objUnit_wise_features->setname($_POST['name']);
        $objUnit_wise_features->setDescription($_POST['description']);
        $objUnit_wise_features->setCreated_at(date("Y-m-d H:i:s"));
        $objUnit_wise_features->setDeleted_at(NULL);
        $objUnit_wise_features->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();

        
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/unit_wise_features/image/");
            if ($res['1'] == "") {
                $objUnit_wise_features->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        if (isset($_FILES['popimage']) && $_FILES['popimage']['name'] != "") {
            $res = uploadImage($_FILES['popimage'], "../upload/unit_wise_features/popimage/");
            if ($res['1'] == "") {
                $objUnit_wise_features->setPopimage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objUnit_wise_features->validate($_validateOptions)) {
            if ($objUnit_wise_features->updateUnit_wise_features(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Unit wise feature has been updated successfully");
                Redirect::to("unit_wise_features", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objUnit_wise_features = Factory::getUnit_wise_features($_GET['id']);
    $objUnit_wise_features->setDeleted_at(date("Y-m-d H:i:s"));
    $objUnit_wise_features->updateUnit_wise_features(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Unit wise feature has been deleted successfully.");
    Redirect::to("unit_wise_features", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objUnit_wise_features = Factory::getUnit_wise_features($_GET['id']);
    $sql = "1=1";
    $unit_wise_featuresList = $objUnit_wise_features->getUnit_wise_featuresList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'image',
        'popimage',
        'name',
        'description',
    );

    $objUnit_wise_features = Factory::getUnit_wise_features();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR description LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $unit_wise_featuresList = $objUnit_wise_features->getUnit_wise_featuresList($sql);
    $totalFiltered = count($unit_wise_featuresList);
    $totalData = count($unit_wise_featuresList);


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

    $unit_wise_featuresList = $objUnit_wise_features->getUnit_wise_featuresList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($unit_wise_featuresList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("unit_wise_features", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("unit_wise_features", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("unit_wise_features", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . strip_tags($row['name']) . '</a>';
        $nestedData[] = $row["description"];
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
