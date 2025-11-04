<?php
$seo_title = "Manage Contact Us Message";

if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objContact_Us_Messages = Factory::getContact_us_messages();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);
		$objContact_Us_Messages->deleteContact_us_messages("id in (" . $_ckechIds . ")");

		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("contact_us_messages", "back", "list");
}

if ($dxa == "list") {

	$objContact_Us_Messages = Factory::getContact_us_messages();
	$sql = "1=1";
	$contact_us_messagesList = $objContact_Us_Messages->getContact_us_messagesList($sql);
	
	include("views/list.php");
} else if ($dxa == "add") {

	$objContact_Us_Messages = Factory::getContact_us_messages();

	if ($_POST) {

		$objContact_Us_Messages->setName($_POST['name']);
		$objContact_Us_Messages->setcompany_name($_POST['company_name']);
		$objContact_Us_Messages->setAddress($_POST['address']);
		$objContact_Us_Messages->setcontact_number($_POST['contact_number']);
        $objContact_Us_Messages->setEmail($_POST['email']);
        $objContact_Us_Messages->setSubject($_POST['subject']);
        $objContact_Us_Messages->setMessage($_POST['message']);
		$objContact_Us_Messages->setCreated_at(date("Y-m-d H:i:s"));
		$objContact_Us_Messages->setDeleted_at(NULL);
		$objContact_Us_Messages->setUpdated_at(NULL);

		$_validateOptions = true;
		if ($objContact_Us_Messages->validate($_validateOptions)) {
			if ($lastId = $objContact_Us_Messages->addContact_us_messages()) {
				Notification::pushMessage("Contact Us Message has been added successfully");
				Redirect::to("contact_us_messages", "back", "list");
			}
		}
	}
	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objContact_Us_Messages = Factory::getContact_us_messages($_GET['id']);

	if ($_POST) {

		$objContact_Us_Messages->setName($_POST['name']);
		$objContact_Us_Messages->setcompany_name($_POST['company_name']);
		$objContact_Us_Messages->setAddress($_POST['address']);
		$objContact_Us_Messages->setcontact_number($_POST['contact_number']);
        $objContact_Us_Messages->setEmail($_POST['email']);
        $objContact_Us_Messages->setSubject($_POST['subject']);
        $objContact_Us_Messages->setMessage($_POST['message']);
		$objContact_Us_Messages->setCreated_at(date("Y-m-d H:i:s"));
		$objContact_Us_Messages->setDeleted_at(NULL);
		$objContact_Us_Messages->setUpdated_at(date("Y-m-d H:i:s"));
		$_validateOptions = array();


		$_validateOptions = true;

		if ($objContact_Us_Messages->validate($_validateOptions)) {
			if ($objContact_Us_Messages->updateContact_us_messages(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Contact Us Message has been updated successfully");
				Redirect::to("contact_us_messages", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objContact_Us_Messages = Factory::getContact_us_messages($_GET['id']);
	$objContact_Us_Messages->setDeleted_at(date("Y-m-d H:i:s"));
	$objContact_Us_Messages->updateContact_us_messages(array()," id = '" . $_GET['id'] . "' ");
	
	Notification::pushMessage("Contact Us Message has been deleted successfully.");
	Redirect::to("contact_us_messages", "back", "list");

}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

$objContact_Us_Messages = Factory::getContact_us_messages($_GET['id']);
$sql = "1=1";
$contact_us_messagesList = $objContact_Us_Messages->getContact_us_messagesList($sql);
    include("views/view.php");

} else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'deleted_at',
		'created_at',
		'updated_at',
		'name',
		'company_name',
		'address',
        'contact_number',
        'email',
        'subject',
		'message'
	);


	$objContact_Us_Messages = Factory::getContact_us_messages();
	$sql = "`deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR company_name LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR address LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR contact_number LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR subject LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR email LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$contact_us_messagesList = $objContact_Us_Messages->getContact_us_messagesList($sql);
	$totalFiltered = count($contact_us_messagesList);
	$totalData = count($contact_us_messagesList);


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

	$contact_us_messagesList = $objContact_Us_Messages->getContact_us_messagesList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($contact_us_messagesList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("contact_us_messages", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("contact_us_messages", "back", "delete", array("id" => $row['id']));
		$_view = Redirect::getLink("contact_us_messages", "back", "view", array("id" => $row['id']));


		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';


		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row['id'];
		$nestedData[] = '<a href="'. $_view .'" title="View" alt="View">' . $row['name'] . '</a>';
		$nestedData[] = $row['company_name'];
		$nestedData[] = $row["address"];
        $nestedData[] = $row["contact_number"];
        $nestedData[] = $row["email"];
        $nestedData[] = $row["subject"];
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
