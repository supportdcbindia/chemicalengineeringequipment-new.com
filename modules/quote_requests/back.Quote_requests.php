<?php
$seo_title = "Manage Quote Request";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objQuote_requests = Factory::getQuote_requests();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);
		$objQuote_requests->deleteQuote_requests("id in (" . $_ckechIds . ")");

		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("quote_requests", "back", "list");
}

if ($dxa == "list") {

	$objQuote_requests = Factory::getQuote_requests();
	$sql = "1=1";
	$quote_requestsList = $objQuote_requests->getQuote_requestsList($sql);
	

	include("views/list.php");
} else if ($dxa == "add") {

	$objQuote_requests = Factory::getQuote_requests();

	if ($_POST) {

		$objQuote_requests->setName($_POST['name']);
		$objQuote_requests->setEmail($_POST['email']);
		$objQuote_requests->setPhone($_POST['phone']);
		$objQuote_requests->setMessage($_POST['message']);
		$objQuote_requests->setCreated_at(date("Y-m-d H:i:s"));
		$objQuote_requests->setDeleted_at(NULL);
		$objQuote_requests->setUpdated_at(NULL);

		$_validateOptions = true;
		if ($objQuote_requests->validate($_validateOptions)) {
			if ($lastId = $objQuote_requests->addQuote_requests()) {
				Notification::pushMessage("Quote Request has been added successfully");
				Redirect::to("quote_requests", "back", "list");
			}
		}
	}
	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objQuote_requests = Factory::getQuote_requests($_GET['id']);

	if ($_POST) {

		$objQuote_requests->setName($_POST['name']);
		$objQuote_requests->setEmail($_POST['email']);
		$objQuote_requests->setPhone($_POST['phone']);
		$objQuote_requests->setMessage($_POST['message']);
		$objQuote_requests->setCreated_at(date("Y-m-d H:i:s"));
		$objQuote_requests->setDeleted_at(NULL);
		$objQuote_requests->setUpdated_at(date("Y-m-d H:i:s"));
		$_validateOptions = array();


		$_validateOptions = true;

		if ($objQuote_requests->validate($_validateOptions)) {
			if ($objQuote_requests->updateQuote_requests(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Quote Request has been updated successfully");
				Redirect::to("quote_requests", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objQuote_requests = Factory::getQuote_requests($_GET['id']);
	$objQuote_requests->setDeleted_at(date("Y-m-d H:i:s"));
	$objQuote_requests->updateQuote_requests(array()," id = '" . $_GET['id'] . "' ");
	
	Notification::pushMessage("Quote Request has been deleted successfully.");
	Redirect::to("quote_requests", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objQuote_requests = Factory::getQuote_requests($_GET['id']);
    $sql = "1=1";
	$quote_requestsList = $objQuote_requests->getQuote_requestsList($sql);
    include("views/view.php");

} else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'deleted_at',
		'created_at',
		'updated_at',
		'name',
		'email',
		'phone',
		'message'
	);


	$objQuote_requests = Factory::getQuote_requests();
	$sql = "`deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR phone LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR email LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$quote_requestsList = $objQuote_requests->getQuote_requestsList($sql);
	$totalFiltered = count($quote_requestsList);
	$totalData = count($quote_requestsList);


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

	$quote_requestsList = $objQuote_requests->getQuote_requestsList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($quote_requestsList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("quote_requests", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("quote_requests", "back", "delete", array("id" => $row['id']));
		$_view = Redirect::getLink("quote_requests", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';


		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row['id'];
		$nestedData[] = '<a href="' . $_view . '"  title="View" alt="View">' . $row['name'] . '</a>';
		$nestedData[] = $row['email'];
		$nestedData[] = $row["phone"];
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
