<?php
$seo_title = "Manage Machine";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objMachines = Factory::getMachines();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objMachines->deleteLatest_news("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("machines", "back", "list");
}

if ($dxa == "list") {

    $objMachines = Factory::getMachines();
    $sql = "1=1";
    $machinesList = $objMachines->getMachinesList($sql);

    include("views/list.php");
} else if ($dxa == "add") {

    $objMachines = Factory::getMachines();

    if ($_POST) {

        $objMachines->setImage($_FILES['image']);
        $objMachines->setTitle($_POST['title']);
        $objMachines->setDescription($_POST['description']);
        $objMachines->setSmall_description($_POST['small_description']);
        $objMachines->setUrl($_POST['url']);
        $objMachines->setCreated_at(date("Y-m-d H:i:s"));
        $objMachines->setDeleted_at(NULL);
        $objMachines->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/machines/image/");
            if ($res['1'] == "") {
                $objMachines->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objMachines->validate($_validateOptions)) {
            if ($lastId = $objMachines->addMachines()) {
                Notification::pushMessage("Machine has been added successfully");
                Redirect::to("machines", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMachines = Factory::getMachines($_GET['id']);

    if ($_POST) {
     
        $objMachines->setImage($objMachines->getImage());
        $objMachines->setTitle($_POST['title']);
        $objMachines->setDescription($_POST['description']);
        $objMachines->setSmall_description($_POST['small_description']);
        $objMachines->setUrl($_POST['url']);
        $objMachines->setCreated_at(date("Y-m-d H:i:s"));
        $objMachines->setDeleted_at(NULL);
        $objMachines->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();
 
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/machines/image/");
            
            if ($res['1'] == "") {
                $objMachines->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objMachines->validate($_validateOptions)) {
            if ($objMachines->updateMachines(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Machine has been updated successfully");
                Redirect::to("machines", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMachines = Factory::getMachines($_GET['id']);
    $objMachines->setDeleted_at(date("Y-m-d H:i:s"));
    $objMachines->updateMachines(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("machine has been deleted successfully.");
    Redirect::to("machines", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $objMachines = Factory::getMachines($_GET['id']);
    $sql = "1=1";
    $machinesList = $objMachines->getMachinesList($sql);

    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'image',
        'title',
        'url',
        'small_description',
        'description',
    );

    $objMachines = Factory::getMachines();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR small_description LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR description LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR url LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $machinesList = $objMachines->getMachinesList($sql);
    $totalFiltered = count($machinesList);
    $totalData = count($machinesList);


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

    $machinesList = $objMachines->getMachinesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($machinesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("machines", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("machines", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("machines", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['title'] . '</a>';
        $nestedData[] = $row["description"];
        $nestedData[] = $row["small_description"];
        $nestedData[] = $row["url"];
        $nestedData[] = '<img src="../upload/machines/image/'.$row["image"].'" style="width:30%">';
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
