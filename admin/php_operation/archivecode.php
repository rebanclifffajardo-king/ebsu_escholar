<?php

session_start();
require_once("../../db/databaseConnection.php");
require_once('sendsms.php');
require_once('sendemail_notif.php');
include 'image_compressed.php';
 $response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);

  //$display="all";

 if($display=="all") $response = getArchived(); 
 if($display=="specific") $response = getArchivedInfo();
 if($display=="recover") $response = recoverApplicant();

 echo json_encode($response);
//functions -------------------------
function recoverApplicant(){
  global $conn;
  $response=array();  
   
  $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
  
  $status = "success";
  $error = "";

  if(count($arrApp)>0){
    //loop over values of checked
    foreach($arrApp as $applicant_id){
      savetoOrigTbl($applicant_id);
     
      
    }
  }
 

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}
function savetoOrigTbl($applicant_id){
  global $conn; 
	$sql = "CALL prod_recover('$applicant_id') ";
	$query=$conn->query($sql); 
   
}
function getArchivedInfo(){
  global $conn;
  $response=array();
  $id=mysqli_real_escape_string($conn,$_POST['id']);
  //$id="572";

   $sql = "SELECT * FROM applicant_info_archived WHERE id='$id'";

   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

     $id = $row["id"];
     $name = $row["name"];
     $gender = $row["gender"];
     $age = $row["age"];
     $status = $row["status"];
     $address = $row["address"];
     $district = $row["district"]; 
     $barangay = $row["barangay"];
     $dateofbirth = $row["dateofbirth"];
     $placeofbirth = $row["placeofbirth"];
     $religion = $row["religion"];
     $contactnumber = $row["contactnumber"];
     $tel_number = ($row["tel_number"]<>'')?$row["tel_number"]:'N/A';
     $indi_culture = $row["indi_culture"];
     $typeofdisability = $row["typeofdisability"];
     $employed = $row["employed"];
     $employer = $row["employer"];
     $stdnt_annual_income = $row["stdnt_annual_income"];
     $receipant = $row["receipant"];
    // $average = round($row["average"],2);
     $average = ($row["average"]);
     $tribe = ($row["tribe"]=="")?"N/A":($row["tribe"]);
     $date_submit = convertDateFormat($row["date_submit"]);
     $date_submit_time = convertDateTimeFormat($row["date_submit"]);
     $qualification = $row["qualification"];
     $approve = $row["approve"];
     $approval_date = convertDateFormat($row["approval_date"]);
     $qual_type = $row["qual_type"];
     $course = $row["course"];
     $school = $row["school"];
     $scholarship_id = $row["scholarship_id"];
     $scholarship = $row["scholarship"];
     $applicant_photo = $row["applicant_photo"];
     $elem_school = $row["elem_school"];
     $secondary_school = $row["secondary_school"];
     $tertiary_school = $row["tertiary_school"];
     $elem_degree = $row["elem_degree"];
     $secondary_degree = $row["secondary_degree"];
     $tertiary_degree = $row["tertiary_degree"];
     $elem_dateofattendance_from = $row["elem_dateofattendance_from"];
     $secondary_dateofattendance_from = $row["secondary_dateofattendance_from"];
     $tertiary_dateofattendance_from = $row["tertiary_dateofattendance_from"];
     $elem_dateofattendance_to = $row["elem_dateofattendance_to"];
     $secondary_dateofattendance_to = $row["secondary_dateofattendance_to"];
     $tertiary_dateofattendance_to = $row["tertiary_dateofattendance_to"];
     $elem_academhonors = $row["elem_academhonors"];
     $secondary_academhonors = $row["secondary_academhonors"];
     $tertiary_academhonors = $row["tertiary_academhonors"];
     $card_photo = $row["card_photo"];
     $f_status = $row["f_status"];
     $f_name = $row["f_name"];
     $f_address = $row["f_address"];
     $f_occupation = $row["f_occupation"];
     $f_educ_attainment = $row["f_educ_attainment"];
     $f_annual_salary = $row["f_annual_salary"];
     $f_share = $row["f_share"];
     $f_other_debts = $row["f_other_debts"];
     $home = $row["home"];
     $year_purchased = $row["year_purchased"];
     $price = $row["price"];
     $amnt_monthly = $row["amnt_monthly"];
     $m_status = $row["m_status"];
     $m_name = $row["m_name"];
     $m_address = $row["m_address"];
     $m_occupation = $row["m_occupation"];
     $m_educ_attainment = $row["m_educ_attainment"];
     $m_annual_salary = $row["m_annual_salary"];
     $m_share = $row["m_share"];
     $m_other_debts = $row["m_other_debts"];

     
     $response[]=array(
      "id"=>($id),
      "name"=>($name),
      "gender"=>($gender),
      "age"=>($age),
      "status"=>($status),
      "address"=>($address),
      "district"=>($district), 
      "barangay"=>($barangay),
      "dateofbirth"=>($dateofbirth),
      "placeofbirth"=>($placeofbirth),
      "religion"=>($religion),
      "contactnumber"=>($contactnumber),
      "tel_number"=>($tel_number),
      "indi_culture"=>($indi_culture),
      "typeofdisability"=>($typeofdisability),
      "employed"=>($employed),
      "employer"=>($employer),
      "receipant"=>($receipant),
      "stdnt_annual_income"=>($stdnt_annual_income),
      "average"=>($average),
      "tribe"=>($tribe),
      "date_submit"=>($date_submit),
      "date_submit_time"=>($date_submit_time),
      "qualification"=>($qualification),
      "approve"=>($approve),
      "qual_type"=>($qual_type),
      "approval_date"=>($approval_date),
      "course"=>($course),
      "school"=>($school),
      "applicant_photo"=>($applicant_photo),
      "scholarship_id"=>($scholarship_id),
      "scholarship"=>($scholarship),
      "elem_school"=>($elem_school),
      "secondary_school"=>($secondary_school),
      "tertiary_school"=>($tertiary_school),
      "elem_degree"=>($elem_degree),
      "secondary_degree"=>($secondary_degree),
      "tertiary_degree"=>($tertiary_degree),
      "elem_dateofattendance_from"=>($elem_dateofattendance_from),
      "secondary_dateofattendance_from"=>($secondary_dateofattendance_from),
      "tertiary_dateofattendance_from"=>($tertiary_dateofattendance_from),
      "elem_dateofattendance_to"=>($elem_dateofattendance_to),
      "secondary_dateofattendance_to"=>($secondary_dateofattendance_to),
      "tertiary_dateofattendance_to"=>($tertiary_dateofattendance_to),
      "elem_academhonors"=>($elem_academhonors),
      "secondary_academhonors"=>($secondary_academhonors),
      "tertiary_academhonors"=>($tertiary_academhonors),
      "card_photo"=>($card_photo),
      "f_status"=>($f_status),
      "f_name"=>($f_name),
      "f_address"=>($f_address),
      "f_occupation"=>($f_occupation),
      "f_educ_attainment"=>($f_educ_attainment),
      "f_annual_salary"=>($f_annual_salary),
      "f_share"=>($f_share),
      "f_other_debts"=>($f_other_debts),
      "home"=>($home),
      "year_purchased"=>($year_purchased),
      "price"=>($price),
      "amnt_monthly"=>($amnt_monthly),
      "m_status"=>($m_status),
      "m_name"=>($m_name),
      "m_address"=>($m_address),
      "m_occupation"=>($m_occupation),
      "m_educ_attainment"=>($m_educ_attainment),
      "m_annual_salary"=>($m_annual_salary),
      "m_share"=>($m_share),
      "m_other_debts"=>($m_other_debts),
      "childrenData"=>(getChildren($id)),
     );
   }

   return $response;



}
function getChildren($applicant_id){
global $conn;
$response=array();

 $sql = "SELECT * FROM a_parent_statement_children WHERE  applicant_id='$applicant_id' ";

 $query = mysqli_query($conn, $sql);
 while($row = mysqli_fetch_assoc($query)){

   $id = $row["id"];
   $name = $row["name"];
   $age = $row["age"];
   $courseandyear = $row["courseandyear"];
   $occupation = $row["occupation"]; 


 $response[]=array(
          "id"=>($id),
          "name"=>($name),
          "age"=>($age),
          "courseandyear"=>($courseandyear),
          "occupation"=>($occupation)
         );

 }
 return $response;



}
 
 
 function formatQualification($srch_qualification){
    $qual = "all";
      if($srch_qualification=="yes") $qual = "qualified";
      else if($srch_qualification=="no") $qual = "";
      else $qual = "all";
   
      return $qual;

 }
 function checkParamsSql(){
  global $conn;
  $sql = "";
  $srch_scholar=isset($_POST['srch_scholar'])?mysqli_real_escape_string($conn,$_POST['srch_scholar']):'';
  $srch_course=isset($_POST['srch_course'])?mysqli_real_escape_string($conn,$_POST['srch_course']):'';
  $srch_school=isset($_POST['srch_qualification'])?mysqli_real_escape_string($conn,$_POST['srch_school']):'';
  $srch_status=isset($_POST['srch_status'])?mysqli_real_escape_string($conn,$_POST['srch_status']):'';
  
      //$srch_qualification =formatQualification($srch_qualification);
      
      $concatScholar = ($srch_scholar<>"all" && $srch_scholar<>'')?" AND scholarship_id='$srch_scholar' ":'';
      $concatCourse = ($srch_course<>"all" && $srch_course<>'')?" AND course='$srch_course' ":'';
      $concatSchool = ($srch_school<>"all" && $srch_school<>'')?" AND school_enroll='$srch_school' ":'';
      $concatStatus = ($srch_status<>"all" && $srch_status<>'')?" AND qualification='$srch_status' ":'';
    
     // $concatType = "approve IS NULL ";
      $sql = "SELECT * FROM show_applicants_archived WHERE id<>'' 
             $concatScholar  
             $concatCourse 
             $concatSchool 
             $concatStatus "; 
   return $sql;
 }
 

 function getArchived(){
    global $conn;
    $response=array();

   
    // $sql = checkParamsSql() . " LIMIT 5";
     $sql = checkParamsSql();
     
     $query = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($query)){

       $id = $row["id"];
       $name = $row["name"];
       $gender = $row["gender"];
       $barangay = $row["barangay"];
      // $average = round($row["average"],2);
       $average =  ($row["average"]);
       $tribe = ($row["tribe"]=="")?"n/a":($row["tribe"]);
       $date_submit = convertDateFormat($row["date_submit"]);
       $date_submit_time = convertDateTimeFormat($row["date_submit"]);
       $qualification = $row["qualification"];
       $approve = $row["approve"];
       $approval_date = convertDateFormat($row["approval_date"]);
       $qual_type = $row["qual_type"];
       $course = $row["course"];
       $school = $row["school"];
       $scholarship_id = $row["scholarship_id"];
       $scholarship = $row["scholarship"];
 

     $response[]=array(
   				   "id"=>($id),
             "name"=>($name),
             "gender"=>($gender),
             "barangay"=>($barangay),
             "average"=>($average),
             "tribe"=>($tribe),
             "date_submit"=>($date_submit),
             "date_submit_time"=>($date_submit_time),
             "approval_date"=>($approval_date),
             "approve"=>($approve),
             "qual_type"=>($qual_type),
             "qualification"=>($qualification),
             "course"=>($course),
             "school"=>($school),
             "scholarship_id"=>($scholarship_id),
             "scholarship"=>($scholarship)
            
   				  );

     }
     return $response;



 } 
 function convertDateFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y");
 }
 function convertDateTimeFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y h:i a");
 }
?>
