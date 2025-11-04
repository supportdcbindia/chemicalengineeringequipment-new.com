<?php
$seo_title = "Manage Gallery image";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objGallery_images = Factory::getGallery_images();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objGallery_images->deleteGallery_images("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("gallery_images", "back", "list");
}

if ($dxa == "list") {

    $objGallery_images = Factory::getGallery_images();
    $sql = "1=1";
    $Gallery_imagesList = $objGallery_images->getGallery_imagesList($sql);

    include("views/list.php");
} else if ($dxa == "add") {

    $objGallery_images = Factory::getGallery_images();

    if ($_POST) {

        $objGallery_images->setGallery_id($_POST['gallery_id']);
        $objGallery_images->setTitle($_POST['title']);
        $objGallery_images->setLocation($_POST['location']);
        $objGallery_images->setDate($_POST['date']);
        $objGallery_images->setCreated_at(date("Y-m-d H:i:s"));
        $objGallery_images->setDeleted_at(NULL);
        $objGallery_images->setUpdated_at(NULL);

        

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/gallery/image/");
            if ($res['1'] == "") {
                $objGallery_images->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
       

        $_validateOptions = true;
        if ($objGallery_images->validate($_validateOptions)) {
    

            if ($lastId = $objGallery_images->addGallery_images()) {
                Notification::pushMessage("Gallery image has been added successfully");
                Redirect::to("gallery_images", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objGallery_images = Factory::getGallery_images($_GET['id']);

    if ($_POST) {
   
        $objGallery_images->setGallery_id($_POST['gallery_id']);
        $objGallery_images->setImage($objGallery_images->getImage());
        $objGallery_images->setTitle($_POST['title']);
        $objGallery_images->setLocation($_POST['location']);
        $objGallery_images->setDate($_POST['date']);
        $objGallery_images->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();
 
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/gallery/image/");
            
            if ($res['1'] == "") {
                $objGallery_images->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
      

        $_validateOptions = true;

        if ($objGallery_images->validate($_validateOptions)) {
            if ($objGallery_images->updateGallery_images(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Gallery image has been updated successfully");
                Redirect::to("gallery_images", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objGallery_images = Factory::getGallery_images($_GET['id']);
    $objGallery_images->setDeleted_at(date("Y-m-d H:i:s"));
    $objGallery_images->updateGallery_images(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Gallery image has been deleted successfully.");
    Redirect::to("gallery_images", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objGallery_images = Factory::getGallery_images($_GET['id']);
    $sql = "1=1";
    $gallery_imagesList = $objGallery_images->getGallery_imagesList($sql);
    $objgalleries = Factory::getGalleries($objGallery_images->getGallery_id());
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'gallery_id',
        'image',
        'date',
        'title',
        'location'
      
    );

    $objGallery_images = Factory::getGallery_images();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( date LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR image LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR location LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $gallery_imagesList = $objGallery_images->getGallery_imagesList($sql);
    $totalFiltered = count($gallery_imagesList);
    $totalData = count($gallery_imagesList);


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

    $gallery_imagesList = $objGallery_images->getGallery_imagesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($gallery_imagesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("gallery_images", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("gallery_images", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("gallery_images", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $objGalleries = Factory::getGalleries($row['gallery_id']);
        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row["id"];
        $nestedData[] = $objGalleries->getTitle();
        $nestedData[] = '<img src="../upload/gallery/image/'.$row["image"].'" width="60">';
        $nestedData[] = $row["date"];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['title'] . '</a>';
        $nestedData[] = $row["location"];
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
