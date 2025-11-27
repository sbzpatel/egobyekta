<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}


	$gall_id=$_POST['gall_id'];
	$maincat_id=strip_tags($_POST['maincat_id']);
	$sorting_no=strip_tags($_POST['sorting_no']);
	
	$file_type = $_FILES['image']['type'];
	$file_tmp = $_FILES['image']['tmp_name'];
	$file_nm = $_FILES['image']['name'];
	if($file_type=='image/jpeg' || $file_type=='image/jpg' || $file_type=='image/png' )
	{
		$folder = "../assest/port_gallery/";
		$img_filename = $folder.time().$file_nm;
		$full_name = time().$file_nm;
		move_uploaded_file($file_tmp,$img_filename);

		$sql = "update gallery set maincat_id='$maincat_id',image='$full_name',sorting_no='$sorting_no' where id='$gall_id'";
		$result = mysql_query($sql);

	}else
	{
		$full_name = strip_tags($_POST['image']);
		$sql1 = "update gallery set maincat_id='$maincat_id',image='$full_name',sorting_no='$sorting_no' where id='$gall_id'";
		$result1 = mysql_query($sql1);
	}	

	
	header('location:gallery.php');
	
?>