<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
  //$display="settings";

 if($display=="all") $response = setNotifRecord(); 
 if($display=="settings") $response = setNotifSettings(); 
 if($display=="update") $response = updateNotifMsg(); 


 echo json_encode($response);
//functions ------------------------- 
function setNotifSettings(){
  global $conn;
  $response=array();

 
   $sql = "SELECT * FROM tbl_auto_notification ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $type =  $row["type"];
    $status =  $row["status"];
    $subject =  $row["subject"];
    $message =  $row["message"];

    $response[]=array(
      "id"=>($id),
      "type"=>($type), 
      "status"=>($status), 
      "subject"=>($subject),
      "message"=>($message), 
     );

   }
   return $response;
} 
//functions ------------------------- 
function updateNotifMsg(){
  global $conn;
  $response=array();
  $message=mysqli_real_escape_string($conn,$_POST['message']);
  $id=mysqli_real_escape_string($conn,$_POST['id']);

  $sql = "UPDATE tbl_auto_notification 
  SET message='$message' WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);
  
  $status = "success";
  $error = "";

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );

  
return $response;

} 


function setNotifRecord(){
  global $conn;
  $response=array();

 
   $sql = "SELECT a.*, 
          CONCAT(b.lastname,', ',b.firstname) AS name 
          FROM tbl_user_notification a 
          INNER JOIN tbl_user_account b ON b.id=a.user_id";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $subject =  $row["subject"];
    $message =  $row["message"];
    $date =  convertDateFormat($row["date"]);
    $time =  convertTimeFormat($row["time"]);
    $type =  $row["type"];
    $name =  $row["name"];

    $response[]=array(
      "id"=>($id),
      "subject"=>($subject), 
      "message"=>($message), 
      "date"=>($date),
      "time"=>($time),
      "type"=>($type),
      "name"=>($name)
     );

   }
   return $response;
} 

function convertDateFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y");
 }

function convertTimeFormat($time){
  $time=date_create($time);
  return   date_format($time,"h:i a");
 }
 