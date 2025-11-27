<?php 
require('libs/library_fnc.php');
session_start();

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();

}

$todo_id=$_GET['todo_id'];
mysql_query("delete from todo_list where id='$todo_id'");
?>