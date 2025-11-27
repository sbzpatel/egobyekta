<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}


	$video_id=$_POST['video_id'];
	$vcat_id=strip_tags($_POST['vcat_id']);
	$video_link=strip_tags($_POST['video_link']);
	
	

	$sql = "update videolink set vcat_id='$vcat_id',video_link='$video_link' where id='$video_id'";
	$result = mysql_query($sql);

	
	
	header('location:video.php');
	
?>