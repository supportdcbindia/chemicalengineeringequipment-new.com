<?php
$seo_title = "Manage Pages";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objPages = Factory::getPages();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objPages->deletePages("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("pages", "back", "list");
}

if ($dxa == "list") {

    $objPages = Factory::getPages();
    $sql = "`deleted_at` IS NULL";
    $pagesList = $objPages->getPagesList($sql);

    include("views/list.php");
} else if ($dxa == "add") {

    $objPages = Factory::getPages();

    if ($_POST) {

        $objPages->setTitle($_POST['title']);
        $objPages->setSub_title($_POST['sub_title']);
        $objPages->setDesc_1($_POST['desc_1']);
        $objPages->setSlug($_POST['slug']);
        $objPages->setSeo_title($_POST['seo_title']);
        $objPages->setSeo_keyword($_POST['seo_keyword']);
        $objPages->setBanner_video_url($_POST['banner_video_url']);
        $objPages->setBanner_html($_POST['banner_html']);
        $objPages->setPage_class($_POST['page_class']);
        $objPages->setCreated_at(date("Y-m-d H:i:s"));
        $objPages->setDeleted_at(NULL);
        $objPages->setUpdated_at(NULL);

        if (isset($_FILES['image_1']) && $_FILES['image_1']['name'] != "") {
            $res = uploadImage($_FILES['image_1'], "../upload/pages/image/");
            if ($res['1'] == "") {
                $objPages->setImage_1($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objPages->validate($_validateOptions)) {
            if ($lastId = $objPages->addPages()) {
                Notification::pushMessage("Page has been added successfully");
                Redirect::to("pages", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objPages = Factory::getPages($_GET['id']);

    if ($_POST) {
     
      
        $objPages->setTitle($_POST['title']);
        $objPages->setSub_title($_POST['sub_title']);
        $objPages->setDesc_1($_POST['desc_1']);
        $objPages->setSlug($_POST['slug']);
        $objPages->setSeo_title($_POST['seo_title']);
        $objPages->setSeo_keyword($_POST['seo_keyword']);
        $objPages->setBanner_video_url($_POST['banner_video_url']);
        $objPages->setBanner_html($_POST['banner_html']);
        $objPages->setPage_class($_POST['page_class']);
        $objPages->setDeleted_at(NULL);
        $objPages->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();
 
        if (isset($_FILES['image_1']) && $_FILES['image_1']['name'] != "") {
            $res = uploadImage($_FILES['image_1'], "../upload/pages/image/");
            if ($res['1'] == "") {
                $objPages->setImage_1($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objPages->validate($_validateOptions)) {
            if ($objPages->updatePages(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Page has been updated successfully");
                Redirect::to("pages", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objPages = Factory::getPages($_GET['id']);
    $objPages->setDeleted_at(date("Y-m-d H:i:s"));
    $objPages->updatePages(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Page has been deleted successfully.");
    Redirect::to("pages", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objPages = Factory::getPages($_GET['id']);
    $sql = "1=1";
    $pagesList = $objPages->getPagesList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'image_1',
        'title',
        'sub_title',
        'desc_1',
        'slug',
        'seo_title',
        'seo_keyword',
        'banner_video_url',
        'banner_html',
        'page_class'
        
    );

    $objPages = Factory::getPages();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR sub_title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR desc_1 LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR slug LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR seo_title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR seo_keyword LIKE '%" . $requestData['search']['value'] . "%' )";

    }

    $pagesList = $objPages->getPagesList($sql);
    $totalFiltered = count($pagesList);
    $totalData = count($pagesList);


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

    $pagesList = $objPages->getPagesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($pagesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("pages", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("pages", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("pages", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['title'] . '</a>';
        $nestedData[] = strip_tags($row["desc_1"]);
        $nestedData[] = $row["slug"];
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
