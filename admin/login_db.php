<?php
$root_dir="../";
require($root_dir.'includes/global.php');

$objAdmin = new AdminUser();

$tmp= $objAdmin->fetchAll("email = '".$_POST['email']."' and password = '".md5($_POST['password'])."' and status = 1");

if(count($tmp)>0){
	if(!isset($_SESSION['admin_user'])){
		$_SESSION['admin_user']=array();
	}
	
	$_SESSION['admin_user']['id']=$tmp[0]['id'];
	$_SESSION['admin_user']['userEmail']=$tmp[0]['email'];
	$_SESSION['admin_user']['userFirstName']=$tmp[0]['firstName'];
	$_SESSION['admin_user']['userLastName']=$tmp[0]['lastName'];
	$_SESSION['admin_user']['role']=$tmp[0]['role'];
	
	Redirect::to("default","default","default");
}
Notification::pushError("Invalid username or password");
header("location:login.php?err=1");
exit();
?>