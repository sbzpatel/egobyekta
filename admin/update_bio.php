<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}


	$bio_id=$_POST['bio_id'];
	$description=$_POST['description'];
	
	$file_type = $_FILES['bio_image']['type'];
	$file_tmp = $_FILES['bio_image']['tmp_name'];
	$file_nm = $_FILES['bio_image']['name'];
	if($file_type=='image/jpeg' || $file_type=='image/jpg' || $file_type=='image/png' )
	{
		$folder = "../assest/bio_img/";
		$img_filename = $folder.time().$file_nm;
		$full_name = time().$file_nm;
		move_uploaded_file($file_tmp,$img_filename);

		$sql = "update vta_bio set description='$description', bio_image='$full_name' where id='$bio_id'";
		$result = mysql_query($sql);
	}else
	{
		$full_name = strip_tags($_POST['bio_image']);
		$sql1 = "update vta_bio set description='$description', bio_image='$full_name' where id='$bio_id'";
		$result1 = mysql_query($sql1);
	}

	
	header('location:bio.php');
	
?>