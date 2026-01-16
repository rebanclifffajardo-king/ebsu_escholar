<?php

session_start();
require_once("../../db/databaseConnection.php"); 
require_once('uploadblob.php');
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
 // $display="requirements";

 if($display=="all") $response = setScholarRecord();  
 if($display=="update") $response = updateScholarship();
 if($display=="update_requirements") $response = updateRequirements();
 if($display=="add") $response = addScholarship();  
 if($display=="add_image") $response = uploadImgScholarship();  
 if($display=="requirements") $response = getRequirements();
 if($display=="activate") $response = activateScholarship();  


 echo json_encode($response);
//functions ------------------------- 

function updateRequirements(){
  global $conn;
  $response=array(); 
   

  $scholarship_id=mysqli_real_escape_string($conn,$_POST['scholarship_id']);
  
  $reqlist_checked=(isset($_POST['reqlist_checked']))?$_POST['reqlist_checked']:[];
  $reqlist_unchecked=(isset($_POST['reqlist_unchecked']))?$_POST['reqlist_unchecked']:[];
  
  $status = "success";
  $error = "";

  if(count($reqlist_checked)>0){
    //loop over values of checked
    foreach($reqlist_checked as $id) updateReqSQL($id,$scholarship_id, "yes");
  }
  if(count($reqlist_unchecked)>0){
    //loop over values of unchecked
  foreach($reqlist_unchecked as $id) updateReqSQL($id,$scholarship_id, NULL);
  }
  

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );


return $response;

}
function updateReqSQL($column,$scholarship_id, $status){
  global $conn;
  $sql = "UPDATE tbl_scholarship_requirements SET $column ='$status' WHERE id='$scholarship_id' ";
  $query = mysqli_query($conn,$sql);
  
}
function getRequirements(){
  global $conn;
  $response=array();
  $scholarship_id=mysqli_real_escape_string($conn,$_POST['scholarship_id']); 
 
 // $scholarship_id="1";
 


   $sql = "SELECT * FROM tbl_scholarship_requirements WHERE scholarship_id='$scholarship_id' ";

   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){
    $certofresidency= "* Certificate of Residency";
    $certofindigency= "* Cert. of Indigency or Cert. of Eligibility";
    $certofmoral= "* Cert. Good Moral Character";
    $certoftaxparents= "* ITR or Cert. of Tax Exemption of both parents";
    $certofaccreditation= "* Cert. of Accreditation & Equivalency";
    $salnofparents= "* SALN of the applicant's parent or guardian";
    $familydatasheet= "* Family Data sheet from CSSDO";
    $medcert= "* Medical Certificate issued by a government hospital";
    $certoflawschool= "* Certificate from the medical or law school that the applicant has not availed of any scholarship grant offered by or administered by the school.";
    $swornstatement= "* Sworn statement that the applicant has no parent or sibling who is already a grantee of any scholarship from the City government.";
    $philsatresult= "* NMAT RESULT";
    $birthcert= "* Birth Certificate";
    $certofconfirmation= "* Cert. of Confirmation from the NCIP";
    $recommendation= "* Recommendation from the Principal";
    $proofofenrollment= "* Proof of enrollment";
    $certofadmission= "* Cert. of admission from medical or law school.";
    $certofgwa= "* Cert. of GWA.";

   $response[]=array(
            "certofresidency"=>($certofresidency),
            "certofindigency"=>($certofindigency),
           "certofmoral"=>($certofmoral),
           "certoftaxparents"=>($certoftaxparents),
           "certofaccreditation"=>($certofaccreditation),
           "salnofparents"=>($salnofparents),
           "familydatasheet"=>($familydatasheet),
           "medcert"=>($medcert),
           "certoflawschool"=>($certoflawschool),
           "swornstatement"=>($swornstatement),
           "philsatresult"=>($philsatresult),
           "birthcert"=>($birthcert),
           "certofconfirmation"=>($certofconfirmation),
           "recommendation"=>($recommendation),
           "proofofenrollment"=>($proofofenrollment),
           "certofadmission"=>($certofadmission), 
           "certofgwa"=>($certofgwa),
            "certofresidency_stat"=>(checkReqStat($row['certofresidency'])),
            "certofindigency_stat"=>(checkReqStat($row['certofindigency'])),
           "certofmoral_stat"=>(checkReqStat($row['certofmoral'])),
           "certoftaxparents_stat"=>(checkReqStat($row['certoftaxparents'])),
           "certofaccreditation_stat"=>(checkReqStat($row['certofaccreditation'])),
           "salnofparents_stat"=>(checkReqStat($row['salnofparents'])),
           "familydatasheet_stat"=>(checkReqStat($row['familydatasheet'])),
           "medcert_stat"=>(checkReqStat($row['medcert'])),
           "certoflawschool_stat"=>(checkReqStat($row['certoflawschool'])),
           "swornstatement_stat"=>(checkReqStat($row['swornstatement'])),
           "philsatresult_stat"=>(checkReqStat($row['philsatresult'])),
           "birthcert_stat"=>(checkReqStat($row['birthcert'])),
           "certofconfirmation_stat"=>(checkReqStat($row['certofconfirmation'])),
           "recommendation_stat"=>(checkReqStat($row['recommendation'])),
           "proofofenrollment_stat"=>(checkReqStat($row['proofofenrollment'])),
           "certofadmission_stat"=>(checkReqStat($row['certofadmission'])), 
           "certofgwa_stat"=>(checkReqStat($row['certofgwa'])),

           );

   }
   return $response;

}
function checkReqStat($requirement){
  return ($requirement<>'')?true:false;
 }
 
function addScholarship(){
  global $conn;
  $response=array(); 
  
  $title=mysqli_real_escape_string($conn,$_POST['title']); 
  $min_grade=mysqli_real_escape_string($conn,$_POST['min_grade']); 
  $sel_status=mysqli_real_escape_string($conn,$_POST['sel_status']); 
  $date_until=mysqli_real_escape_string($conn,$_POST['date_until']); 
  $description=mysqli_real_escape_string($conn,$_POST['description']); 
 
 
  $sql = "INSERT INTO tbl_scholarship(title,description,apply_status,min_grade,activate,date_until) 
          VALUES('$title','$description','$sel_status','$min_grade','0','$date_until') ";
  $query = mysqli_query($conn, $sql);
  $id = mysqli_insert_id($conn); 
  addScholarshipReq($id);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error),
  "id"=>($id),
  );

   return $response;
} 
function addScholarshipReq($scholarship_id){
  global $conn; 
 
 
  $sql = "INSERT INTO tbl_scholarship_requirements(scholarship_id) 
          VALUES('$scholarship_id') ";
  $query = mysqli_query($conn, $sql); 

  
} 


function uploadImgScholarship(){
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
$location = "../../img/scholar_bg-image/";

if(!in_array($fileType, $allowed)) {
  $statstatus = "error";
  $error = 'Only jpg, gif, and png files are allowed.';

}
else{
  $rand = substr(str_shuffle("1234567890abcdefghijklmnopqrstuvwxyz"), 0, 5);
   $ext = explode('.', $name);
   $newfilename = 'scholarship-'.$rand.'-'. date("YmdHis"). '.' . $ext[1];
   $finalpath = $location . $newfilename;


    $filepath =$temp_name;
    $storageAccountname = "ebsublob"; 
    $containerName = "ebsu";
    $blobName = "scholar_bg-image/".$newfilename;
    $URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
    $accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
    $uploadFile = uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);

   //if(move_uploaded_file($temp_name,$finalpath)){
   if($uploadFile){
    $statstatus = "success";
    $error = "";
    
   
  $sql = " UPDATE tbl_scholarship SET bg_image='$newfilename' WHERE id='$id' ";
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
function activateScholarship(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $activate=mysqli_real_escape_string($conn,$_POST['activate']);  
  $activate=($activate=='0')?'1':'0';  
 
  $sql = "UPDATE tbl_scholarship 
  SET activate='$activate' WHERE id='$id'
   ";
  $query = mysqli_query($conn, $sql);

  $status = "success";
  $error = "";

$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );

   return $response;
} 
function updateScholarship(){
  global $conn;
  $response=array(); 

  $id=mysqli_real_escape_string($conn,$_POST['id']);
  $title=mysqli_real_escape_string($conn,$_POST['title']); 
  $min_grade=mysqli_real_escape_string($conn,$_POST['min_grade']); 
  $sel_status=mysqli_real_escape_string($conn,$_POST['sel_status']); 
  $date_until=mysqli_real_escape_string($conn,$_POST['date_until']); 
  $description=mysqli_real_escape_string($conn,$_POST['description']); 
 
  $sql = "UPDATE tbl_scholarship 
  SET title='$title', 
  description='$description', 
  apply_status='$sel_status', 
  min_grade='$min_grade',
  date_until='$date_until'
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

function setScholarRecord(){
  global $conn;
  $response=array();

 
   $sql = "SELECT * FROM tbl_scholarship ";
   
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

    $id =  $row["id"];
    $title =  $row["title"]; 
    $description =  $row["description"]; 
    $apply_status =  $row["apply_status"];
    $min_grade =  $row["min_grade"];
    $bg_image =  $row["bg_image"];
    $activate =  $row["activate"];
    $date_until = ($row["date_until"]<>'' || $row["date_until"]<>null)?
    "[ deadline: " .convertDateFormat($row["date_until"]). " ]":''; 
    $date_until_orig = ($row["date_until"]<>'' || $row["date_until"]<>null)?($row["date_until"]):''; 

    $response[]=array(
      "id"=>($id),
      "title"=>($title),  
      "description"=>($description),
      "apply_status"=>($apply_status),
      "min_grade"=>($min_grade),
      "bg_image"=>($bg_image),
      "activate"=>($activate),
      "date_until_orig"=>($date_until_orig),
      "date_until"=>($date_until)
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
 