<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
//$display="all";
 if($display=="all") $response = getStudentRecord(); 
 if($display=="update") $response = updateStudentRecord();
 if($display=="add") $response = addStudentRecord();


 echo json_encode($response);
//functions -------------------------
 

function addStudentRecord(){
  global $conn;
  $response=array(); 
  $status = "success";
  $error = "";
    
  $tuition=mysqli_real_escape_string($conn,$_POST['tuition']);
  $allowance=mysqli_real_escape_string($conn,$_POST['allowance']);
  $entitlement=mysqli_real_escape_string($conn,$_POST['entitlement']);
  $schedule_fee=mysqli_real_escape_string($conn,$_POST['schedule_fee']);
  $submit_grade=mysqli_real_escape_string($conn,$_POST['submit_grade']); 
  $school_year=mysqli_real_escape_string($conn,$_POST['school_year']);
  $semester=mysqli_real_escape_string($conn,$_POST['semester']);
  $standing=mysqli_real_escape_string($conn,$_POST['standing']);
  $school_info_id=mysqli_real_escape_string($conn,$_POST['school_info_id']);
 
  
 

  $total =  $allowance + $tuition;
  if($total<>$entitlement){
    $status = "error";
    $error = "The tuition and allowance must be equal to the entitlement amount.";
    $response[]=array("status"=>($status),"error"=>($error));
      return $response;
  }
  $school_year_id=getSchoolYrID($school_year,$school_info_id);
  $school_year_id= ($school_year_id=="")?setSchoolYrID($standing,$school_year,$entitlement,$school_info_id):$school_year_id;
  
  if($school_year_id<>'' && checkExistSem($school_year_id,$semester)){
    $status = "error";
    $error = "That Semester for the School Year is already exist.";
    $response[]=array("status"=>($status),"error"=>($error));
      return $response;
  }
  

  
    addPaymentEntry($semester,$schedule_fee,$submit_grade,$tuition,$allowance,$school_year_id);

    $status = "success";
    $error = "";
  


  $response[]=array("status"=>($status),"error"=>($error));
  return $response;


} 
function addPaymentEntry($semester,$schedule_fee,$submit_grade,$tuition,$allowance,$school_year_id){
  global $conn;
  $sql = "INSERT INTO tbl_user_school_schedule(sem_status,semester,schedule_fee,submit_grade,tuition,allowance,grade,school_year_id) 
          VALUES('ongoing','$semester','$schedule_fee','$submit_grade','$tuition','$allowance','Passing Grade','$school_year_id')";
  $query = mysqli_query($conn,$sql);

} 
function setSchoolYrID($standing,$school_year,$entitlement,$school_info_id){
  global $conn;
  $sql = "INSERT INTO tbl_user_school_year(standing,school_year,entitlement,school_info_id) 
          VALUES('$standing','$school_year','$entitlement','$school_info_id')";
  $query = mysqli_query($conn,$sql);
  return mysqli_insert_id($conn);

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
function updateStudentRecord(){
  global $conn;
  $response=array(); 
   
  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $tuition=mysqli_real_escape_string($conn,$_POST['tuition']);
  $allowance=mysqli_real_escape_string($conn,$_POST['allowance']);
  $entitlement=mysqli_real_escape_string($conn,$_POST['entitlement']);
  $schedule_fee=mysqli_real_escape_string($conn,$_POST['schedule_fee']);
  $submit_grade=mysqli_real_escape_string($conn,$_POST['submit_grade']);
  $school_info_id=mysqli_real_escape_string($conn,$_POST['school_info_id']);
  $school_year=mysqli_real_escape_string($conn,$_POST['school_year']);
  
  $total =  $allowance + $tuition;
  if($total<>$entitlement){
    $status = "error";
    $error = "The tuition and allowance must be equal to the entitlement amount.";
  }else{

    setPaymentEntry($schedule_fee,$submit_grade,$tuition,$allowance,$id);
    setEntitlement($entitlement,$school_info_id,$school_year);

    $status = "success";
    $error = "";
  }




$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}
function setPaymentEntry($schedule_fee,$submit_grade,$tuition,$allowance,$id){
  global $conn;
  $sql = "UPDATE tbl_user_school_schedule 
          SET  schedule_fee='$schedule_fee',
          submit_grade='$submit_grade',
          tuition='$tuition',
          allowance='$allowance'
          WHERE id='$id' ";
  $query = mysqli_query($conn,$sql);

}
function getGrade($school_year_id,$semester){
  global $conn;
  $grade = '';
  $sql = "SELECT grade FROM tbl_user_school_schedule 
          WHERE 
          school_year_id='$school_year_id' AND 
          semester='$semester' ";

  $query = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_assoc($query)){
    $grade = ($row["grade"]); 
    }

 return  $grade;


}

function getLeaveDate($scholar_id){
  $response=array(); 
  global $conn;
  $sql = "SELECT * FROM tbl_user_leave WHERE scholar_id='$scholar_id'  ";
  $query = mysqli_query($conn,$sql);
  while($row = mysqli_fetch_assoc($query)){
    $response[]=$row;

    $id = ($row["id"]);
    $status = ($row["status"]);
    $date_from =  convertDateFormat($row["date_from"]);
    $date_to =  convertDateFormat($row["date_to"]);

    $response[]=array(
      "id"=>($id),
      "status"=>($status), 
      "date_from"=>($date_from), 
      "date_to"=>($date_to)
     );

    }
 
 
 return $response;


}

function setEntitlement($entitlement,$school_info_id,$school_year){
  global $conn;
  $sql = "UPDATE tbl_user_school_year 
          SET  entitlement='$entitlement'
          WHERE school_info_id='$school_info_id' AND school_year='$school_year' ";
  $query = mysqli_query($conn,$sql);

}
function getStudentRecord(){
  global $conn;
  $response=array();

 
    $sql = checkParamsSql(); 
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id = $row["id"];
    $semester = $row["semester"];
    $entitlement = number_format($row["entitlement"]);
    $entitlement_orig = ($row["entitlement"]);
    $sem_status = $row["sem_status"];
    $school_year = $row["school_year"];
    $schedule_fee =checkNullDate($row["schedule_fee"]);
    $schedule_fee_orig =checkNull($row["schedule_fee"]);
    $submit_grade = checkNullDate($row["submit_grade"]);
    $submit_grade_orig = checkNull($row["submit_grade"]);
    $tuition = number_format($row["tuition"]);
    $tuition_orig = ($row["tuition"]);
    $allowance = number_format($row["allowance"]);
    $allowance_orig = ($row["allowance"]);
    $school_year_id = $row["school_year_id"]; 
    $school_scholar_id = $row["school_scholar_id"]; 
    $grade = getGrade($school_year_id,$semester); 
 
    $response[]=array(
      "id"=>($id),
      "semester"=>($semester),
      "sem_status"=>($sem_status),
      "entitlement"=>($entitlement),
      "entitlement_orig"=>($entitlement_orig),
      "school_year"=>($school_year),
      "schedule_fee"=>($schedule_fee),
      "schedule_fee_orig"=>($schedule_fee_orig),
      "submit_grade"=>($submit_grade),
      "submit_grade_orig"=>($submit_grade_orig),
      "tuition"=>($tuition),
      "tuition_orig"=>($tuition_orig),
      "allowance"=>($allowance),
      "allowance_orig"=>($allowance_orig),
      "school_year_id"=>($school_year_id),
      "grade"=>($grade),
      "leaveDate"=>(getLeaveDate($school_scholar_id))
     );

   }
   return $response;



}
function checkNullDate($value){
  return ($value<>'' || $value<>null)?convertDateFormat($value):'-';
}

function checkNull($value){
  return ($value<>'' || $value<>null)?($value):'';
}
function convertDateFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y");
 }
function checkParamsSql(){
  global $conn;
  $id=mysqli_real_escape_string($conn,$_POST['id']);
  //$id="1";
  $sql = ""; 
  $sql = "SELECT * FROM applicant_payments WHERE school_info_id='$id' ORDER BY school_year DESC, semester DESC "; 
   return $sql;
 }
