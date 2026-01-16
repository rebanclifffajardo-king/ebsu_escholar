<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 //$display="all";

 if($display=="all") $response = getStudentRecord();   
 if($display=="unverified") $response = getUnverifiedRecord();   
 if($display=="delete") $response = deleteStudent();   
 if($display=="delete_reg") $response = deleteRegStudent();   
 if($display=="reset") $response = resetStudentPass();   

 echo json_encode($response);
//functions ------------------------- 


function resetStudentPass(){
  global $conn;
  $id=mysqli_real_escape_string($conn,$_POST['id']);

  $password = '12345';
  $changecost=['cost' => 04,];
  $resetpassword = password_hash($password, PASSWORD_BCRYPT, $changecost);  
  

  $sql = "UPDATE tbl_user_account SET password='$resetpassword' WHERE id='$id'  ";
  $query = mysqli_query($conn,$sql);

  $status = "success";
  $error = "";

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );

    return $response;
} 
 
function deleteRegStudent(){
  global $conn;
  $id=mysqli_real_escape_string($conn,$_POST['id']);

  $sql = "DELETE FROM tbl_tmp_reg_account  WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);

  $status = "success";
  $error = "";

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );

    return $response;
} 
function deleteStudent(){
  global $conn;
  $id=mysqli_real_escape_string($conn,$_POST['id']);

  $sql = "DELETE FROM tbl_user_account  WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);

  $status = "success";
  $error = "";

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );

    return $response;
} 
function getUnverifiedRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM tbl_tmp_reg_account ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id = $row['id'];
    $firstname = $row['firstname'];
    $middlename = $row['middlename'];
    $lastname = $row['lastname'];
    $extension = $row['extension'];
    $mi = ($middlename<>'')?$middlename[0]:'';
    $name = $lastname.', '.$firstname.' '. $extension. ' '.$mi;
    $mobile_number = $row['mobile_number'];
    $tel_number = $row['tel_number'];
    $email = $row['email'];
    $fb_link = $row['fb_link'];
    $username = $row['username'];
    $picprofile = $row['picprofile'];
    $numofscholar = $row['numofscholar'];
    $status_ = ($numofscholar>0)?'applied':'';

    $response[]=array(
      "id"=>($id),
      "name"=>($name),
      "mobile_number"=>($mobile_number),
      "tel_number"=>($tel_number),
      "email"=>($email),
      "fb_link"=>($fb_link),
      "username"=>($username),
      "picprofile"=>($picprofile),
      "numofscholar"=>($numofscholar),
      "status"=>($status_),
     );

   }
   return $response;
} 
function getStudentRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM tbl_user_account ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id = $row['id'];
    $firstname = $row['firstname'];
    $middlename = $row['middlename'];
    $lastname = $row['lastname'];
    $extension = $row['extension'];
    $mi = ($middlename<>'')?$middlename[0]:'';
    $name = $lastname.', '.$firstname.' '. $extension. ' '.$mi;
    $mobile_number = $row['mobile_number'];
    $tel_number = $row['tel_number'];
    $email = $row['email'];
    $fb_link = $row['fb_link'];
    $username = $row['username'];
    $picprofile = $row['picprofile'];
    $numofscholar = $row['numofscholar'];
    $status_ = ($numofscholar>0)?'applied':'';

    $response[]=array(
      "id"=>($id),
      "name"=>($name),
      "mobile_number"=>($mobile_number),
      "tel_number"=>($tel_number),
      "email"=>($email),
      "fb_link"=>($fb_link),
      "username"=>($username),
      "picprofile"=>($picprofile),
      "numofscholar"=>($numofscholar),
      "status"=>($status_),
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
 