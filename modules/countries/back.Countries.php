<?php
$seo_title = "Manage Country";


if (isset($_POST['a']) && $_POST['a'] == "bulkdelete") {

    $objCountries = Factory::getCountries();

    if (isset($_POST['checked'])) {

        $_ckechIds = implode(",", $_POST['checked']);

        $objCountries->deleteCountries("id in (" . $_ckechIds . ")");


        Notification::pushMessage("One or more records have been deleted successfully.");
    }
    Redirect::to("countries", "back", "list");
}


if ($dxa == "list") {

    $objCountries = Factory::getCountries();
    $sql = " `deleted_at` IS NULL";

    $CountriesList = $objCountries->getCountriesList($sql);


    include("views/list.php");
} else if ($dxa == "add") {

    $objCountries = Factory::getCountries();
    // echo "<pre>"; print_r($_POST); exit;


    if ($_POST) {

        $objCountries->setContinent_id($_POST['continent_id']);
        $objCountries->setLom_lead_id($_POST['lom_lead_id']);
        $objCountries->setLom_represitative_id($_POST['lom_represitative_id']);
        $objCountries->setCountry_name($_POST['country_name']);
        $objCountries->setCountry_code($_POST['country_code']);
        $objCountries->setSort_order($_POST['sort_order']);
        $objCountries->setCreated_at(date("Y-m-d H:i:s"));
        $objCountries->setDeleted_at(Null);
        $objCountries->setUpdated_at(Null);


        $_validateOptions = true;



        if ($objCountries->validate($_validateOptions)) {
            if ($lastId = $objCountries->addCountries()) {
                Notification::pushMessage("Country has been added successfully");
                Redirect::to("countries", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "edit" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objCountries = Factory::getCountries($_GET['id']);
    if ($_POST) {

        $objCountries->setContinent_id($_POST['continent_id']);
        $objCountries->setLom_lead_id($_POST['lom_lead_id']);
        $objCountries->setLom_represitative_id($_POST['lom_represitative_id']);
        $objCountries->setCountry_name($_POST['country_name']);
        $objCountries->setCountry_code($_POST['country_code']);
        $objCountries->setSort_order($_POST['sort_order']);
        $objCountries->setUpdated_at(date("Y-m-d H:i:s"));


        $_validateOptions = true;


        if ($objCountries->validate($_validateOptions)) {

            if ($objCountries->updateCountries(array(), " id='" . $_GET['id'] . "'")) {
                Notification::pushMessage("Country has been updated successfully");
                Redirect::to("countries", "back", "list");
            }
        }
    }

    include("views/add-edit.php");
} else if ($dxa == "delete" && isset($_GET['id']) && is_numeric($_GET['id'])) {


    $objCountries = Factory::getCountries($_GET['id']);
    $objCountries->setDeleted_at(date("Y-m-d H:i:s"));
    $objCountries->updateCountries(array(), " id = '" . $_GET['id'] . "' ");




    Notification::pushMessage("Country has been deleted successfully.");
    Redirect::to("countries", "back", "list");
} else if ($dxa == "view" && isset($_GET['id']) && is_numeric($_GET['id'])) {

    $objCountries = Factory::getCountries($_GET['id']);
    $sql = "1=1";
    $CountriesList = $objCountries->getCountriesList($sql);
    $objlom_leads = Factory::getLom_leads($objCountries->getLom_lead_id());
    $objlom_represitatives = Factory::getLom_represitatives($objCountries->getLom_represitative_id());
    $objContinents = Factory::getContinents($objCountries->getContinent_id());

    include("views/view.php");
} else if ($dxa == "jsonlist") {

    $requestData = $_REQUEST;
    $columns = array(
        'id',
        'continent_id',
        'lom_lead_id',
        'lom_represitative_id',
        'country_name',
        'country_code',
        'sort_order'

    );


    $objCountries = Factory::getCountries();
    $sql = "`deleted_at` IS NULL";

    if (!empty($requestData['search']['value'])) {

        $sql .= " and ( lom_lead_id LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR continent_id LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR lom_represitative_id LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR country_name LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR country_code LIKE '%" . $requestData['search']['value'] . "%' ";
        $sql .= " OR sort_order LIKE '%" . $requestData['search']['value'] . "%' )";
    }

    $countriesList = $objCountries->getCountriesList($sql);
    $totalFiltered = count($countriesList);
    $totalData = count($countriesList);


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

    $countriesList = $objCountries->getCountriesList($sql, $order_by, $start, $length);

    $data = array();
    foreach ($countriesList as $row) {

        $nestedData = array();
        $_editLink = Redirect::getLink("countries", "back", "edit", array("id" => $row['id']));
        $_deleteLink = Redirect::getLink("countries", "back", "delete", array("id" => $row['id']));
        $_view = Redirect::getLink("countries", "back", "view", array("id" => $row['id']));

        $_actionHTML = '
			<a href="' . $_editLink . '" class="fa fa-edit" title="Edit" alt="Edit"></a>&nbsp;&nbsp;|&nbsp;&nbsp; 
			<a href="' . $_deleteLink . '" class="fa fa-trash confirmdelete" title="Delete" alt="Delete"></a>';


        $objContinents = Factory::getContinents($row['continent_id']);
        $objLom_leads = Factory::getLom_leads($row['lom_lead_id']);
        $objLom_represitatives = Factory::getLom_represitatives($row['lom_represitative_id']);
        $nestedData[] = '<span class="checkbox-cell" scope="row"><input class="chb_delete" id="check-' . $row['id'] . '" type="checkbox" value="' . $row['id'] . '" name="checked[]"></span>';
        $nestedData[] = $row['id'];
        $nestedData[] = $objContinents->getname();
        $nestedData[] = $objLom_leads->getName();
        $nestedData[] = $objLom_represitatives->getName();
        $nestedData[] = '<a href="' . $_view . '" >' . $row["country_name"] . '</a>';
        $nestedData[] = ($row['country_code']);
        $nestedData[] = ($row['sort_order']);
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
