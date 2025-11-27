<?php
session_start();
require('libs/library_fnc.php');
$username = $_POST['user_name']; //Set UserName
$password = $_POST['user_pass']; //Set Password
$msg ='';
if(isset($username, $password)) {
    // To protect MySQL injection (more detail about MySQL injection)
    $myusername = stripslashes($username);
    $mypassword = stripslashes($password);
    $myusername = mysql_real_escape_string($myusername);
    $mypassword = mysql_real_escape_string($mypassword);
    $sql="SELECT * FROM login_admin WHERE user_name='$myusername' and user_pass='$mypassword'";
    $result=mysql_query($sql);
    // Mysql_num_row is counting table row
    $count=mysql_num_rows($result);
    // If result matched $myusername and $mypassword, table row must be 1 row
    if($count==1)
	{
        // Register $myusername, $mypassword and redirect to file "admin.php"
        $_SESSION['user_name']= $username;
        header("location:dashboard.php");
    }
    else
	{
        header("location:index.php?mess=invalid");
    }
}
else {
    header("location:index.php?mess=invalid");
}
?>