<?php
$seo_title = "Manage Exhibitions";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objExhibitions = Factory::getExhibitions();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);
		$objExhibitions->deleteExhibitions("id in (" . $_ckechIds . ")");

		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("exhibitions", "back", "list");
}


if ($dxa == "list") {

	$objExhibitions = Factory::getExhibitions();
	$sql = " `deleted_at` IS NULL";
	$exhibitionsList = $objExhibitions->getExhibitionsList($sql);

	include("views/list.php");
} else if ($dxa == "add") {

	$objExhibitions = Factory::getExhibitions();

    // 


	if ($_POST) {

		$objExhibitions->setExhibition($_POST['exhibition']);
		$objExhibitions->setCompany_name($_POST['company_name']);
		$objExhibitions->setFirst_name($_POST['first_name']);
		$objExhibitions->setLast_name($_POST['last_name']);
		$objExhibitions->setAddress($_POST['address']);
		$objExhibitions->setCity($_POST['city']);
		$objExhibitions->setState($_POST['state']);
		$objExhibitions->setZip($_POST['zip']);
		$objExhibitions->setCountry($_POST['country']);
		$objExhibitions->setCode($_POST['code']);
		$objExhibitions->setPhone($_POST['phone']);
		$objExhibitions->setMobile($_POST['mobile']);
		$objExhibitions->setEmail($_POST['email']);
		$objExhibitions->setInterested_products(json_encode($_POST['interested_products']));
		$objExhibitions->setMessage($_POST['message']);
        $objExhibitions->setDate(date("Y-m-d H:i:s"));
        $objExhibitions->setCreated_at(date("Y-m-d H:i:s"));
		$objExhibitions->setDeleted_at(Null);
		$objExhibitions->setUpdated_at(Null);
		
        

		$_validateOptions = array('checkphone' => true, 'checkmobile' => true, 'duplicateEmail' => true);
		if ($objExhibitions->validate($_validateOptions)) {

			if ($lastId = $objExhibitions->addExhibitions()) {
				Notification::pushMessage("Exhibitions  has been added successfully");
				Redirect::to("exhibitions", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objExhibitions = Factory::getExhibitions($_GET['id']);
	if ($_POST) {

		$objExhibitions->setExhibition($_POST['exhibition']);
		$objExhibitions->setCompany_name($_POST['company_name']);
		$objExhibitions->setFirst_name($_POST['first_name']);
		$objExhibitions->setLast_name($_POST['last_name']);
		$objExhibitions->setAddress($_POST['address']);
		$objExhibitions->setCity($_POST['city']);
		$objExhibitions->setState($_POST['state']);
		$objExhibitions->setZip($_POST['zip']);
		$objExhibitions->setCountry($_POST['country']);
		$objExhibitions->setCode($_POST['code']);
		$objExhibitions->setPhone($_POST['phone']);
		$objExhibitions->setMobile($_POST['mobile']);
		$objExhibitions->setEmail($_POST['email']);
		$objExhibitions->setInterested_products(json_encode($_POST['interested_products']));
		$objExhibitions->setMessage($_POST['message']);
        $objExhibitions->setDate(date("Y-m-d H:i:s"));
        $objExhibitions->setUpdated_at(date("Y-m-d H:i:s"));
		$_validateOptions = array();


		$_validateOptions = array('checkphone' => true, 'checkmobile' => true, 'duplicateEmail' => true);

		if ($objExhibitions->validate($_validateOptions)) {
			if ($objExhibitions->updateExhibitions(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Exhibitions has been updated successfully");
				Redirect::to("exhibitions", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objExhibitions = Factory::getExhibitions($_GET['id']);
	$objExhibitions->setDeleted_at(date("Y-m-d H:i:s"));
	$objExhibitions->updateExhibitions(array()," id = '" . $_GET['id'] . "' ");

	Notification::pushMessage("Exhibitions has been deleted successfully.");
	Redirect::to("exhibitions", "back", "list");

} 
else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

$objExhibitions = Factory::getExhibitions($_GET['id']);
$sql = "1=1";
$exhibitionsList = $objExhibitions->getExhibitionsList($sql);

    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'exhibition',
		'company_name',
		'first_name',
		'last_name',
		'address',
		'city',
		'state',
		'zip',
		'country',
		'code',
		'phone',
		'mobile',
		'email',
		'interested_products',
		'message',
		'date'
	);


	$objExhibitions = Factory::getExhibitions();
	$sql = " `deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( exhibition LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR company_name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR first_name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR last_name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR address LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR city LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR state LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR zip LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR country LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR code LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR phone LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR mobile LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR email LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR interested_products LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR date LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$exhibitionsList = $objExhibitions->getExhibitionsList($sql);
	$totalFiltered = count($exhibitionsList);
	$totalData = count($exhibitionsList);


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

	$exhibitionsList = $objExhibitions->getExhibitionsList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($exhibitionsList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("exhibitions", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("exhibitions", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("exhibitions", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';


		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row["id"];
        $nestedData[] = '<a href="' . $_view . '" >'.$row["exhibition"].'</a>';        
		$nestedData[] = $row["company_name"];
		$nestedData[] = ucfirst($row['first_name']);
		$nestedData[] = ucfirst($row['last_name']);
		$nestedData[] = $row["address"];
		$nestedData[] = $row["city"];
		$nestedData[] = $row["state"];
		$nestedData[] = $row["zip"];
		$nestedData[] = $row["country"];
		$nestedData[] = $row["code"];
		$nestedData[] = $row["phone"];
		$nestedData[] = $row["mobile"];
		$nestedData[] = $row["email"];
		$nestedData[] = $row["interested_products"];
		$nestedData[] = $row["message"];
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
