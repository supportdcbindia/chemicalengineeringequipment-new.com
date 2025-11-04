<?php
$seo_title = "Manage Lom Leads";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objLom_leads = Factory::getLom_leads();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);

		$objLom_leads->deleteLom_leads("id in (" . $_ckechIds . ")");


		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("lom_leads", "back", "list");
}


if ($dxa == "list") {

	$objLom_leads = Factory::getLom_leads();
	$sql = " `deleted_at` IS NULL";

	$Lom_leadsList = $objLom_leads->getLom_leadsList($sql);
	

	include("views/list.php");
} else if ($dxa == "add") {

	$objLom_leads = Factory::getLom_leads();


	if ($_POST) {

		$objLom_leads->setName($_POST['name']);
		$objLom_leads->setDetail($_POST['detail']);
		$objLom_leads->setCreated_at(date("Y-m-d H:i:s"));
		$objLom_leads->setDeleted_at(Null);
		$objLom_leads->setUpdated_at(Null);

		
		$_validateOptions = true;
	


		if ($objLom_leads->validate($_validateOptions)) {
			if ($lastId = $objLom_leads->addLom_leads()) {
				Notification::pushMessage("Lom Lead has been added successfully");
				Redirect::to("lom_leads", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objLom_leads = Factory::getLom_leads($_GET['id']);
	if ($_POST) {

		$objLom_leads->setName($_POST['name']);
		$objLom_leads->setDetail($_POST['detail']);
		$objLom_leads->setUpdated_at(date("Y-m-d H:i:s"));


	$_validateOptions = true;


		if ($objLom_leads->validate($_validateOptions)) {

			if ($objLom_leads->updateLom_leads(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Lom Lead has been updated successfully");
				Redirect::to("lom_leads", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


	$objLom_leads = Factory::getLom_leads($_GET['id']);
	$objLom_leads->setDeleted_at(date("Y-m-d H:i:s"));
	$objLom_leads->updateLom_leads(array()," id = '" . $_GET['id'] . "' ");




	Notification::pushMessage("Lom Lead has been deleted successfully.");
	Redirect::to("lom_leads", "back", "list");
 
}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
	$objLom_leads = Factory::getLom_leads($_GET['id']);
	$sql = "1=1";
	$lom_leadsList = $objLom_leads->getLom_leadsList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'name',
		'detail',

	);


	$objLom_leads = Factory::getLom_leads();
	$sql = "`deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR detail LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$lom_leadsList = $objLom_leads->getLom_leadsList($sql);
	$totalFiltered = count($lom_leadsList);
	$totalData = count($lom_leadsList);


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

	$lom_leadsList = $objLom_leads->getLom_leadsList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($lom_leadsList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("lom_leads", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("lom_leads", "back", "delete", array("id" => $row['id']));
		$_view = Redirect::getLink("lom_leads", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';




		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row["id"];
		$nestedData[] = '<a href="' . $_view . '" >'.$row["name"].'</a>';
		$nestedData[] = strip_tags($row['detail']);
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
 