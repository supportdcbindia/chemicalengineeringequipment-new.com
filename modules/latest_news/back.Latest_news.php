<?php
$seo_title = "Manage Latest News";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objLatest_news = Factory::getLatest_news();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objLatest_news->deleteLatest_news("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("latest_news", "back", "list");
}

if ($dxa == "list") {

    $objLatest_news = Factory::getLatest_news();
    $sql = "1=1";
    $latest_newsList = $objLatest_news->getLatest_newsList($sql);

    include("views/list.php");
} else if ($dxa == "add") {

    $objLatest_news = Factory::getLatest_news();

    if ($_POST) {

        $objLatest_news->setImage($_FILES['image']);
        // print_r($_FILES['image']);
        // exit;
        $objLatest_news->setTitle($_POST['title']);
        $objLatest_news->setDescription($_POST['description']);
        $objLatest_news->setCreated_at(date("Y-m-d H:i:s"));
        $objLatest_news->setDeleted_at(NULL);
        $objLatest_news->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/latest_news/image/");
            if ($res['1'] == "") {
                $objLatest_news->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objLatest_news->validate($_validateOptions)) {
            if ($lastId = $objLatest_news->addLatest_news()) {
                Notification::pushMessage("Latest News has been added successfully");
                Redirect::to("latest_news", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objLatest_news = Factory::getLatest_news($_GET['id']);

    if ($_POST) {

        $objLatest_news->setImage($_FILES['image']);
        $objLatest_news->setTitle($_POST['title']);
        $objLatest_news->setDescription($_POST['description']);
        $objLatest_news->setCreated_at(date("Y-m-d H:i:s"));
        $objLatest_news->setDeleted_at(NULL);
        $objLatest_news->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();
 
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/latest_news/image/");
            
            if ($res['1'] == "") {
                $objLatest_news->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objLatest_news->validate($_validateOptions)) {
            if ($objLatest_news->updateLatest_news(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Latest News has been updated successfully");
                Redirect::to("latest_news", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objLatest_news = Factory::getLatest_news($_GET['id']);
    $objLatest_news->setDeleted_at(date("Y-m-d H:i:s"));
    $objLatest_news->updateLatest_news(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Latest News has been deleted successfully.");
    Redirect::to("latest_news", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

$objLatest_news = Factory::getLatest_news($_GET['id']);
$sql = "1=1";
$latest_newsList = $objLatest_news->getLatest_newsList($sql);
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
        'description',
    );

    $objLatest_news = Factory::getLatest_news();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR description LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $latest_newsList = $objLatest_news->getLatest_newsList($sql);
    $totalFiltered = count($latest_newsList);
    $totalData = count($latest_newsList);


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

    $latest_newsList = $objLatest_news->getLatest_newsList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($latest_newsList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("latest_news", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("latest_news", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("latest_news", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        // Nathan 2023 05 22
        // if ($row["status"] == 1) {
        //     $statusHTML = '<span class="badge bg-green">Active</span>';
        // } else {
        //     $statusHTML = '<span class="badge">Inactive</span>';
        // }

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['title'] . '</a>';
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
