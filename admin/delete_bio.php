<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}

$bio=$_GET['bio'];
mysql_query("delete from vta_bio where id='$bio'");

?>