<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 // $display="announcement";

 if($display=="announcement") $response = setAnnouncementRecord();  
 if($display=="news") $response = setNewsRecord();  
 if($display=="add") $response = addAnnouncementRecord();  
 if($display=="add_news") $response = addNewsRecord();  
 if($display=="update" || $display=="update_news") $response = updateAnnouncementRecord();  
 if($display=="add_image") $response = uploadImgAnnouncement();  
 if($display=="delete") $response = deleteAnnouncement();  
 if($display=="delete_news") $response = deleteNews();  

 echo json_encode($response); 
function uploadImgAnnouncement(){
  global $conn;
  $response=array(); 

  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d');
 
  $id=($_POST['id']);
  
  $statstatus = "";
  $error = "";


$name = $_FILES['file']['name'];
$fileType = $_FILES['file']['type'];
$temp_name  = $_FILES['file']['tmp_name']; 
$allowed = array("image/jpeg", "image/gif", "image/png");
$location = "../../img/default/news_image/";

if(!in_array($fileType, $allowed)) {
  $statstatus = "error";
  $error = 'Only jpg, gif, and png files are allowed.';

}
else{
  $rand = substr(str_shuffle("1234567890abcdefghijklmnopqrstuvwxyz"), 0, 5);
   $ext = explode('.', $name);
   $newfilename = 'announcement-'.$rand.'-'. date("YmdHis"). '.' . $ext[1];
   $finalpath = $location . $newfilename;

   if(move_uploaded_file($temp_name,$finalpath)){
    $statstatus = "success";
    $error = "";
    
   
  $sql = " UPDATE tbl_dashboard SET image='$newfilename' WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);
  if($query){
    $statstatus = "success";
    $error = "";
  }

  
   }else{
    $statstatus = "error";
    $error = 'The image was not uploaded.';

   }
  

}


  
  $response[]=array(
    "status"=>($statstatus),
     "error"=>($error)
    );
return $response;

} 
function deleteNews(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);  
 
  $sql = "DELETE FROM tbl_dashboard WHERE id='$id' ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error),
  "id"=>($id),
  );

   return $response;
} 
function deleteAnnouncement(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);  
 
  $sql = "DELETE FROM tbl_dashboard WHERE id='$id' ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error),
  "id"=>($id),
  );

   return $response;
} 
function addNewsRecord(){
  global $conn;
  $response=array(); 
 
  $title=mysqli_real_escape_string($conn,$_POST['title']); 
  $message=mysqli_real_escape_string($conn,$_POST['message']); 
 
  date_default_timezone_set('Asia/Manila');
  $dateposted=date('M j, Y');

  $sql = "INSERT INTO tbl_dashboard(display,title,message,dateposted) 
          VALUES('news','$title','$message','$dateposted') ";
  $query = mysqli_query($conn, $sql);
  $id = mysqli_insert_id($conn);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error),
  "id"=>($id),
  );

   return $response;
} 
function addAnnouncementRecord(){
  global $conn;
  $response=array(); 
 
  $title=mysqli_real_escape_string($conn,$_POST['title']); 
  $message=mysqli_real_escape_string($conn,$_POST['message']); 
 
  date_default_timezone_set('Asia/Manila');
  $dateposted=date('M j, Y');

  $sql = "INSERT INTO tbl_dashboard(display,title,message,dateposted) 
          VALUES('announcement','$title','$message','$dateposted') ";
  $query = mysqli_query($conn, $sql);
  $id = mysqli_insert_id($conn);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error),
  "id"=>($id),
  );

   return $response;
} 

function updateAnnouncementRecord(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $title=mysqli_real_escape_string($conn,$_POST['title']); 
  $message=mysqli_real_escape_string($conn,$_POST['message']); 
   
  $sql = "UPDATE tbl_dashboard 
  SET title='$title', message='$message'
  WHERE id='$id' 
   ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error),
  "id"=>($id),
  );

   return $response;
} 
function setAnnouncementRecord(){
  global $conn;
  $response=array();

 
   $sql = "SELECT * FROM tbl_dashboard WHERE display='announcement' ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $display =  $row["display"];
    $title =  $row["title"];
    $dateposted =  ($row["dateposted"]);
    $message = html_entity_decode($row["message"]);
    $image =  checkNull($row["image"]);

    $response[]=array(
      "id"=>($id),
      "display"=>($display), 
      "title"=>($title), 
      "dateposted"=>($dateposted),
      "message"=>($message),
      "image"=>($image) 
     );

   }
   return $response;
} 
function setNewsRecord(){
  global $conn;
  $response=array();

 
   $sql = "SELECT * FROM tbl_dashboard WHERE display='news' ORDER BY id DESC ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $display =  $row["display"];
    $title =  $row["title"];
    $dateposted =  ($row["dateposted"]);
    $message =  html_entity_decode($row["message"]);
    $image =  checkNull($row["image"]);

    $response[]=array(
      "id"=>($id),
      "display"=>($display), 
      "title"=>($title), 
      "dateposted"=>($dateposted),
      "message"=>($message),
      "image"=>($image) 
     );

   }
   return $response;
} 


function checkNull($value){
  return ($value<>'' || $value<>null)?('img/default/news_image/'.$value)
  :'img/default/news_image/newsimage.png';
}