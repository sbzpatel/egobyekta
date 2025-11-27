<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}

	$vcat_name=strip_tags($_POST['vcat_name']);
	
	$sql = "INSERT INTO videos_categories set vcat_name='$vcat_name'";
	$result = mysql_query($sql);

	
	
	header('location:videocat.php');
	
?>