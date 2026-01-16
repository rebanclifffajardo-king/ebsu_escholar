<?php
require_once("functions.php");
//if(session_id() === "") session_start();


 


if(isset($_SESSION['logged']) && isset($_SESSION['type']) && $_SESSION['type']=='user'){
 
  $user = getUserDataStud($_SESSION['id']);

}
 

  
?>
