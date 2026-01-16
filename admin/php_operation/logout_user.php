<?php

session_start();
$_SESSION['id']="";
$_SESSION['logged'] = '';
$_SESSION['user'] = '';
unset($_SESSION['id']);
unset($_SESSION['logged']);
unset($_SESSION['user']);
	header("location: ../../index.php");


?>
