<?php
$seo_title = "Manage Product category";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objProduct_categories = Factory::getProduct_categories();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objProduct_categories->deleteQuote_requests("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("product_categories", "back", "list");
}

if ($dxa == "list") {

    $objProduct_categories = Factory::getProduct_categories();
    $sql = "1=1";
    $Product_categoriesList = $objProduct_categories->getProduct_categoriesList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objProduct_categories = Factory::getProduct_categories();

    if ($_POST) {

        $objProduct_categories->setname($_POST['name']);
        $objProduct_categories->setSortorder($_POST['sortorder']);
        $objProduct_categories->setCreated_at(date("Y-m-d H:i:s"));
        $objProduct_categories->setDeleted_at(NULL);
        $objProduct_categories->setUpdated_at(NULL);

        $_validateOptions = true;
        if ($objProduct_categories->validate($_validateOptions)) {
            if ($lastId = $objProduct_categories->addProduct_categories()) {
                Notification::pushMessage("Product category has been added successfully");
                Redirect::to("product_categories", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objProduct_categories = Factory::getProduct_categories($_GET['id']);

    if ($_POST) {

        $objProduct_categories->setname($_POST['name']);
        $objProduct_categories->setSortorder($_POST['sortorder']);
        $objProduct_categories->setCreated_at(date("Y-m-d H:i:s"));
        $objProduct_categories->setDeleted_at(NULL);
        $objProduct_categories->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();

        $_validateOptions = true;

        if ($objProduct_categories->validate($_validateOptions)) {
            if ($objProduct_categories->updateProduct_categories(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Product category has been updated successfully");
                Redirect::to("product_categories", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objProduct_categories = Factory::getProduct_categories($_GET['id']);
    $objProduct_categories->setDeleted_at(date("Y-m-d H:i:s"));
    $objProduct_categories->updateProduct_categories(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Product category has been deleted successfully.");
    Redirect::to("product_categories", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objProduct_categories = Factory::getProduct_categories($_GET['id']);
    $sql = "1=1";
    $Product_categoriesList = $objProduct_categories->getProduct_categoriesList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'deleted_at',
        'created_at',
        'updated_at',
        'name',
        'sortorder',
    );

    $objProduct_categories = Factory::getProduct_categories();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR sortorder LIKE '%" . $requestData['search']['value'] . "%') ";
    }

    $Product_categoriesList = $objProduct_categories->getProduct_categoriesList($sql);
    $totalFiltered = count($Product_categoriesList);
    $totalData = count($Product_categoriesList);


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

    $Product_categoriesList = $objProduct_categories->getProduct_categoriesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($Product_categoriesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("product_categories", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("product_categories", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("product_categories", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . strip_tags($row['name']) . '</a>';
        $nestedData[] = $row["sortorder"];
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
