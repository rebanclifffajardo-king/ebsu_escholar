<?php
 require_once("functions.php");
//if(session_status() !== PHP_SESSION_ACTIVE) session_start();


if(!isset($_SESSION['logged'])){
		header("location: login.php");
}

if(!isset($_SESSION['type']) || $_SESSION['type']<>'admin'){
  header("location: login.php");
}

  $admin_id = $_SESSION['id'];
  $admin = getUserData($admin_id);
 
 

?>
