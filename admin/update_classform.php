<?php 
session_start();
require('libs/library_fnc.php');

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();
}


	$form_id=$_POST['form_id'];
	$title=$_POST['title'];
	$fields=$_POST['fields'];

	$sql1 = "update cg_form set title='$title',fields='$fields' where id='$form_id'";
	$result1 = mysql_query($sql1);
	
	header('location:class_form.php');
	
?>