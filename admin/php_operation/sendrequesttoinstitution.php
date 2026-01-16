
<?php
//PHP part
require_once("../../db/databaseConnection.php"); 

$response=array();
session_start();
date_default_timezone_set('Asia/Manila');
$date_=date('Y-m-d H:i:s');

$response_stat = 'success';
$response_err = '';
$save_stat= '';


$studlist = $_POST["studlist"];
$studsem = $_POST["studsem"];
$studsy = $_POST["studsy"];
$studscholarids = $_POST["studscholarids"];
$docs = $_POST["docs"];
//$letter = $_FILE["letter"]["name"];
$deadline = $_POST["deadline"];
$message = $_POST["message"];

$absolute_destination = "../../img/institution_submission/_admin/";
  
try{
  
  for ($i = 0; $i < count($studlist); $i++) {

   
    $student_id = $studlist[$i]; 
    $semester = $studsem[$i]; 
    $sy = $studsy[$i]; 
    $scholar_id = $studscholarids[$i]; 
    $institution_id = getInstitutionId($conn, $student_id);
         mysqli_next_result($conn); // to control stored procedure

    $doc_name = setdocnames($docs);
  
      $save_stat='';
      $sql="INSERT INTO tbl_inst_req(applicant_id,scholar_id,sem,sy,docname,deadline,submit_date,comments,message,status,institution_id) 
      VALUES ('$student_id','$scholar_id','$semester','$sy','$doc_name','$deadline','$date_','','$message','pending','$institution_id' )";
      $query=$conn->query($sql); 
     
  } 


  }catch(Exception $e) {
    $error = 'Message: ' .$e->getMessage();
    $save_stat = $error;
  }
  
 

  if($save_stat<>''){
    $response_stat = 'error';
    $response_err.= $save_stat;
  }

  $response[]=array(
    "status"=>($response_stat),
    "error"=>($response_err)
    );
    
echo json_encode($response);

/* ------------------ functions ------------------ */ 

 function getInstitutionId($conn, $student_id){
    $id = '';
     
      $sql=" CALL getinstitutioninfo_student('$student_id') ";
      $query=$conn->query($sql); 
      while($row=$query->fetch_assoc()){
        $id = $row['id'];
         
      }
     return $id;
 } 


function setdocnames($docs){
  $docname = '';

  foreach($docs as $value) //loop over values
    $docname.=$value.',';
  
  return substr($docname, 0, -1); //remove last comma

}
?>