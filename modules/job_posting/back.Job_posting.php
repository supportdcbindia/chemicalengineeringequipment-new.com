<?php
$seo_title = "Manage Job Posting";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objJob_posting = Factory::getJob_posting();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);
		$objJob_posting->deleteJob_posting("id in (" . $_ckechIds . ")");

		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("job_posting", "back", "list");
}


if ($dxa == "list") {

	$objJob_posting = Factory::getJob_posting();
	$sql = " `deleted_at` IS NULL";
	$Job_postingList = $objJob_posting->getJob_postingList($sql);

	include("views/list.php");
} else if ($dxa == "add") {

	$objJob_posting = Factory::getJob_posting();
    $objJob_posting->setStatus(1);
	if ($_POST) {

	
		$objJob_posting->setjobName($_POST['jobName']);
		$objJob_posting->setPostType($_POST['postType']);
		$objJob_posting->setDepartment($_POST['department']);
		$objJob_posting->setJobPosition($_POST['jobPosition']);
		$objJob_posting->setLocation($_POST['location']);
		$objJob_posting->setJobDescription($_POST['jobDescription']);
		$objJob_posting->setJobRequirements($_POST['jobRequirements']);
        $objJob_posting->setPostOpning_date($_POST['postOpning_date']);
        $objJob_posting->setPostClosing_date($_POST['postClosing_date']);
		$objJob_posting->setStatus($_POST['status']);
        $objJob_posting->setCreated_at(date("Y-m-d H:i:s"));
		$objJob_posting->setDeleted_at(Null);
		$objJob_posting->setUpdated_at(Null);
		

		$_validateOptions =  true;
		if ($objJob_posting->validate($_validateOptions)) {

			if ($lastId = $objJob_posting->addJob_posting()) {
				Notification::pushMessage("Job Posting  has been added successfully");
				Redirect::to("job_posting", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objJob_posting = Factory::getJob_posting($_GET['id']);
	if ($_POST) {

		
 
		$objJob_posting->setjobName($_POST['jobName']);
		$objJob_posting->setPostType($_POST['postType']);
        $objJob_posting->setDepartment($_POST['department']);
		$objJob_posting->setJobPosition($_POST['jobPosition']);
		$objJob_posting->setLocation($_POST['location']);
		$objJob_posting->setJobDescription($_POST['jobDescription']);
		$objJob_posting->setJobRequirements($_POST['jobRequirements']);
        $objJob_posting->setPostOpning_date($_POST['postOpning_date']);
        $objJob_posting->setPostClosing_date($_POST['postClosing_date']);
		$objJob_posting->setStatus($_POST['status']);
        $objJob_posting->setUpdated_at(date("Y-m-d H:i:s"));
        $objJob_posting->setDeleted_at(Null);
			

		$_validateOptions = true;

		if ($objJob_posting->validate($_validateOptions)) {
			if ($objJob_posting->updateJob_posting(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Job Posting has been updated successfully");
				Redirect::to("job_posting", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objJob_posting = Factory::getJob_posting($_GET['id']);
	$objJob_posting->setDeleted_at(date("Y-m-d H:i:s"));
	$objJob_posting->updateJob_posting(array()," id = '" . $_GET['id'] . "' ");

	Notification::pushMessage("Job Posting has been deleted successfully.");
	Redirect::to("job_posting", "back", "list");

} 
else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
$objJob_posting = Factory::getJob_posting($_GET['id']);
$sql = "1=1";
$Job_postingList = $objJob_posting->getJob_postingList($sql);

    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'jobName',
		'department',
		'postType',
		'jobPosition',
		'postOpning_date',
		'postClosing_date',
		'status'
	);


	$objJob_posting = Factory::getJob_posting();
	$sql = " `deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( jobName LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR department LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR postType LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR jobPosition LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR postClosing_date LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR postOpning_date LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR status LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$job_postingList = $objJob_posting->getJob_postingList($sql);
	$totalFiltered = count($job_postingList);
	$totalData = count($job_postingList);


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

	$job_postingList = $objJob_posting->getJob_postingList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($job_postingList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("job_posting", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("job_posting", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("job_posting", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';

            if ($row["status"] == 1) {
                $statusHTML = '<span class="badge bg-green">Active</span>';
            } else {
                $statusHTML = '<span class="badge">Inactive</span>';
            }
    

		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row["id"];
        $nestedData[] = '<a href="' . $_view . '" >'.$row["jobName"].'</a>';
		$nestedData[] = $row["department"];
		$nestedData[] = $row["postType"];
		$nestedData[] = $row["jobPosition"];
		$nestedData[] = $row["postOpning_date"];
		$nestedData[] = $row["postClosing_date"];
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
