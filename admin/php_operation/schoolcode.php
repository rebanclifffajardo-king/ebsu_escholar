<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 // $display="all";

 if($display=="all") $response = getSchoolRecord();  
 if($display=="update") $response = updateSchools(); 
 if($display=="add") $response = addSchool(); 

 echo json_encode($response);
//functions ------------------------- 
function addSchool(){
  global $conn;
  $response=array(); 
  
  $school=mysqli_real_escape_string($conn,$_POST['school']); 
  
 if(checkExistSchool($school)){

    $response[]=array(
      "status"=>("error"),
      "error"=>("The school already exist!") 
      );
      return $response;
 }
 
  $sql = "INSERT INTO tbl_school(School_name) 
          VALUES('$school') ";
  $query = mysqli_query($conn, $sql); 
  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 
function checkExistSchool($school){
  global $conn;
  $sql = "SELECT * FROM tbl_school  WHERE School_name='$school' ";
  $query = mysqli_query($conn,$sql);
  $exist = mysqli_num_rows($query);
  if($exist) return true;
  else return false;
}
function updateSchools(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $school=mysqli_real_escape_string($conn,$_POST['school']);  

  $sql = "UPDATE tbl_school  SET School_name='$school'  WHERE Id='$id' ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 

function getSchoolRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM tbl_school ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["Id"];
    $School_name =  $row["School_name"];  

    $response[]=array(
      "id"=>($id),
      "school"=>($School_name)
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
 