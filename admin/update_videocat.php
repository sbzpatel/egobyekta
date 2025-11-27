<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}


	$cat_id=$_POST['cat_id'];
	$vcat_name=strip_tags($_POST['vcat_name']);
	
	

	$sql = "update videos_categories set vcat_name='$vcat_name' where id='$cat_id'";
	$result = mysql_query($sql);

	
	header('location:videocat.php');
	
?>