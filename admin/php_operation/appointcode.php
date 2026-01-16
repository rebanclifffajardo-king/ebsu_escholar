<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 // $display="all";

 if($display=="all") $response = setAppointRecord();  


 echo json_encode($response);
//functions ------------------------- 

function setAppointRecord(){
  global $conn;
  $response=array();

 
   $sql = "SELECT a.*, 
          CONCAT(b.lastname,', ',b.firstname) AS name 
          FROM tbl_appointment a 
          INNER JOIN tbl_applicant_personal_info b ON b.id=a.applicant_id";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $event =  $row["event"]; 
    $date =  convertDateFormat($row["date_time"]);
    $time =  convertTimeFormat($row["date_time"]);
    $status =  $row["status"];
    $name =  $row["name"];
    $date_created =  convertDateTimeFormat($row["date_created"]);

    $response[]=array(
      "id"=>($id),
      "event"=>($event),  
      "date"=>($date),
      "time"=>($time),
      "status"=>($status),
      "date_created"=>($date_created),
      "name"=>($name)
     );

   }
   return $response;
} 

function convertDateFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"(D) M j, Y");
 }

function convertTimeFormat($time){
  $time=date_create($time);
  return   date_format($time,"h:i a");
 }
function convertDateTimeFormat($datetime){
  $datetime=date_create($datetime);
  return date_format($datetime,"(D) M j, Y h:i a");
 }
 