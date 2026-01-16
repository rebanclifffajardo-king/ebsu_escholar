<?php

if(session_id() === "") session_start();
require_once("functions.php");

if(isset($_SESSION['logged_ins'])){
 // $institution = unserialize($_SESSION['institution']);
  $institution = getUserDataIns($_SESSION['id']);
}


   
  
   
 


?>
