<?php
$seo_title = "Manage Careers";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

	$objCareers = Factory::getCareers();

	if (isset($_POST['checked'])) {

		$_ckechIds = implode(",", $_POST['checked']);
		$objCareers->deleteCareers("id in (" . $_ckechIds . ")");

		Notification::pushMessage("One or more records have been deleted successfully.");
	}
	Redirect::to("careers", "back", "list");
}


if ($dxa == "list") {

	$objCareers = Factory::getCareers();
	$sql = " `deleted_at` IS NULL";
	$careersList = $objCareers->getCareersList($sql);

	include("views/list.php");
} else if ($dxa == "add") {

	$objCareers = Factory::getCareers();
	if ($_POST) {
		
	
		$job_post_id = '';
		$job_post_name = '';
		if ($_POST['job_post_name'] == 0) {
			$job_post_id = 0;
			$job_post_name = Null;
		} else {
			$objJob_posting = Factory::getJob_posting();
			$sql = "id=".$_POST['job_post_name'];
			$objJob_posting = $objJob_posting->getJob_postingList($sql);
			
			$job_post_id = $_POST['job_post_name'];
			$job_post_name = $objJob_posting[0]['jobName'];
		}
	
		$objCareers->setjob_post_id($job_post_id);
		$objCareers->setjob_post_name($job_post_name);
		$objCareers->setFname($_POST['fname']);
		$objCareers->setLname($_POST['lname']);
		$objCareers->setAddress($_POST['address']);
		$objCareers->setCity($_POST['city']);
		$objCareers->setState($_POST['state']);
		$objCareers->setZip($_POST['zip']);
		$objCareers->setCountry($_POST['country']);
		$objCareers->setPhone($_POST['phone']);
		$objCareers->setP_code($_POST['p_code']);
		$objCareers->setMobile($_POST['mobile']);
		$objCareers->setEmail($_POST['email']);
		$objCareers->setDob($_POST['dob']);
		$objCareers->setPresent_company($_POST['present_company']);
		$objCareers->setPresent_designation($_POST['present_designation']);
		$objCareers->setPresent_job_location($_POST['present_job_location']);
		$objCareers->setPresent_job_description($_POST['present_job_description']);
		$objCareers->setNotice_period($_POST['notice_period']);
		$objCareers->setQualification($_POST['qualification']);
		$objCareers->setT_exp($_POST['t_exp']);
		$objCareers->setP_ctc($_POST['p_ctc']);
		$objCareers->setPost_apply($_POST['post_apply']);
		$objCareers->setE_ctc($_POST['e_ctc']);
		$objCareers->setMessage($_POST['message']);
        $objCareers->setCreated_at(date("Y-m-d H:i:s"));
		$objCareers->setDeleted_at(Null);
		$objCareers->setUpdated_at(Null);

		
		if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/careers/image/");
            if ($res['1'] == "") {
                $objCareers->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
        if (isset($_FILES['resume']) && $_FILES['resume']['name'] != "") {
            $res = uploadPdfFile($_FILES['resume'], "../upload/careers/resume/");
            if ($res['1'] == "") {
                $objCareers->setResume($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }

		$_validateOptions =  true;
		if ($objCareers->validate($_validateOptions)) {

			if ($lastId = $objCareers->addCareers()) {
				Notification::pushMessage("Careers  has been added successfully");
				Redirect::to("careers", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objCareers = Factory::getCareers($_GET['id']);
	if ($_POST) {
		$job_post_id = '';
		$job_post_name = '';
		if ($_POST['job_post_name'] == 0) {
			$job_post_id = 0;
			$job_post_name = Null;
		} else {
			$objJob_posting = Factory::getJob_posting();
			$sql = "id=".$_POST['job_post_name'];
			$objJob_posting = $objJob_posting->getJob_postingList($sql);
			
			$job_post_id = $_POST['job_post_name'];
			$job_post_name = $objJob_posting[0]['jobName'];
		}

		$objCareers->setjob_post_id($job_post_id);
		$objCareers->setjob_post_name($job_post_name);
		$objCareers->setFname($_POST['fname']);
		$objCareers->setLname($_POST['lname']);
		$objCareers->setAddress($_POST['address']);
		$objCareers->setCity($_POST['city']);
		$objCareers->setState($_POST['state']);
		$objCareers->setZip($_POST['zip']);
		$objCareers->setCountry($_POST['country']);
		$objCareers->setPhone($_POST['phone']);
		$objCareers->setP_code($_POST['p_code']);
		$objCareers->setMobile($_POST['mobile']);
		$objCareers->setEmail($_POST['email']);
		$objCareers->setPresent_company($_POST['present_company']);
		$objCareers->setPresent_designation($_POST['present_designation']);
		$objCareers->setPresent_job_location($_POST['present_job_location']);
		$objCareers->setPresent_job_description($_POST['present_job_description']);
		$objCareers->setNotice_period($_POST['notice_period']);
		$objCareers->setQualification($_POST['qualification']);
		$objCareers->setT_exp($_POST['t_exp']);
		$objCareers->setP_ctc($_POST['p_ctc']);
		$objCareers->setPost_apply($_POST['post_apply']);
		$objCareers->setE_ctc($_POST['e_ctc']);
		$objCareers->setImage($objCareers->getImage());
		$objCareers->setResume($objCareers->getResume());
		$objCareers->setMessage($_POST['message']);
		$objCareers->setDob($_POST['dob']);
        $objCareers->setUpdated_at(date("Y-m-d H:i:s"));
		


        if (isset($_FILES['image']) && $_FILES['image']['name'] != "") {
            $res = uploadImage($_FILES['image'], "../upload/careers/image/");
            if ($res['1'] == "") {
                $objCareers->setImage($res['0']);
            } else {
                $_SESSION['error_msg'][] = $res['0'];
            }
        }
        if (isset($_FILES['resume']) && $_FILES['resume']['name'] != "") {
            $result = uploadPdfFile($_FILES['resume'], "../upload/careers/resume/");
            
            if ($result['1'] == "") {
                $objCareers->setResume($result['0']);
            } else {
                $_SESSION['error_msg'][] = $result['0'];
            }
        }

		$_validateOptions = true;

		if ($objCareers->validate($_validateOptions)) {
			if ($objCareers->updateCareers(array(), " id='" . $_GET['id'] . "'")) {
				Notification::pushMessage("Careers has been updated successfully");
				Redirect::to("careers", "back", "list");
			}
		}
	}

	include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {

	$objCareers = Factory::getCareers($_GET['id']);
	$objCareers->setDeleted_at(date("Y-m-d H:i:s"));
	$objCareers->updateCareers(array()," id = '" . $_GET['id'] . "' ");

	Notification::pushMessage("Careers has been deleted successfully.");
	Redirect::to("careers", "back", "list");

} 
else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {
$objCareers = Factory::getCareers($_GET['id']);
$sql = "1=1";
$careersList = $objCareers->getCareersList($sql);

    include("views/view.php");

}else if ($dxa == "jsonlist") {

	$requestData = $_REQUEST;
	$columns = array(
		'id',
		'fname',
		'lname',
		'address',
		'city',
		'state',
		'zip',
		'country',
		'phone',
		'p_code',
		'mobile',
		'email',
		'dob',
		'present_company',
		'present_designation',
		'present_job_location',
		'present_job_description',
		'notice_period',
		'qualification',
		't_exp',
		'p_ctc',
		'post_apply',
		'e_ctc',
		'image',
		'resume',
		'message',
		'job_post_name'
	);


	$objCareers = Factory::getCareers();
	$sql = " `deleted_at` IS NULL";

	if (!empty($requestData['search']['value'])) {

		$sql .= " and ( fname LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR lname LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR address LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR city LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR state LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR zip LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR country LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR phone LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR p_code LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR mobile LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR email LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR dob LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR present_company LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR present_designation LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR qualification LIKE '%" . $requestData['search']['value'] . "%' ";
		$sql .= " OR job_post_name LIKE '%" . $requestData['search']['value'] . "%' )";
	}

	$careersList = $objCareers->getCareersList($sql);
	$totalFiltered = count($careersList);
	$totalData = count($careersList);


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

	$careersList = $objCareers->getCareersList($sql, $order_by, $start, $length);

	$data = array();
	foreach ($careersList as $row) {

		$nestedData = array();
		$_editLink = Redirect::getLink("careers", "back", "edit", array("id" => $row['id']));
		$_deleteLink = Redirect::getLink("careers", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("careers", "back", "view", array("id" => $row['id']));

		$_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';


		$nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
		$nestedData[] = $row["id"];
        $nestedData[] = '<a href="' . $_view . '" >'.$row["fname"].'</a>';
		$nestedData[] = $row["lname"];
		$nestedData[] = $row["address"];
		$nestedData[] = $row["city"];
		$nestedData[] = $row["state"];
		$nestedData[] = $row["zip"];
		$nestedData[] = $row["country"];
		$nestedData[] = $row["phone"];
		$nestedData[] = $row["p_code"];
		$nestedData[] = $row["mobile"];
		$nestedData[] = $row["email"];
		$nestedData[] = $row["dob"];
		$nestedData[] = $row["present_company"];
		$nestedData[] = $row["present_designation"];
		$nestedData[] = $row["qualification"];
		$nestedData[] = $row["job_post_name"];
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
