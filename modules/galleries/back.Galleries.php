<?php
$seo_title = "Manage Gallery";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objGalleries = Factory::getGalleries();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objGalleries->deleteGalleries("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("galleries", "back", "list");
}

if ($dxa == "list") {

    $objGalleries = Factory::getGalleries();
    $sql = "`deleted_at` IS NULL";
    $GalleriesList = $objGalleries->getGalleriesList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objGalleries = Factory::getGalleries();

    if ($_POST) {

        $objGalleries->setDate($_POST['date']);
        $objGalleries->setTitle($_POST['title']);
        $objGalleries->setLocation($_POST['location']);
        $objGalleries->setCreated_at(date("Y-m-d H:i:s"));
        $objGalleries->setDeleted_at(NULL);
        $objGalleries->setUpdated_at(NULL);

   

        $_validateOptions = true;
        if ($objGalleries->validate($_validateOptions)) {
            if ($lastId = $objGalleries->addGalleries()) {
                Notification::pushMessage("Gallery has been added successfully");
                Redirect::to("galleries", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objGalleries = Factory::getGalleries($_GET['id']);

    
    if ($_POST) {
    //     echo "<pre>";
    // print_r($_POST);
    // exit;
        $objGalleries->setDate($_POST['date']);
        $objGalleries->setTitle($_POST['title']);
        $objGalleries->setLocation($_POST['location']);
        $objGalleries->setCreated_at(date("Y-m-d H:i:s"));
        $objGalleries->setDeleted_at(NULL);
        $objGalleries->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();

     
        
        
 
      

        $_validateOptions = true;

        if ($objGalleries->validate($_validateOptions)) {
            if ($objGalleries->updateGalleries(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Gallery has been updated successfully");
                Redirect::to("galleries", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objGalleries = Factory::getGalleries($_GET['id']);
    $objGalleries->setDeleted_at(date("Y-m-d H:i:s"));
    $objGalleries->updateGalleries(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Gallery has been deleted successfully.");
    Redirect::to("galleries", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $objGalleries = Factory::getGalleries($_GET['id']);
    $sql = "1=1";
    $galleriesList = $objGalleries->getGalleriesList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'date',
        'title',
        'location'
        
       
    );

    $objGalleries = Factory::getGalleries();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( date LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR title LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR location LIKE '%" . $requestData['search']['value'] . "%') ";
      
    }

    $galleriesList = $objGalleries->getGalleriesList($sql);
    $totalFiltered = count($galleriesList);
    $totalData = count($galleriesList);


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

    $galleriesList = $objGalleries->getGalleriesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($galleriesList as $row) {
       

        $nestedData = array();
        $_editLink = Redirect::getLink("galleries", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("galleries", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("galleries", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['title'] . '</a>';
        $nestedData[] = $row["location"];
        $nestedData[] = $row["date"];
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
