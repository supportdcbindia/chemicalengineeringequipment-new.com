<?php
$seo_title = "Manage Continents";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objContinents = Factory::getContinents();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);

		$objContinents->deleteContinents("id in (" . $_ckechIds . ")");


		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("continents", "back", "list");
}


if ($dxa == "list") {

	$objContinents = Factory::getContinents();
	$sql = " `deleted_at` IS NULL";

	$continentsList = $objContinents->getContinentsList($sql);
	

	include("views/list.php");
} else if ($dxa == "add") {

	$objContinents = Factory::getContinents();


	if ($_POST) {

		$objContinents->setName($_POST['name']);
		$objContinents->setSort_order($_POST['sort_order']);
		$objContinents->setCreated_at(date("Y-m-d H:i:s"));
		$objContinents->setDeleted_at(Null);
		$objContinents->setUpdated_at(Null);

		
	 $_validateOptions = true;
	


		if ($objContinents->validate($_validateOptions)) {
			if ($lastId = $objContinents->addContinents()) {
				Notification::pushMessage("Continents has been added successfully");
				Redirect::to("continents", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objContinents = Factory::getContinents($_GET['id']);
	if ($_POST) {

		$objContinents->setName($_POST['name']);
		$objContinents->setSort_order($_POST['sort_order']);
		$objContinents->setUpdated_at(date("Y-m-d H:i:s"));


	 $_validateOptions =true;


		if ($objContinents->validate($_validateOptions)) {

			if ($objContinents->updateContinents(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Continents has been updated successfully");
				Redirect::to("continents", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


	$objContinents = Factory::getContinents($_GET['id']);
	$objContinents->setDeleted_at(date("Y-m-d H:i:s"));
	$objContinents->updateContinents(array()," id = '" . $_GET['id'] . "' ");




	Notification::pushMessage("Continent has been deleted successfully.");
	Redirect::to("continents", "back", "list");
}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
	
$objContinents = Factory::getContinents($_GET['id']);
$sql = "1=1";
$continentsList = $objContinents->getContinentsList($sql);

    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'name',
		'sort_order'

	);


	$objContinents = Factory::getContinents();
	$sql = "`deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR sort_order LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$continentsList = $objContinents->getContinentsList($sql);
	$totalFiltered = count($continentsList);
	$totalData = count($continentsList);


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

	$continentsList = $objContinents->getContinentsList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($continentsList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("continents", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("continents", "back", "delete", array("id" => $row['id']));
		$_view = Redirect::getLink("continents", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';




		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row["id"];
		$nestedData[] = '<a href="' . $_view . '" >'.$row["name"].'</a>';
		$nestedData[] = $row['sort_order'];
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
 