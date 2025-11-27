<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}

$videocat=$_GET['videocat'];
mysql_query("delete from videos_categories where id='$videocat'");

?>