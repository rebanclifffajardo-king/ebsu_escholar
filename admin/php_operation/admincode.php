<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 // $display="all";

 if($display=="all") $response = getAdminRecord();  
 if($display=="update") $response = updateAdmin(); 
 if($display=="deactivate") $response = deactivateAdmin(); 
 if($display=="add") $response = addAdmin(); 
 if($display=="add_ins") $response = addIns(); 

 echo json_encode($response);
//functions ------------------------- 
function addIns(){
  global $conn;
  $response=array(); 
  
  $school_id=mysqli_real_escape_string($conn,$_POST['school_id']); 
  $school_name=mysqli_real_escape_string($conn,$_POST['school_name']); 
  $fname=mysqli_real_escape_string($conn,$_POST['fname']); 
  $mname=mysqli_real_escape_string($conn,$_POST['mname']); 
  $lname=mysqli_real_escape_string($conn,$_POST['lname']); 
  $extension=mysqli_real_escape_string($conn,$_POST['extension']); 
  $mobile=mysqli_real_escape_string($conn,$_POST['mobile']); 
  $telephone=mysqli_real_escape_string($conn,$_POST['telephone']); 
  $email=mysqli_real_escape_string($conn,$_POST['email']); 
  $fb=mysqli_real_escape_string($conn,$_POST['fb']); 
  $username=mysqli_real_escape_string($conn,$_POST['username']); 
  $password=mysqli_real_escape_string($conn,$_POST['password']); 
  
 if(checkExistIns($username)){

    $response[]=array(
      "status"=>("error"),
      "error"=>("The username already exist!") 
      );
      return $response;
 }
 if(checkExistInsSchool($school_id)){

    $response[]=array(
      "status"=>("error"),
      "error"=>("There is already an associated account to this school!") 
      );
      return $response;
 }

  $changecost=['cost' => 04];
  $cbpassword = password_hash($password, PASSWORD_BCRYPT, $changecost);


  $sql = "INSERT INTO tbl_inst_accnt(firstname,middlename,lastname,extension,mobile_number,tel_number,email,fb_link,username,password,schoolname,school_id) 
          VALUES('$fname','$mname','$lname','$extension','$mobile','$telephone','$email','$fb','$username','$cbpassword','$school_name','$school_id') ";
  $query = mysqli_query($conn, $sql); 
  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 
function addAdmin(){
  global $conn;
  $response=array(); 
  
  $fullname=mysqli_real_escape_string($conn,$_POST['fullname']); 
  $username=mysqli_real_escape_string($conn,$_POST['username']); 
  $password=mysqli_real_escape_string($conn,$_POST['password']); 
  
 if(checkExistUser($username)){

    $response[]=array(
      "status"=>("error"),
      "error"=>("The username already exist!") 
      );
      return $response;
 }

  $changecost=['cost' => 04];
  $cbpassword = password_hash($password, PASSWORD_BCRYPT, $changecost);


  $sql = "INSERT INTO tbl_admin_account(name,username,password,status,admin_type) 
          VALUES('$fullname','$username','$cbpassword','Activated','Admin') ";
  $query = mysqli_query($conn, $sql); 
  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 
function checkExistUser($username){
  global $conn;
  $sql = "SELECT * FROM tbl_admin_account  WHERE username='$username' ";
  $query = mysqli_query($conn,$sql);
  $exist = mysqli_num_rows($query);
  if($exist) return true;
  else return false;
}
function checkExistIns($username){
  global $conn;
  $sql = "SELECT * FROM tbl_inst_accnt  WHERE username='$username' ";
  $query = mysqli_query($conn,$sql);
  $exist = mysqli_num_rows($query);
  if($exist) return true;
  else return false;
}
function checkExistInsSchool($id){
  global $conn;
  $sql = "SELECT * FROM tbl_inst_accnt  WHERE school_id='$id' ";
  $query = mysqli_query($conn,$sql);
  $exist = mysqli_num_rows($query);
  if($exist) return true;
  else return false;
}
function deactivateAdmin(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']); 
  $selstatus=mysqli_real_escape_string($conn,$_POST['selstatus']); 

  $sql = "UPDATE tbl_admin_account  SET status='$selstatus'  WHERE id='$id' ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 

function updateAdmin(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $fullname=mysqli_real_escape_string($conn,$_POST['fullname']); 
  $username=mysqli_real_escape_string($conn,$_POST['username']); 


  $sql = "UPDATE tbl_admin_account  SET name='$fullname',username='$username'  WHERE id='$id' ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error) 
  );

   return $response;
} 

function getAdminRecord(){
  global $conn;
  $response=array();

   $sql = "SELECT * FROM tbl_admin_account ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $name =  $row["name"];  
    $username =  $row["username"];  
    $status =  $row["status"];  
    $admin_type =  $row["admin_type"];  

    $response[]=array(
      "id"=>($id),
      "name"=>($name),
      "username"=>($username),
      "status"=>($status),
      "admin_type"=>($admin_type),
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
 