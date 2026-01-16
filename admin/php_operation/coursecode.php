<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 // $display="all";

 if($display=="all") $response = getCourseRecord();  
 if($display=="update") $response = updateCourse(); 
 if($display=="add") $response = addCourse(); 

 echo json_encode($response);
//functions ------------------------- 
function addCourse(){
  global $conn;
  $response=array(); 
  
  $system=mysqli_real_escape_string($conn,$_POST['system']); 
  $college=mysqli_real_escape_string($conn,$_POST['college']); 
  
 if(checkExistCourse($college)){

    $response[]=array(
      "status"=>("error"),
      "error"=>("The course already exist!") 
      );
      return $response;
 }
 
  $sql = "INSERT INTO tbl_course(system,college) 
          VALUES('$system','$college') ";
  $query = mysqli_query($conn, $sql); 
  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 
function checkExistCourse($college){
  global $conn;
  $sql = "SELECT * FROM tbl_course  WHERE college='$college' ";
  $query = mysqli_query($conn,$sql);
  $exist = mysqli_num_rows($query);
  if($exist) return true;
  else return false;
}
function updateCourse(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $system=mysqli_real_escape_string($conn,$_POST['system']); 
  $college=mysqli_real_escape_string($conn,$_POST['college']);   

  $sql = "UPDATE tbl_course  SET system='$system', college='$college'  WHERE id='$id' ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 

function getCourseRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM tbl_course ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $system =  $row["system"];  
    $college =  $row["college"];   

    $response[]=array(
      "id"=>($id),
      "system"=>($system),
      "college"=>($college),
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
function convertDateTimeFormat($datetime){
  $datetime=date_create($datetime);
  return date_format($datetime,"M j, Y h:i a");
 }
 