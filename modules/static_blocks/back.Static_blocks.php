<?php
$seo_title = "Manage Static Block";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objStatic_blocks = Factory::getStatic_blocks();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);

		$objStatic_blocks->deleteStatic_blocks("id in (" . $_ckechIds . ")");


		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("static_blocks", "back", "list");
}


if ($dxa == "list") {

	$objStatic_blocks = Factory::getStatic_blocks();
	$sql = " `deleted_at` IS NULL";

	$static_blocksList = $objStatic_blocks->getStatic_blocksList($sql);
	

	include("views/list.php");
} else if ($dxa == "add") {

	$objStatic_blocks = Factory::getStatic_blocks();


	if ($_POST) {

		$objStatic_blocks->setKey($_POST['key']);
		$objStatic_blocks->setValue($_POST['value']);
		$objStatic_blocks->setCreated_at(date("Y-m-d H:i:s"));
		$objStatic_blocks->setDeleted_at(Null);
		$objStatic_blocks->setUpdated_at(Null);

		
		$_validateOptions = array('duplicatekey' => true);
	


		if ($objStatic_blocks->validate($_validateOptions)) {
			if ($lastId = $objStatic_blocks->addStatic_blocks()) {
				Notification::pushMessage("Static block has been added successfully");
				Redirect::to("static_blocks", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objStatic_blocks = Factory::getStatic_blocks($_GET['id']);
	if ($_POST) {

		$objStatic_blocks->setKey($_POST['key']);
		$objStatic_blocks->setValue($_POST['value']);
		$objStatic_blocks->setUpdated_at(date("Y-m-d H:i:s"));


	$_validateOptions = array('duplicatekey' => true);


		if ($objStatic_blocks->validate($_validateOptions)) {

			if ($objStatic_blocks->updateStatic_blocks(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Static block has been updated successfully");
				Redirect::to("static_blocks", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


	$objStatic_blocks = Factory::getStatic_blocks($_GET['id']);
	$objStatic_blocks->setDeleted_at(date("Y-m-d H:i:s"));
	$objStatic_blocks->updateStatic_blocks(array()," id = '" . $_GET['id'] . "' ");




	Notification::pushMessage("Static block has been deleted successfully.");
	Redirect::to("static_blocks", "back", "list");
 
}else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

$objStatic_blocks = Factory::getStatic_blocks($_GET['id']);
$sql = "1=1";
$static_blocksList = $objStatic_blocks->getStatic_blocksList($sql);

    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'key',
		'value',
	);


	$objStatic_blocks = Factory::getStatic_blocks();
	$sql = "`deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( `key` LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR `value` LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$static_blocksList = $objStatic_blocks->getStatic_blocksList($sql);
	$totalFiltered = count($static_blocksList);
	$totalData = count($static_blocksList);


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

	$static_blocksList = $objStatic_blocks->getStatic_blocksList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($static_blocksList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("static_blocks", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("static_blocks", "back", "delete", array("id" => $row['id']));
		$_view = Redirect::getLink("static_blocks", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';




		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] =$row["id"];
		$nestedData[] = '<a href="' . $_view . '" >'.$row["key"].'</a>';
		$nestedData[] = strip_tags($row['value']);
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
 