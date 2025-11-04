<?php
$seo_title = "Manage States";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objStates = Factory::getStates();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);

        $objStates->deleteStates("id in (" . $_ckechIds . ")");


        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("states", "back", "list");
}


if ($dxa == "list") {

    $objStates = Factory::getStates();
    $sql = " `deleted_at` IS NULL";

    $StatesList = $objStates->getStatesList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objStates = Factory::getStates();
    // echo "<pre>"; print_r($_POST); exit;


    if ($_POST) {

        $objStates->setLom_lead_id($_POST['lom_lead_id']);
        $objStates->setLom_represitative_id($_POST['lom_represitative_id']);
        $objStates->setState_name($_POST['state_name']);
        $objStates->setSort_order($_POST['sort_order']);
        $objStates->setCreated_at(date("Y-m-d H:i:s"));
        $objStates->setDeleted_at(Null);
        $objStates->setUpdated_at(Null);


        $_validateOptions = true;



        if ($objStates->validate($_validateOptions)) {
            if ($lastId = $objStates->addStates()) {
                Notification::pushMessage("State has been added successfully");
                Redirect::to("states", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objStates = Factory::getStates($_GET['id']);
    if ($_POST) {

        $objStates->setLom_lead_id($_POST['lom_lead_id']);
        $objStates->setLom_represitative_id($_POST['lom_represitative_id']);
        $objStates->setState_name($_POST['state_name']);
        $objStates->setSort_order($_POST['sort_order']);
        $objStates->setUpdated_at(date("Y-m-d H:i:s"));

        $_validateOptions = true;


        if ($objStates->validate($_validateOptions)) {

            if ($objStates->updateStates(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("State has been updated successfully");
                Redirect::to("states", "back", "list");
            }
        }
    }

    $objLom_leads = Factory::getLom_leads();
    $lom_leadsList = $objLom_leads->getLom_leadsList();

    $objLom_represitatives = Factory::getLom_represitatives();
    $lom_represitativesList = $objLom_represitatives->getLom_represitativesList();

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


    $objStates = Factory::getStates($_GET['id']);
    $objStates->setDeleted_at(date("Y-m-d H:i:s"));
    $objStates->updateStates(array(), " id = '" . $_GET['id'] . "' ");




    Notification::pushMessage("State has been deleted successfully.");
    Redirect::to("states", "back", "list");
} else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objStates = Factory::getStates($_GET['id']);
    $sql = "1=1";
    $statesList = $objStates->getStatesList($sql);
    $lom_leads = Factory::getLom_leads($objStates->getLom_lead_id());
    $lom_represitatives = Factory::getLom_represitatives($objStates->getLom_represitative_id());

    include("views/view.php");
} else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'lom_lead_id',
        'lom_represitative_id',
        'state_name',
        'sort_order'

    );


    $objStates = Factory::getStates();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( lom_lead_id LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR lom_represitative_id LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR state_name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR sort_order LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $statesList = $objStates->getStatesList($sql);
    $totalFiltered = count($statesList);
    $totalData = count($statesList);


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

    $statesList = $objStates->getStatesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($statesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("states", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("states", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("states", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';



        $objLom_leads = Factory::getLom_leads($row['lom_lead_id']);
        $objLom_represitatives = Factory::getLom_represitatives($row['lom_represitative_id']);
        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row["id"];
        $nestedData[] = '<a href="' . $_view . '" >' . $row["state_name"] . '</a>';
        $nestedData[] = $objLom_leads->getName();
        $nestedData[] = $objLom_represitatives->getName();
        $nestedData[] = ($row['sort_order']);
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
