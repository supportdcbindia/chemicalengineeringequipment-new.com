<?php
$seo_title = "Manage Machine series";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objMachine_series = Factory::getMachine_series();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);
        $objMachine_series->deleteQuote_requests("id in (" . $_ckechIds . ")");

        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("machine_series", "back", "list");
}

if ($dxa == "list") {

    $objMachine_series = Factory::getMachine_series();
    $sql = "1=1";
    $machine_seriesList = $objMachine_series->getMachine_seriesList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objMachine_series = Factory::getMachine_series();

    if ($_POST) {

        $objMachine_series->setname($_POST['name']);
        $objMachine_series->setSortorder($_POST['sortorder']);
        $objMachine_series->setCreated_at(date("Y-m-d H:i:s"));
        $objMachine_series->setDeleted_at(NULL);
        $objMachine_series->setUpdated_at(NULL);

        $_validateOptions = true;
        if ($objMachine_series->validate($_validateOptions)) {
            if ($lastId = $objMachine_series->addMachine_series()) {
                Notification::pushMessage("Machine series has been added successfully");
                Redirect::to("machine_series", "back", "list");
            }
        }
    }
    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMachine_series = Factory::getMachine_series($_GET['id']);

    if ($_POST) {

        $objMachine_series->setname($_POST['name']);
        $objMachine_series->setSortorder($_POST['sortorder']);
        $objMachine_series->setCreated_at(date("Y-m-d H:i:s"));
        $objMachine_series->setDeleted_at(NULL);
        $objMachine_series->setUpdated_at(date("Y-m-d H:i:s"));
        $_validateOptions = array();

        $_validateOptions = true;

        if ($objMachine_series->validate($_validateOptions)) {
            if ($objMachine_series->updateMachine_series(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Machine series has been updated successfully");
                Redirect::to("machine_series", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMachine_series = Factory::getMachine_series($_GET['id']);
    $objMachine_series->setDeleted_at(date("Y-m-d H:i:s"));
    $objMachine_series->updateMachine_series(array(), " id = '" . $_GET['id'] . "' ");

    Notification::pushMessage("Machine series has been deleted successfully.");
    Redirect::to("machine_series", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objMachine_series = Factory::getMachine_series($_GET['id']);
    $sql = "1=1";
    $machine_seriesList = $objMachine_series->getMachine_seriesList($sql);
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

    $objMachine_series = Factory::getMachine_series();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR sortorder LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $machine_seriesList = $objMachine_series->getMachine_seriesList($sql);
    $totalFiltered = count($machine_seriesList);
    $totalData = count($machine_seriesList);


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

    $machine_seriesList = $objMachine_series->getMachine_seriesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($machine_seriesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("machine_series", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("machine_series", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("machine_series", "back", "view", array("id" => $row['id']));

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
