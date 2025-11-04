<?php
$seo_title = "Manage Users";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objAdminUser = Factory::getAdminUser();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);
		$objAdminUser->deleteAdminuser("id in (" . $_ckechIds . ")");

		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("adminUser", "back", "list");
}


if ($dxa == "list") {

	$objAdminUser = Factory::getAdminUser();
	$sql = " 1=1 ";
	$adminUserList = $objAdminUser->getAdminUserList($sql);

	include("views/list.php");
} else if ($dxa == "add") {

	$objAdminUser = Factory::getAdminUser();
	$objAdminUser->setStatus(1);

	if ($_POST) {

		$objAdminUser->setFirstName($_POST['firstName']);
		$objAdminUser->setLastName($_POST['lastName']);
		$objAdminUser->setEmail($_POST['email']);
		$objAdminUser->setStatus($_POST['status']);
		$objAdminUser->setRole($_POST['role']);
		$objAdminUser->setPassword(md5($_POST['password']));
		$objAdminUser->setConfirmPassword(md5($_POST['conf_password']));

		$_validateOptions = array('checkPassword' => true, 'checkConfirmPassword' => true, 'duplicateEmail' => true);
		if ($objAdminUser->validate($_validateOptions)) {
			if ($lastId = $objAdminUser->addAdminuser()) {
				Notification::pushMessage("Admin User has been added successfully");
				Redirect::to("adminUser", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objAdminUser = Factory::getAdminUser($_GET['id']);
	if ($_POST) {

		$objAdminUser->setFirstName($_POST['firstName']);
		$objAdminUser->setLastName($_POST['lastName']);
		$objAdminUser->setEmail($_POST['email']);
		$objAdminUser->setStatus($_POST['status']);
		$objAdminUser->setRole($_POST['role']);
		$_validateOptions = array();

		if (isset($_POST['password']) && $_POST['password'] != "") {
			$objAdminUser->setPassword(md5($_POST['password']));
			$objAdminUser->setConfirmPassword(md5($_POST['conf_password']));
			$_validateOptions = array('checkPassword' => true, 'checkConfirmPassword' => true);
		}

		$_validateOptions['duplicateEmail'] = true;

		if ($objAdminUser->validate($_validateOptions)) {
			if ($objAdminUser->updateAdminuser(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Admin User has been updated successfully");
				Redirect::to("adminUser", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "profile") {
	$objAdminUser = Factory::getAdminUser($_SESSION['admin_user']['id']);


	if ($_POST) {

		$objAdminUser->setFirstName($_POST['firstName']);
		$objAdminUser->setLastName($_POST['lastName']);

		$_validateOptions = array();
		if (isset($_POST['password']) && $_POST['password'] != "") {
			$objAdminUser->setPassword($_POST['password']);
			$objAdminUser->setConfirmPassword($_POST['conf_password']);
			$_validateOptions = array('checkPassword' => true, 'checkConfirmPassword' => true);
		}


		if ($objAdminUser->validate($_validateOptions)) {
			if ($lastId = $objAdminUser->updateAdminuser(array(), " id='" . $_SESSION['admin_user']['id'] . "'")) {

				$_SESSION['admin_user']['userFirstName'] = trim($_POST['firstName']);
				$_SESSION['admin_user']['userLastName'] = trim($_POST['lastName']);

				Notification::pushMessage("Profile has been updated successfully");
				Redirect::to("adminUser", "back", "profile");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objAdminUser = Factory::getAdminUser($_GET['id']);
	$userList =  $objAdminUser->getAdminUserList();
	if(count($userList) > 1){
		$objAdminUser->deleteAdminuser(" id = '" . $_GET['id'] . "' ");
		Notification::pushMessage("Admin User has been deleted successfully.");
		Redirect::to("adminUser", "back", "list");
	}else{
		Notification::pushError("This user is the last. That's why you can't delete it.");
		Redirect::to("adminUser", "back", "list");
	}

} else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'firstName',
		'lastName',
		'email',
		'status'
	);


	$objAdminUser = Factory::getAdminUser();
	$sql = " 1=1 ";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( firstName LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR lastName LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR email LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$adminUserList = $objAdminUser->getAdminUserList($sql);
	$totalFiltered = count($adminUserList);
	$totalData = count($adminUserList);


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

	$adminUserList = $objAdminUser->getAdminUserList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($adminUserList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("adminUser", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("adminUser", "back", "delete", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';



		if ($row["status"] == 1) {
			$statusHTML = '<span class="badge bg-green">Active</span>';
		} else {
			$statusHTML = '<span class="badge">Inactive</span>';
		}

		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = ucfirst($row['firstName']);
		$nestedData[] = ucfirst($row['lastName']);
		$nestedData[] = $row["email"];
		$nestedData[] = $statusHTML;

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
