
<?php
//PHP part
require_once("../../db/databaseConnection.php");

$response=array();
session_start(); 
$response_stat = 'success';
$response_err = '';
$save_stat= '';

$req_id = $_POST["req_id"]; 
$message = $_POST["message"]; 

$save_stat='';

try{
 
  
      $sql=" UPDATE tbl_inst_req SET status='pending',message='$message'  WHERE id='$req_id' ";
      $query=$conn->query($sql);   

 
  }catch(Exception $e) {
    $error = 'Message: ' .$e->getMessage();
    $save_stat = $error;
  }
  
 

  if($save_stat<>''){
    $response_stat = 'error';
    $response_err.= $save_stat;
  }

  $response[]=array(
    "status"=>($response_stat),
    "error"=>($response_err)
    );
    
echo json_encode($response);

/* ------------------ functions ------------------ */ 
 
?>