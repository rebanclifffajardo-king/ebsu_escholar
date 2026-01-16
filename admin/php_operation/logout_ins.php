<?php

session_start();
$_SESSION['id']="";
$_SESSION['logged_ins'] = '';
$_SESSION['institution'] = '';
unset($_SESSION['id']);
unset($_SESSION['logged_ins']);
unset($_SESSION['institution']);
	header("location: ../../institution.php");


?>
