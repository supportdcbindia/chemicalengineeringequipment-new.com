<?php
$root_dir = "../";
require($root_dir . 'includes/global.php');

if (isset($_GET['action']) && $_GET['action'] == "getCountry") {
    $states = CountryState::getCountryStates($_GET['selCountry']);
    $data = array();
    if (count($states) > 0) {
        $data['have_states'] = 1;
        $data['states'] = $states;
    } else {
        $data['have_states'] = 0;
    }
    print json_encode($data);
    die();
}
die();
