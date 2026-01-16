<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 //$display="all";

 if($display=="unverified") $response = getAlumniUnverifiedRecord();    
 if($display=="all") $response = getAlumniRecord();    
 if($display=="delete") $response = deleteAlumni();    
 if($display=="delete_reg") $response = deleteRegAlumni();    

 echo json_encode($response);
//functions ------------------------- 
function deleteRegAlumni(){
  global $conn;
  $id=mysqli_real_escape_string($conn,$_POST['id']);

  $sql = "DELETE FROM tbl_tmp_graduate_accnt  WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);

  $status = "success";
  $error = "";

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );

    return $response;
} 
function deleteAlumni(){
  global $conn;
  $id=mysqli_real_escape_string($conn,$_POST['id']);

  $sql = "DELETE FROM tbl_graduate_accnt  WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);

  $status = "success";
  $error = "";

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );

    return $response;
} 

function getAlumniUnverifiedRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM graduate_info_unverified ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id = $row['id'];
    $address = $row['address'];
    $mobile = $row['mobile'];
    $telephone = $row['telephone'];
    $email = $row['email'];
    $fblink = $row['fblink'];
    $username = $row['username'];
    $year_started = $row['year_started'];
    $year_graduated = $row['year_graduated'];
    $employer = $row['employer'];
    $position = $row['position'];
    $no_of_years = $row['no_of_years'];
    $name = $row['name'];
    $scholarship_name = $row['scholarship_name'];
    $school_name = $row['school_name'];
    $course_name = $row['course_name'];
   
    $response[]=array(
      "id"=>($id),
      "name"=>($name),
      "address"=>($address),
      "mobile"=>($mobile),
      "telephone"=>($telephone),
      "email"=>($email),
      "fblink"=>($fblink),
      "username"=>($username),
      "year_started"=>($year_started),
      "year_graduated"=>($year_graduated),
      "employer"=>($employer),
      "position"=>($position),
      "no_of_years"=>($no_of_years),
      "scholarship_name"=>($scholarship_name),
      "school_name"=>($school_name),
      "course_name"=>($course_name),
     );

   }
   return $response;
} 
function getAlumniRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM graduate_info ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id = $row['id'];
    $address = $row['address'];
    $mobile = $row['mobile'];
    $telephone = $row['telephone'];
    $email = $row['email'];
    $fblink = $row['fblink'];
    $username = $row['username'];
    $year_started = $row['year_started'];
    $year_graduated = $row['year_graduated'];
    $employer = $row['employer'];
    $position = $row['position'];
    $no_of_years = $row['no_of_years'];
    $name = $row['name'];
    $scholarship_name = $row['scholarship_name'];
    $school_name = $row['school_name'];
    $course_name = $row['course_name'];
   
    $response[]=array(
      "id"=>($id),
      "name"=>($name),
      "address"=>($address),
      "mobile"=>($mobile),
      "telephone"=>($telephone),
      "email"=>($email),
      "fblink"=>($fblink),
      "username"=>($username),
      "year_started"=>($year_started),
      "year_graduated"=>($year_graduated),
      "employer"=>($employer),
      "position"=>($position),
      "no_of_years"=>($no_of_years),
      "scholarship_name"=>($scholarship_name),
      "school_name"=>($school_name),
      "course_name"=>($course_name),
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
 