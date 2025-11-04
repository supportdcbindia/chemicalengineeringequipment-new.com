<?php
$root_dir="../";
require($root_dir.'includes/global.php');
if (isset($_SESSION['admin_user'])){
	unset($_SESSION['admin_user']);
}
header("location: login.php");
exit();
?>