<?php

session_start();
require_once("../../db/databaseConnection.php");

 $response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);

 // $display="user";

 if($display=="user") $response = getNotifStud();  
 

 echo json_encode($response);
//functions -------------------------
 
function getNotifStud(){
  $user_id = $_SESSION['id'];
 // $user_id = '6162';
   date_default_timezone_set('Asia/Manila');
   $date=date('Y-m-d');
  
    global $conn;
    $response=array(); 
 
     $sql = "SELECT * FROM tbl_user_notification WHERE user_id='$user_id' AND type='notification' ORDER BY id DESC LIMIT 4  ";

     $query = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($query)){

       $id = $row["id"];
       $subject = $row["subject"];
       $message =  ($row["message"]);
       $message_orig =  ($row["message"]);
       $message =  mb_strimwidth($message, 0, 120, " ..."); 
       $date = $row["date"];
       $time = $row["time"];
       $type = $row["type"];
       $notif_unseen = $row["notif_unseen"];
       $notif_click = $row["notif_click"];
       $time_diff = $row["notif_click"];
       $time_diff=timediff(($date . " ".$time));
      
     $response[]=array(
   				     "id"=>($id),
                "subject"=>($subject),
                "message"=>($message),
                "message_orig"=>($message_orig),
                "date"=>convertDateFormat($date),
                "time"=>(convertTimeFormat($time)),
                "time_diff"=>($time_diff),
                "type"=>($type),
                "notif_unseen"=>($notif_unseen),
                "notif_click"=>($notif_click)
     );

     }
     $response[]=array(
      "countnotif"=>(countnotif($user_id))
    );

     return $response;



 }
 /*
function getNotifUser(){
  $id = $_SESSION['id'];
   date_default_timezone_set('Asia/Manila');
   $date=date('Y-m-d');
  
    global $conn;
    $response=array(); 
 
     $sql = "SELECT * FROM activitytbl WHERE user_id='$id'  ORDER BY id DESC LIMIT 4  ";

     $query = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($query)){

       $id = $row["id"];
       $description = $row["description"];
       $date_ =  ($row["date_"]);
       $user_id = $row["user_id"];
       $seen = $row["seen"];
       $type = $row["type"];
       $time = $row["time"];
      // $timedif=timediff(date_create($date_ . " ".$time));
      
     $response[]=array(
   				  "id"=>($id),
                "description"=>($description),
                "user_id"=>($user_id),
                "date_"=>convertDateTimeFormat($date_),
                "time"=>convertTimeFormat($time),
              //  "timedif"=>($timedif),
                "seen"=>($seen),
                "type"=>($type)
     );

     }
     $response[]=array(
      "countnotif"=>(countnotif($user_id))
    );

     return $response;



 }
*/
function convertDateTimeFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y h:i a");
 }
function convertDateFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y");
 }
function convertTimeFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"h:i a");
 }
 	function countnotif($id){
		global $conn;
	   $sql=mysqli_query($conn,"SELECT * FROM countnotiftbl_user WHERE user_id='$id'");
		$numrow = mysqli_num_rows($sql);
		return $numrow;
 
	}
	
function timediff($date_req) {
	date_default_timezone_set('Asia/Manila');
	$date_today=date('Y-m-d H:i:s');
	//$date_old=date("2021-10-24 21:00:00");
	$date_old=date($date_req);
	 
	  
	$date1=strtotime($date_old);
	$date2=strtotime($date_today);
	 
	 
  	$difference = abs($date1 - $date2)/3600; //hours
  	$difference1 = $difference*60; //minutes
	$whole = floor($difference1); 
	$difference2 = ($difference1 - $whole)*60; //seconds
   
	$display="-";
	$c_time =floor($difference);
 	if($c_time>=24 ) $display=  floor($c_time/24). grammar("day",floor($c_time/24))." Ago";
	else if($difference>=1 ) $display=  floor($difference). grammar("hr",floor($difference))." Ago";
    else if($difference1>=1) $display=  floor($difference1). grammar("min",floor($difference1))." Ago";
    else if($difference2>=1) $display=  floor($difference2). grammar("sec",floor($difference2))." Ago";
	else  $display=  floor(diff($date1, $date2)). grammar("day",floor(diff($date1, $date2)))." Ago";	
 
	//echo "<br/> DISPLAY: " .$display;
	
	return $display;
   
	
	
}

function grammar($label,$time){
  if($time==1 && $label=="hr") return " Hr";
  if($time>1 && $label=="hr") return " Hrs";
  if($time==1 && $label=="min") return " Min";
  if($time>1 && $label=="min") return " Mins";
  if($time==1 && $label=="sec") return " Sec";
  if($time>1 && $label=="sec") return " Secs";
  if($time==1 && $label=="day") return " Day";
  if($time>1 && $label=="day") return " Days";
}


function diff($date1, $date2) {
  $diff = abs(strtotime($date2) - strtotime($date1));
  $years = floor($diff / (365*60*60*24));
  $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
  $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24) / (60*60*24));
  
  return $days;
}
?>
