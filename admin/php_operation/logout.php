<?php

session_start();
$_SESSION['id']="";
$_SESSION['logged'] = '';
$_SESSION['admintype'] = '';
unset($_SESSION['id']);
unset($_SESSION['logged']);
unset($_SESSION['admintype']);
	header("location: ../login.php");


?>
