<?php
$seo_title = "Manage Home Slider";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objHome_sliders = Factory::getHome_sliders();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objHome_sliders->deleteHome_sliders("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("home_sliders", "back", "list");
}

if ($dxa == "list") {

    $objHome_sliders = Factory::getHome_sliders();
    $sql = "1=1";
    $home_slidersList = $objHome_sliders->getHome_slidersList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objHome_sliders = Factory::getHome_sliders();

    if ($_POST) {

        $objHome_sliders->setImage($_FILES['image']);
        $objHome_sliders->setHtml($_POST['html']);
        $objHome_sliders->setOrder_no($_POST['order_no']);
        $objHome_sliders->setStatus($_POST['status']);
        $objHome_sliders->setCreated_at(date("Y-m-d H:i:s"));
        $objHome_sliders->setDeleted_at(NULL);
        $objHome_sliders->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/home_sliders/image/");
            if ($res['1'] == "") {
                $objHome_sliders->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objHome_sliders->validate($_validateOptions)) {
            if ($lastId = $objHome_sliders->addHome_sliders()) {
                Notification::pushMessage("Home Slider has been added successfully");
                Redirect::to("home_sliders", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objHome_sliders = Factory::getHome_sliders($_GET['id']);

    if ($_POST) {
        
        $objHome_sliders->setHtml($_POST['html']);
        $objHome_sliders->setOrder_no($_POST['order_no']);
        $objHome_sliders->setStatus($_POST['status']);
        $objHome_sliders->setDeleted_at(NULL);
        $objHome_sliders->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();
 
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/home_sliders/image/");
            
            if ($res['1'] == "") {
                $objHome_sliders->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }else {
            $objHome_sliders->setImage($objHome_sliders->getImage());
        }

        $_validateOptions = true;

        if ($objHome_sliders->validate($_validateOptions)) {
            if ($objHome_sliders->updateHome_sliders(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Home Slider has been updated successfully");
                Redirect::to("home_sliders", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objHome_sliders = Factory::getHome_sliders($_GET['id']);
    $objHome_sliders->setDeleted_at(date("Y-m-d H:i:s"));
    $objHome_sliders->updateHome_sliders(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Home Slider has been deleted successfully.");
    Redirect::to("home_sliders", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

   $objHome_sliders = Factory::getHome_sliders($_GET['id']);
   $sql = "1=1";
   $home_slidersList = $objHome_sliders->getHome_slidersList($sql);
   
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'image',
        'html',
        'order_no',
        'status'
    );

    $objHome_sliders = Factory::getHome_sliders();
    $sql = "deleted_at IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( html LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR order_no LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $home_slidersList = $objHome_sliders->getHome_slidersList($sql);
    $totalFiltered = count($home_slidersList);
    $totalData = count($home_slidersList);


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

    $home_slidersList = $objHome_sliders->getHome_slidersList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($home_slidersList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("home_sliders", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("home_sliders", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("home_sliders", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        if ($row["status"] == 1) {
            $statusHTML = '<span class="badge bg-green">Active</span>';
        } else {
            $statusHTML = '<span class="badge">Inactive</span>';
        }

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . strip_tags($row['html']) . '</a>';
        $nestedData[] = $statusHTML;
        $nestedData[] = $row["order_no"];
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
