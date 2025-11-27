<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}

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

		$sql = "INSERT INTO `vta_bio` (`description`,`bio_image`) VALUES ('$description', '$full_name')";
		$result = mysql_query($sql);
	}
	

	header('location:bio.php');
	
?>