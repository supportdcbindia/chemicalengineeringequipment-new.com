<?php
$seo_title = "Manage Lom Representatives";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objLom_represitatives = Factory::getLom_represitatives();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);

		$objLom_represitatives->deleteLom_represitatives("id in (" . $_ckechIds . ")");


		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("lom_represitatives", "back", "list");
}


if ($dxa == "list") {

	$objLom_represitatives = Factory::getLom_represitatives();
	$sql = " `deleted_at` IS NULL";

	$Lom_represitativesList = $objLom_represitatives->getLom_represitativesList($sql);
	

	include("views/list.php");
} else if ($dxa == "add") {

	$objLom_represitatives = Factory::getLom_represitatives();


	if ($_POST) {

		$objLom_represitatives->setName($_POST['name']);
		$objLom_represitatives->setDetail($_POST['detail']);
		$objLom_represitatives->setCreated_at(date("Y-m-d H:i:s"));
		$objLom_represitatives->setDeleted_at(Null);
		$objLom_represitatives->setUpdated_at(Null);

		
		$_validateOptions = true;
	


		if ($objLom_represitatives->validate($_validateOptions)) {
			if ($lastId = $objLom_represitatives->addLom_represitatives()) {
				Notification::pushMessage("Lom Representatives has been added successfully");
				Redirect::to("lom_represitatives", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objLom_represitatives = Factory::getLom_represitatives($_GET['id']);
	if ($_POST) {

		$objLom_represitatives->setName($_POST['name']);
		$objLom_represitatives->setDetail($_POST['detail']);
		$objLom_represitatives->setUpdated_at(date("Y-m-d H:i:s"));


	$_validateOptions = true;


		if ($objLom_represitatives->validate($_validateOptions)) {

			if ($objLom_represitatives->updateLom_represitatives(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Lom Representatives has been updated successfully");
				Redirect::to("lom_represitatives", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


	$objLom_represitatives = Factory::getLom_represitatives($_GET['id']);
	$objLom_represitatives->setDeleted_at(date("Y-m-d H:i:s"));
	$objLom_represitatives->updateLom_represitatives(array()," id = '" . $_GET['id'] . "' ");




	Notification::pushMessage("Lom Representatives has been deleted successfully.");
	Redirect::to("lom_represitatives", "back", "list");
 
}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
	$objLom_represitatives = Factory::getLom_represitatives($_GET['id']);
	$sql = "1=1";
	$lom_represitativesList = $objLom_represitatives->getLom_represitativesList($sql);
    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'name',
		'detail',

	);


	$objLom_represitatives = Factory::getLom_represitatives();
	$sql = "`deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR detail LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$lom_represitativesList = $objLom_represitatives->getLom_represitativesList($sql);
	$totalFiltered = count($lom_represitativesList);
	$totalData = count($lom_represitativesList);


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

	$lom_represitativesList = $objLom_represitatives->getLom_represitativesList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($lom_represitativesList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("lom_represitatives", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("lom_represitatives", "back", "delete", array("id" => $row['id']));
		$_view = Redirect::getLink("lom_represitatives", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';




		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row["id"];
		$nestedData[] = '<a href="' . $_view . '" >'.$row["name"].'</a>';
		$nestedData[] = $row['detail'];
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
 