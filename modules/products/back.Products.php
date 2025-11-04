<?php
$seo_title = "Manage Products";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objProducts = Factory::getProducts();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objProducts->deleteProducts("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("products", "back", "list");
}

if ($dxa == "list") {

    $objProducts = Factory::getProducts();
    $sql = "1=1";
    $productsList = $objProducts->getProductsList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objProducts = Factory::getProducts();

    if ($_POST) {
        $objProducts->setCategory(json_encode($_POST['category']));
        $objProducts->setEndproduct(json_encode($_POST['endproduct']));
        $objProducts->setMachineseries(json_encode($_POST['machineseries']));
        $objProducts->setUnitwisefeatures(json_encode($_POST['unitwisefeatures']));
        $objProducts->setName($_POST['name']);
        $objProducts->setImagehtml($_POST['imagehtml']);
        $objProducts->setImagehighlight($_POST['imagehighlight']);
        $objProducts->setAdvantages($_POST['advantages']);
        $objProducts->setUpgrade($_POST['upgrade']);
        $objProducts->setVideourl($_POST['videourl']);
        $objProducts->setdescription($_POST['description']);
        $objProducts->setIdealfor($_POST['idealfor']);
        $objProducts->setSpecification($_POST['specification']);
        $objProducts->setSlug($_POST['slug']);
        $objProducts->setMeta_title($_POST['meta_title']);
        $objProducts->setMeta_description($_POST['meta_description']);
        $objProducts->setTmp_sort(NULL);
        $objProducts->setImage_alt_text($_POST['image_alt_text']);
        $objProducts->setCreated_at(date("Y-m-d H:i:s"));
        $objProducts->setDeleted_at(NULL);
        $objProducts->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/products/image/");
            if ($res['1'] == "") {
                $objProducts->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
        if (isset($_FILES['brochure']) && $_FILES['brochure']['name'] != "") {
            $res = uploadImage($_FILES['brochure'], "../upload/products/brochure/");
            if ($res['1'] == "") {
                $objProducts->setBrochure($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        if (isset($_FILES['videothumb']) && $_FILES['videothumb']['name'] != "") {
            $res = uploadImage($_FILES['videothumb'], "../upload/products/videothumb/");
            if ($res['1'] == "") {
                $objProducts->setVideothumb($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        if (isset($_FILES['small_image']) && $_FILES['small_image']['name'] != "") {
            $res = uploadImage($_FILES['small_image'], "../upload/products/small_image/");
            if ($res['1'] == "") {
                $objProducts->setSmall_image($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;
        if ($objProducts->validate($_validateOptions)) {
            if ($lastId = $objProducts->addProducts()) {
                Notification::pushMessage("Products has been added successfully");
                Redirect::to("products", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objProducts = Factory::getProducts($_GET['id']);

    if ($_POST) {
       
        $objProducts->setCategory(json_encode($_POST['category']));
        $objProducts->setEndproduct(json_encode($_POST['endproduct']));
        $objProducts->setMachineseries(json_encode($_POST['machineseries']));
        $objProducts->setUnitwisefeatures(json_encode($_POST['unitwisefeatures']));
        $objProducts->setName($_POST['name']);
        $objProducts->setImage($objProducts->getImage());
        $objProducts->setImagehtml($_POST['imagehtml']);
        $objProducts->setImagehighlight($_POST['imagehighlight']);
        $objProducts->setBrochure($objProducts->getBrochure());
        $objProducts->setAdvantages($_POST['advantages']);
        $objProducts->setUpgrade($_POST['upgrade']);
        $objProducts->setVideothumb($objProducts->getVideothumb());
        $objProducts->setVideourl($_POST['videourl']);
        $objProducts->setdescription($_POST['description']);
        $objProducts->setIdealfor($_POST['idealfor']);
        $objProducts->setSpecification($_POST['specification']);
        $objProducts->setSlug($_POST['slug']);
        $objProducts->setMeta_title($_POST['meta_title']);
        $objProducts->setMeta_description($_POST['meta_description']);
        $objProducts->setSmall_image($objProducts->getSmall_image());
        $objProducts->setTmp_sort(NULL);
        $objProducts->setImage_alt_text($_POST['image_alt_text']);
        $objProducts->setCreated_at(date("Y-m-d H:i:s"));
        $objProducts->setDeleted_at(NULL);
        $objProducts->setUpdated_at(NULL);

        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/products/image/");
            if ($res['1'] == "") {
                $objProducts->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
        if (isset($_FILES['brochure']) && $_FILES['brochure']['name'] != "") {
            $res = uploadImage($_FILES['brochure'], "../upload/products/brochure/");
            if ($res['1'] == "") {
                $objProducts->setBrochure($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        if (isset($_FILES['videothumb']) && $_FILES['videothumb']['name'] != "") {
            $res = uploadImage($_FILES['videothumb'], "../upload/products/videothumb/");
            if ($res['1'] == "") {
                $objProducts->setVideothumb($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        if (isset($_FILES['small_image']) && $_FILES['small_image']['name'] != "") {
            $res = uploadImage($_FILES['small_image'], "../upload/products/small_image/");
            if ($res['1'] == "") {
                $objProducts->setSmall_image($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

        $_validateOptions = true;

        if ($objProducts->validate($_validateOptions)) {
            if ($objProducts->updateProducts(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Products has been updated successfully");
                Redirect::to("products", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objProducts = Factory::getProducts($_GET['id']);
    $objProducts->setDeleted_at(date("Y-m-d H:i:s"));
    $objProducts->updateProducts(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Products has been deleted successfully.");
    Redirect::to("products", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objProducts = Factory::getProducts($_GET['id']);
    $sql = "1=1";
    $productsList = $objProducts->getProductsList($sql);


$productcat = json_decode($objProducts->getCategory());
$pro_cat = '';
foreach($productcat as $vale){
    $objProduct_categories = Factory::getProduct_categories($vale);
    $pro_cat .= $objProduct_categories->getName() . ',';
}

$end_prod = json_decode($objProducts->getEndproduct());
$end_pro ='';
foreach($end_prod as $dat){
    $objEnd_products = Factory::getEnd_products($dat);
    $end_pro .= $objEnd_products->getName() . ',';
}

$machi_seri = json_decode($objProducts->getMachineseries());

$machiseri = '';
foreach($machi_seri as $date){
    $objMachine_series = Factory::getMachine_series($date);
    $machiseri .= $objMachine_series->getName() . ',';
}

    
    $pro_uwf = json_decode($objProducts->getUnitwisefeatures());
    $unit_wise = '';
    foreach($pro_uwf as $data) {
        $unit_wise_features = Factory::getUnit_wise_features($data);
        $unit_wise .= $unit_wise_features->getName() . ',';
    }
     
    
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'category',
        'endproduct',
        'machineseries',
        'unitwisefeatures',
        'name',
        'image',
        'imagehtml',
        'imagehighlight',
        'brochure',
        'advantages',
        'upgrade',
        'videothumb',
        'videourl',
        'description',
        'idealfor',
        'specification',
        'slug',
        'meta_title',
        'meta_description',
        'small_image',
        'tmp_sort',
        'image_alt_text'
    );

    $objProducts = Factory::getProducts();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR description LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR slug LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $productsList = $objProducts->getProductsList($sql);
    $totalFiltered = count($productsList);
    $totalData = count($productsList);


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

    $productsList = $objProducts->getProductsList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($productsList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("products", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("products", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("products", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . strip_tags($row['name']) . '</a>';
        $nestedData[] = $row["description"];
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