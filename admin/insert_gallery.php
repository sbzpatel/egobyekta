<?php 
	session_start();
	require('libs/library_fnc.php');
	$username = $_SESSION['user_name'];
	if(isset($_SESSION['user_name'])=='')
	{
		header('Location:index.php');
		exit();
	}

	$maincat_id=strip_tags($_POST['maincat_id']);
	$sorting_no=strip_tags($_POST['sorting_no']);	//echo "<pre>";	$count = count($_FILES['image']['type']);	//echo "<br>";					for($i=0;$i<$count;$i++)	{
		$file_type = $_FILES['image']['type'][$i];
		$file_tmp = $_FILES['image']['tmp_name'][$i];
		$file_nm = $_FILES['image']['name'][$i];
		if($file_type=='image/jpeg' || $file_type=='image/png')
		{
			$folder = "../assets/";
			$img_filename = $folder.time().$file_nm;
			$full_name = time().$file_nm;			// echo "<br>";
			move_uploaded_file($file_tmp,$img_filename);
			$sql = "INSERT INTO gallery set maincat_id='$maincat_id',image='$full_name',sorting_no='$sorting_no'";
			$result = mysql_query($sql);
		}	}//exit;
	header('location:gallery.php');
?>