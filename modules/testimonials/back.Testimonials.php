<?php
$seo_title = "Manage Testimonials";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objTestimonials = Factory::getTestimonials();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objTestimonials->deleteTestimonials("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("testimonials", "back", "list");
}

if ($dxa == "list") {

    $objTestimonials = Factory::getTestimonials();
    $sql = "`deleted_at` IS NULL";
    $testimonialsList = $objTestimonials->getTestimonialsList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objTestimonials = Factory::getTestimonials();

    if ($_POST) {

        $objTestimonials->setName($_POST['name']);
        $objTestimonials->setDesignation($_POST['designation']);
        $objTestimonials->setMessage($_POST['message']);
        $objTestimonials->setImage($_FILES['image']);
        $objTestimonials->setImage_alt_text($_POST['image_alt_text']);
        $objTestimonials->setCreated_at(date("Y-m-d H:i:s"));
        $objTestimonials->setDeleted_at(NULL);
        $objTestimonials->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/testimonials/image/");
            if ($res['1'] == "") {
                $objTestimonials->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objTestimonials->validate($_validateOptions)) {
            if ($lastId = $objTestimonials->addTestimonials()) {
                Notification::pushMessage("Testimonial has been added successfully");
                Redirect::to("testimonials", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objTestimonials = Factory::getTestimonials($_GET['id']);

    
    if ($_POST) {
    //     echo "<pre>";
    // print_r($_POST);
    // exit;
        $objTestimonials->setName($_POST['name']);
        $objTestimonials->setDesignation($_POST['designation']);
        $objTestimonials->setMessage($_POST['message']);
        $objTestimonials->setImage($objTestimonials->getImage());
        $objTestimonials->setImage_alt_text($_POST['image_alt_text']);
        $objTestimonials->setCreated_at(date("Y-m-d H:i:s"));
        $objTestimonials->setDeleted_at(NULL);
        $objTestimonials->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();

     
        
        
 
        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/testimonials/image/");
            
            if ($res['1'] == "") {
                $objTestimonials->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objTestimonials->validate($_validateOptions)) {
            if ($objTestimonials->updateTestimonials(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Testimonial has been updated successfully");
                Redirect::to("testimonials", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objTestimonials = Factory::getTestimonials($_GET['id']);
    $objTestimonials->setDeleted_at(date("Y-m-d H:i:s"));
    $objTestimonials->updateTestimonials(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Testimonial has been deleted successfully.");
    Redirect::to("testimonials", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $objTestimonials = Factory::getTestimonials($_GET['id']);
    $sql = "1=1";
    $testimonialsList = $objTestimonials->getTestimonialsList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'name',
        'designation',
        'message',
        'image',
        'image_alt_text'
       
    );

    $objTestimonials = Factory::getTestimonials();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR designation LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR message LIKE '%" . $requestData['search']['value'] . "%') ";
      
    }

    $testimonialsList = $objTestimonials->getTestimonialsList($sql);
    $totalFiltered = count($testimonialsList);
    $totalData = count($testimonialsList);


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

    $testimonialsList = $objTestimonials->getTestimonialsList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($testimonialsList as $row) {
       

        $nestedData = array();
        $_editLink = Redirect::getLink("testimonials", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("testimonials", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("testimonials", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['name'] . '</a>';
        $nestedData[] = $row["designation"];
        $nestedData[] = $row["message"];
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
