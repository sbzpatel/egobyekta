<?php 
require('libs/library_fnc.php');
session_start();

$username=$_SESSION['user_name'];
if(isset($_SESSION['user_name'])=='')
{
header('Location:index.php');
	exit();

}

$todo=$_POST['todo'];
mysql_query("insert into todo_list (`task`,`time`,`block`) VALUES('$todo',NOW(),'unblock')" );
header('location:dashboard.php');
?>