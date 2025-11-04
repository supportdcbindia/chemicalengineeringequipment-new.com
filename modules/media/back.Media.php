<?php
$seo_title = "Manage Media";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objMedia = Factory::getMedia();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objMedia->deleteMedia("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("media", "back", "list");
}

if ($dxa == "list") {

    $objMedia = Factory::getMedia();
    $sql = "1=1";
    $mediaList = $objMedia->getMediaList($sql);

    include("views/list.php");
} else if ($dxa == "add") {

    $objMedia = Factory::getMedia();

    if ($_POST) {

        $objMedia->setImage($_FILES['image']);
        $objMedia->setPopup_image($_FILES['popup_image']);
        $objMedia->setTitle($_POST['title']);
        $objMedia->setShort_desc($_POST['short_desc']);
        $objMedia->setPublish_buy($_POST['publish_buy']);
        $monthYear = strtotime($_POST['date']);
        $datemonthYear = date('F Y', $monthYear);
        $objMedia->setDate($datemonthYear);
        $objMedia->setDate_full(date("Y-m-d"));
        $objMedia->setRealdate($_POST['realdate']);
        $objMedia->setCreated_at(date("Y-m-d H:i:s"));
        $objMedia->setDeleted_at(NULL);
        $objMedia->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/media/image/");
            if ($res['1'] == "") {
                $objMedia->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
        if (isset($_FILES['popup_image']) && $_FILES['popup_image']['name'] != "") {
            $result = uploadImage($_FILES['popup_image'], "../upload/media/popup_image/");
            
            if ($result['1'] == "") {
                $objMedia->setPopup_image($result['0']);
            } else {
                $_SESSION['error_msg'][] = $result['0'];
            }
        }

        $_validateOptions = true;
        if ($objMedia->validate($_validateOptions)) {
            if ($lastId = $objMedia->addMedia()) {
                Notification::pushMessage("Media has been added successfully");
                Redirect::to("media", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMedia = Factory::getMedia($_GET['id']);

    if ($_POST) {
        $objMedia->setImage($objMedia->getImage());
        $objMedia->setPopup_image($objMedia->getPopup_image());
        $objMedia->setTitle($_POST['title']);
        $objMedia->setShort_desc($_POST['short_desc']);
        $objMedia->setPublish_buy($_POST['publish_buy']);
        $datemonthYear = date('F Y', $monthYear);
        $objMedia->setDate($datemonthYear);
        $objMedia->setDate_full(date("Y-m-d"));
        $objMedia->setRealdate($_POST['realdate']);
        $objMedia->setCreated_at(date("Y-m-d H:i:s"));
        $objMedia->setDeleted_at(NULL);
        $objMedia->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();
 
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/media/image/");
            
            if ($res['1'] == "") {
                $objMedia->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
        if (isset($_FILES['popup_image']) && $_FILES['popup_image']['name'] != "") {
            $res = uploadImage($_FILES['popup_image'], "../upload/media/popup_image/");
            if ($res['1'] == "") {
                $objMedia->setPopup_image($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objMedia->validate($_validateOptions)) {
            if ($objMedia->updateMedia(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Media has been updated successfully");
                Redirect::to("media", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMedia = Factory::getMedia($_GET['id']);
    $objMedia->setDeleted_at(date("Y-m-d H:i:s"));
    $objMedia->updateMedia(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Media has been deleted successfully.");
    Redirect::to("media", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMedia = Factory::getMedia($_GET['id']);
    $sql = "1=1";
    $mediaList = $objMedia->getMediaList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'date',
        'realdate',
        'date_full',
        'image',
        'popup_image',
        'title',
        'short_desc',
        'publish_buy',
    );

    $objMedia = Factory::getMedia();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( date LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR short_desc LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR publish_buy LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR realdate LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $mediaList = $objMedia->getMediaList($sql);
    $totalFiltered = count($mediaList);
    $totalData = count($mediaList);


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

    $mediaList = $objMedia->getMediaList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($mediaList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("media", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("media", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("media", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row["id"];
        $nestedData[] = $row["date"];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['title'] . '</a>';
        $nestedData[] = $row["short_desc"];
        $nestedData[] = $row["publish_buy"];
        $nestedData[] = $row["realdate"];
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
