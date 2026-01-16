<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 //$display="all";
   
 if($display=="all") $response = getInsRecord();    
 if($display=="delete") $response = deleteIns();       

 echo json_encode($response);
//functions -------------------------  
function deleteIns(){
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
 
function getInsRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM tbl_inst_accnt ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id = $row['id']; 
    $firstname = checkNull($row['firstname']);
    $middlename = checkNull($row['middlename']);
    $lastname = checkNull($row['lastname']);
    $extension = $row['extension'];
    $name = $firstname. " ".$lastname;;
    $telephone = checkNull($row['tel_number']);
    $mobile = checkNull($row['mobile_number']);
    $mobile = ($mobile<>'N/A')?substr($mobile, 2):$mobile;
    $email = checkNull($row['email']);
    $fblink = checkNull($row['fb_link']);
    $username = $row['username'];
    $schoolname = $row['schoolname']; 
   
    $response[]=array(
      "id"=>($id),
      "firstname"=>($firstname), 
      "middlename"=>($middlename), 
      "lastname"=>($lastname), 
      "extension"=>($extension), 
      "name"=>($name), 
      "mobile"=>($mobile),
      "telephone"=>($telephone),
      "email"=>($email),
      "fblink"=>($fblink),
      "username"=>($username),
      "school_name"=>($schoolname)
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
 
 function checkNullPic($value){
      
  return (file_exists('../../img/profile_pic/'.$value) && $value<>null && $value<>'')?'img/profile_pic/'.$value:'img/user_avatar.png';
  }
  function checkNull($value){
    return ($value<>null && $value<>'')?$value:'N/A';
  }