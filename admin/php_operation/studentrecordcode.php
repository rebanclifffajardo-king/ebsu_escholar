<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
//$display="change";
if($display=="notify") $response = sendNotifApplicant();
if($display=="new_record") $response = createStudRecord();
if($display=="leave") $response = leaveRequest();
if($display=="change") $response = changeStat();

 if($display=="all") $response = getStudentRecord(); 


 echo json_encode($response);
//functions -------------------------
function changeStat(){
  global $conn;
  $response=array(); 
  $sem=mysqli_real_escape_string($conn,$_POST['sem']);
  $sy=mysqli_real_escape_string($conn,$_POST['sy']); 
  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $school_info_id=mysqli_real_escape_string($conn,$_POST['school_info_id']);
  $reason=mysqli_real_escape_string($conn,$_POST['reason']);
  $stat=mysqli_real_escape_string($conn,$_POST['stat']);

  if(strlen($sy)<>9){
    $status = "error";
    $error = "Invalid School Year";
    $response[]=array("status"=>($status),"error"=>($error));
      return $response;
  }
 
  $school_year_id=getSchoolYrID($sy,$school_info_id);
  $school_year_id= ($school_year_id=="")?setSchoolYrID($sy,$school_info_id):$school_year_id;
  
  updateScholarStatus($id,$stat);

  (checkExistSem($school_year_id,$sem))?
  updateSched($stat,$school_year_id,$sem,$reason)
  :
  insertSched($stat,$sem,$school_year_id,$reason);
  
  
  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}
//functions -------------------------
function leaveRequest(){
  global $conn;
  $response=array(); 

  $sem=mysqli_real_escape_string($conn,$_POST['sem']);
  $sy=mysqli_real_escape_string($conn,$_POST['sy']); 
  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $school_info_id=mysqli_real_escape_string($conn,$_POST['school_info_id']);
  $startDate=mysqli_real_escape_string($conn,$_POST['startDate']);
  $endDate=mysqli_real_escape_string($conn,$_POST['endDate']);

  $status = "success";
  $error = "";

  if(strlen($sy)<>9){
    $status = "error";
    $error = "Invalid School Year";
    $response[]=array("status"=>($status),"error"=>($error));
      return $response;
  }
 
 
  $school_year_id=getSchoolYrID($sy,$school_info_id);
  $school_year_id= ($school_year_id=="")?setSchoolYrID($sy,$school_info_id):$school_year_id;
  
  if($school_year_id<>'' && checkExistSem($school_year_id,$sem)){
    $status = "error";
    $error = "That Semester for the School Year is already exist.";
    $response[]=array("status"=>($status),"error"=>($error));
      return $response;
  }
  
  updateScholarStatus($id,'leave');
  leavePaymentEntry('leave',$sem,$school_year_id);
  addLeaveData('leave',$startDate,$endDate,$id);
   

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}

function checkExistSem($school_year_id,$semester){
  global $conn;
  $sql = "SELECT * FROM tbl_user_school_schedule
          WHERE semester='$semester' AND school_year_id='$school_year_id' ";
  $query = mysqli_query($conn,$sql);
  $exist = mysqli_num_rows($query);
  if($exist) return true;
  else return false;
  
}

function getSchoolYrID($school_year,$school_info_id){
  global $conn;
  $id = "";
  $sql = "SELECT id FROM tbl_user_school_year 
          WHERE school_year='$school_year' AND school_info_id='$school_info_id' ";
  $query = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_assoc($query)){
    $id = $row["id"];
  }
  return $id;
 
}
function setSchoolYrID($school_year,$school_info_id){
  global $conn;
  $sql = "INSERT INTO tbl_user_school_year(school_year,school_info_id) 
          VALUES('$school_year','$school_info_id')";
  $query = mysqli_query($conn,$sql);
  return mysqli_insert_id($conn);

}
  
function addLeaveData($status,$startDate,$endDate,$scholar_id){
  global $conn;
  $sql = "INSERT INTO tbl_user_leave(status,date_from,date_to,scholar_id) 
          VALUES('$status','$startDate','$endDate','$scholar_id')";
  $query = mysqli_query($conn,$sql);

} 
 
function insertSched($status,$semester,$school_year_id,$reason){
  global $conn;
  $sql = "INSERT INTO tbl_user_school_schedule(sem_status,semester,grade,school_year_id) 
          VALUES('$status','$semester','$reason','$school_year_id')";
  $query = mysqli_query($conn,$sql);

} 
function updateSched($status,$school_year_id,$sem,$reason){
  global $conn;
  $sql = "UPDATE tbl_user_school_schedule 
          SET sem_status='$status',
              grade='$reason' 
          WHERE school_year_id='$school_year_id' AND semester='$sem' ";
  $query = mysqli_query($conn,$sql);

} 

 
  
function leavePaymentEntry($status,$semester,$school_year_id){
  global $conn;
  $sql = "INSERT INTO tbl_user_school_schedule(sem_status,semester,school_year_id) 
          VALUES('$status','$semester','$school_year_id')";
  $query = mysqli_query($conn,$sql);

} 
function updateScholarStatus($id,$status){
  global $conn;
  $sql = "UPDATE tbl_user_scholar_id 
  SET status='$status'
  WHERE id='$id'
   ";
  $query = mysqli_query($conn, $sql);

}
function createStudRecord(){
  global $conn;
  $response=array(); 

  $school_id=mysqli_real_escape_string($conn,$_POST['school_id']);
  $duration=mysqli_real_escape_string($conn,$_POST['duration']);
  $sem=mysqli_real_escape_string($conn,$_POST['sem']);
  $sy=mysqli_real_escape_string($conn,$_POST['sy']);
  $yrlvl=mysqli_real_escape_string($conn,$_POST['yrlvl']);
  $amount=mysqli_real_escape_string($conn,$_POST['amount']);
  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $info_id=mysqli_real_escape_string($conn,$_POST['info_id']);

  $status = "success";
  $error = "";
 
  saveScholarData($school_id,$id);
  saveUserSchoolData($duration,$sem,$id);
  saveUserSchoolYearData($yrlvl,$sy,$amount,$info_id);

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}


function saveUserSchoolYearData($yrlvl,$sy,$amount,$info_id){
  global $conn;
  $sql = "INSERT INTO tbl_user_school_year(standing,school_year,entitlement,school_info_id) 
  VALUES('$yrlvl','$sy','$amount','$info_id')";
  $query = mysqli_query($conn, $sql);

}
function saveUserSchoolData($duration,$sem,$id){
  global $conn;
  $sql = "UPDATE tbl_user_school_info 
  SET course_duration='$duration',school_system='$sem' 
  WHERE school_scholar_id='$id'
   ";
  $query = mysqli_query($conn, $sql);
}
function saveScholarData($school_id,$id){
  global $conn;
  $sql = "UPDATE tbl_user_scholar_id 
  SET scholar_id='$school_id'
  WHERE id='$id'
   ";
  $query = mysqli_query($conn, $sql);

}
function sendNotifApplicant(){
  global $conn;
  $response=array(); 
  
  $arrNotif=(isset($_POST['arrNotif']))?$_POST['arrNotif']:[];
  $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
  $notif_content=mysqli_real_escape_string($conn,$_POST['notif_content']);
  $subject=mysqli_real_escape_string($conn,$_POST['subject']);

  $status = "success";
  $error = "";

  if(count($arrApp)>0){
    //loop over values of checked
    foreach($arrApp as $applicant_id){

      foreach($arrNotif as $notiftype) {

        notifyUser($applicant_id,$notiftype,$notif_content,$subject);
  
      }
     
    }  
  }
 

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}

function notifyUser($applicant_id,$notiftype,$msg,$subject){
  $user_id = getUserId($applicant_id);

  if($notiftype=="notification") notifySystem($user_id,$msg,$subject,$notiftype);
  if($notiftype=="sms") notifySMS($user_id,$msg);
  if($notiftype=="email") notifyEmail($user_id,$msg,$subject);
  
}

function notifyEmail($user_id,$msg,$subject){
  $email = getEmail($user_id);
  sendNotifEmail($email,$subject,$msg);
 
  notifySystem($user_id,$msg,$subject,'email');
  
}
function notifySMS($user_id,$msg){
  $phonenumber = getPhone($user_id);
  sendSMSNotif($msg,($phonenumber));

  notifySystem($user_id,$msg,'','phone');
}
function notifySystem($user_id,$msg,$subject,$notiftype){
  global $conn;

  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d');
  $time =date('H:i:s'); 

  $sql = "INSERT INTO tbl_user_notification(subject,message,date,time,type,user_id) 
  VALUES('$subject','$msg','$date','$time','$notiftype','$user_id')";
  $query = mysqli_query($conn, $sql);


}

function getUserId($applicant_id){
  global $conn;
  $user_id = "";
  $sql = "SELECT user_id FROM tbl_applicant_personal_info WHERE id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
  while($row = mysqli_fetch_assoc($query)){
   $user_id= $row['user_id'];
  }
  return $user_id;
}
 
function getStudentRecord(){
  global $conn;
  $response=array();

 
  // $sql = checkParamsSql() . " LIMIT 5";
  $sql = checkParamsSql();
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

   $response[]=$row;

   }
   return $response;



}
function checkParamsSql(){
  global $conn;
  $sql = "";
  $srch_scholar=isset($_POST['srch_scholar'])?mysqli_real_escape_string($conn,$_POST['srch_scholar']):'';
  $srch_course=isset($_POST['srch_course'])?mysqli_real_escape_string($conn,$_POST['srch_course']):'';
  $srch_school=isset($_POST['srch_school'])?mysqli_real_escape_string($conn,$_POST['srch_school']):'';
  $srch_sy=isset($_POST['srch_sy'])?mysqli_real_escape_string($conn,$_POST['srch_sy']):'';
  $srch_sem=isset($_POST['srch_sem'])?mysqli_real_escape_string($conn,$_POST['srch_sem']):'';
  $srch_startDate=isset($_POST['srch_startDate'])?mysqli_real_escape_string($conn,$_POST['srch_startDate']):'';
  $srch_endDate=isset($_POST['srch_endDate'])?mysqli_real_escape_string($conn,$_POST['srch_endDate']):'';
  $srch_startDate1=isset($_POST['srch_startDate1'])?mysqli_real_escape_string($conn,$_POST['srch_startDate1']):'';
  $srch_endDate1=isset($_POST['srch_endDate1'])?mysqli_real_escape_string($conn,$_POST['srch_endDate1']):'';
  $srch_sub_grade=isset($_POST['srch_sub_grade'])?mysqli_real_escape_string($conn,$_POST['srch_sub_grade']):'';
  
  $concatScholar = ($srch_scholar<>"all" && $srch_scholar<>'')?" AND scholarship_id='$srch_scholar' ":'';
  $concatCourse = ($srch_course<>"all" && $srch_course<>'')?" AND course_id='$srch_course' ":'';
  $concatSchool = ($srch_school<>"all" && $srch_school<>'')?" AND school_id='$srch_school' ":'';
  $concatSY = ($srch_sy<>"all" && $srch_sy<>'')?" AND school_year='$srch_sy' ":'';
  $concatSem = ($srch_sem<>"all" && $srch_sem<>'')?" AND school_system='$srch_sem' ":'';
  $concatSubGrade = ($srch_sub_grade<>"all" && $srch_sub_grade<>'')?" AND submit_grade<>'$srch_sub_grade' ":'';
  $concatDateRange = ($srch_endDate<>'' && $srch_startDate<>'')?" AND schedule_fee BETWEEN '$srch_startDate' AND '$srch_endDate' ":'';
  $concatDateRange1 = ($srch_endDate1<>'' && $srch_startDate1<>'')?" AND submit_grade BETWEEN '$srch_startDate1' AND '$srch_endDate1' ":'';
   
  $concatType = " name<>''  ";
    
  $sql = "SELECT * FROM (
          SELECT *, ROW_NUMBER() 
          OVER 
          (PARTITION BY id ORDER BY school_year DESC, semester DESC) AS row_num 
          FROM applicant_sched
          ) t WHERE row_num = 1 
          $concatScholar 
          $concatCourse 
          $concatSchool 
          $concatSY 
          $concatSem 
          $concatSubGrade 
          $concatDateRange 
          $concatDateRange1 ";
  /*
  $sql = "SELECT * FROM applicant_sched WHERE $concatType 
          $concatScholar 
          $concatCourse 
          $concatSchool 
          $concatSY 
          $concatSem 
          $concatSubGrade 
          $concatDateRange 
          $concatDateRange1 
          GROUP BY id "; 
          */
   return $sql;
 }
