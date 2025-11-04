<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$root_dir="../";
require($root_dir.'includes/global.php');


$allowedModule = [
	'job_posting' => ['add', 'list', 'edit', 'view', 'delete', 'jsonlist'],
	'careers' => ['add', 'list', 'edit', 'view', 'delete', 'jsonlist'],
	'default' => ['default'],
	'adminUser' => ['profile'],
]; 

if ($_SESSION['admin_user']['role'] == 1 && !array_key_exists($_GET['dxm'], $allowedModule)) {
	header("Location: index.php?dxm=default&dxc=default&dxa=default");
} else if ($_SESSION['admin_user']['role'] == 1 && array_key_exists($_GET['dxm'], $allowedModule)) {
	if (!in_array( $_GET['dxa'], $allowedModule[$_GET['dxm']] ) ) {
		header("Location: index.php?dxm=default&dxc=default&dxa=default");
	}
}

$dxm = (isset($_GET['dxm']) ? $_GET['dxm'] : "default");
$dxc = (isset($_GET['dxc']) ? $_GET['dxc'] : "default");
$dxa = (isset($_GET['dxa']) ? $_GET['dxa'] : "list");

//include conf file
if(file_exists("{$root_dir}modules/{$dxm}/{$dxm}.conf.php")){
  require_once("{$root_dir}modules/{$dxm}/{$dxm}.conf.php");
}
if(file_exists($root_dir."modules/".$dxm."/".$dxc.".".ucfirst($dxm).".php")){
  include($root_dir."modules/".$dxm."/".$dxc.".".ucfirst($dxm).".php");
}
/********** dashboard  **************/
?>


