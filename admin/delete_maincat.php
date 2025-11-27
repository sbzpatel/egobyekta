<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}

$maincat=$_GET['maincat'];
mysql_query("delete from main_category where id='$maincat'");

?>