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
	$cat_name=strip_tags($_POST['cat_name']);
	
	

	$sql = "update main_category set cat_name='$cat_name' where id='$cat_id'";
	$result = mysql_query($sql);

	
	header('location:maincat.php');
	
?>