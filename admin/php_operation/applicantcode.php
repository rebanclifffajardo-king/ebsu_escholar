<?php
//session_start();
require_once("../../db/databaseConnection.php");
require_once('sendsms.php');
require_once('sendemail_notif.php');
include 'image_compressed.php';
 $response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);

//$display="specific1";

 if($display=="all") $response = getApplicants();
 if($display=="points") $response = getApplicantsPoints();
 if($display=="docs") $response = getAppDocs();
 if($display=="requirements") $response = getRequirements();
 if($display=="update") $response = updateRequirements();
 if($display=="update_points") $response = updatePoints();
 if($display=="qualify") $response = qualifyApplicant();
 if($display=="evaluate") $response = evaluateApplicant();
 if($display=="archive") $response = archiveApplicant();
 if($display=="approve") $response = approveApplicant();
 if($display=="disapprove") $response = disapproveApplicant();
 if($display=="appoint") $response = setAppointmentApplicant();
 if($display=="notify") $response = sendNotifApplicant();
 if($display=="specific") $response = getApplicantInfo();
 if($display=="specific1") $response = getApplicantInfo1();


 echo json_encode($response);
//functions -------------------------

function getAppReqNames($applicant_id){
  global $conn; 
  $allFiles = "";

  $sql = "SELECT * FROM tbl_applicant_file_req WHERE applicant_id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
  $submittedFile= $query->fetch_array();
  for($i=1;$i<22;$i++){ // i=1 start with applicationform,
    if($submittedFile[$i]<>'')  $allFiles.=$submittedFile[$i].'|';
  }
  return $allFiles;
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

 function setAppointmentApplicant(){
    global $conn;
    $response=array(); 
    
    $arrNotif=(isset($_POST['arrNotif']))?$_POST['arrNotif']:[];
    $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
    $description=mysqli_real_escape_string($conn,$_POST['txtDescription']);
    $date=mysqli_real_escape_string($conn,$_POST['txtDate']);
    $time=mysqli_real_escape_string($conn,$_POST['txtTime']);
    
    $datetime = $date." ".$time;
    
    $status = "success";
    $error = "";
 
    if(count($arrApp)>0){
      //loop over values of checked
      foreach($arrApp as $applicant_id){
        updateApplicantAppointment($applicant_id,'qualified','For Interview',$arrNotif);
        saveAppointment($description,$datetime,'scheduled',$applicant_id);

      } 
    }
   

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }

 function disapproveApplicant(){
    global $conn;
    $response=array(); 
    
    $arrNotif=(isset($_POST['arrNotif']))?$_POST['arrNotif']:[];
    $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
    
    $reason=mysqli_real_escape_string($conn,$_POST['reason']);
    $status = "success";
    $error = "";
 
     
    if(count($arrApp)>0){
      //loop over values of checked
      foreach($arrApp as $applicant_id){
        updateRequirementStatus($applicant_id,'no');
        updateApplicantStatus($applicant_id,'disqualified',$reason,$arrNotif);
        
      }
    }
    
   

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }
 function approveApplicant(){
    global $conn;
    $response=array(); 
    
    $arrNotif=(isset($_POST['arrNotif']))?$_POST['arrNotif']:[];
    $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
    
    $status = "success";
    $error = "";
 
    if(count($arrApp)>0){
      //loop over values of checked
      foreach($arrApp as $applicant_id){
        updateRequirementStatus($applicant_id,'yes');
        updateApplicantStatus($applicant_id,'approved','',$arrNotif);
        setScholarData($applicant_id);
      }
    }
   

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }
 function setScholarData($applicant_id){
  global $conn; 
  $sql = "INSERT INTO tbl_user_scholar_id(status,applicant_id)
          VALUES('ongoing','$applicant_id')";
  $query = mysqli_query($conn, $sql);
  $scholar_id=mysqli_insert_id($conn);


  setSchoolData($applicant_id,$scholar_id);

 }
 function setSchoolData($applicant_id,$scholar_id){
  global $conn; 
  $school_id = getSchool($applicant_id);
  $course_id = getCourse($applicant_id);

  $sql = "INSERT INTO tbl_user_school_info(school_id,course_id,school_scholar_id)
          VALUES('$school_id','$course_id','$scholar_id')";
  $query = mysqli_query($conn, $sql);

 }


 function archiveApplicant(){
    global $conn;
    $response=array();  
     
    $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
    $reason=mysqli_real_escape_string($conn,$_POST['reason']);

    $status = "success";
    $error = "";
 
    if(count($arrApp)>0){
      //loop over values of checked
      foreach($arrApp as $applicant_id){
        savetoArchiveTbl($applicant_id,$reason);
      //  deleteToTbl($applicant_id);
        
      }
    }
   

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }

 function evaluateApplicant(){
    global $conn;
    $response=array();  
    
    $arrNotif=(isset($_POST['arrNotif']))?$_POST['arrNotif']:[];
    $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
    
    $status = "success";
    $error = "";
 
    if(count($arrApp)>0){
      //loop over values of checked
      foreach($arrApp as $applicant_id){
        updateRequirementStatus($applicant_id,NULL);
        updateApplicantStatus($applicant_id,'qualified','for re-evaluation',$arrNotif);
        
      }
    }
   

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }

 function qualifyApplicant(){
    global $conn;
    $response=array(); 
    
    $arrNotif=(isset($_POST['arrNotif']))?$_POST['arrNotif']:[];
    $arrApp=(isset($_POST['arrApp']))?$_POST['arrApp']:[];
    
    $status = "success";
    $error = "";
 
    if(count($arrApp)>0){
      //loop over values of checked
      foreach($arrApp as $applicant_id) updateApplicantStatus($applicant_id,'qualified','For Requirements Submission',$arrNotif);
    }
   

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }

 function updatePoints(){
    global $conn;
    $response=array(); 
    
    $applicant_id=mysqli_real_escape_string($conn,$_POST['applicant_id']);
    $point_grade=mysqli_real_escape_string($conn,$_POST['point_grade']);
    $point_eco_stat=mysqli_real_escape_string($conn,$_POST['point_eco_stat']);
    $points_emp_stat=mysqli_real_escape_string($conn,$_POST['points_emp_stat']);
    $points_siblings=mysqli_real_escape_string($conn,$_POST['points_siblings']);
    $points_scholar=mysqli_real_escape_string($conn,$_POST['points_scholar']);
    
    
    $sql = "CALL prod_save_points(
          '$point_grade',
          '$point_eco_stat',
          '$points_emp_stat',
          '$points_siblings',
          '$points_scholar',
          '$applicant_id') ";
    $query=$conn->query($sql); 

    $status = "success";
    $error = "";


  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }
 
 function updateRequirements(){
    global $conn;
    $response=array(); 
     

    $applicant_id=mysqli_real_escape_string($conn,$_POST['applicant_id']);
    
    $reqlist_checked=(isset($_POST['reqlist_checked']))?$_POST['reqlist_checked']:[];
    $reqlist_unchecked=(isset($_POST['reqlist_unchecked']))?$_POST['reqlist_unchecked']:[];
    
    $status = "success";
    $error = "";
 
    if(count($reqlist_checked)>0){
      //loop over values of checked
      foreach($reqlist_checked as $id) updateReqSQL($id,$applicant_id, "yes");
    }
    if(count($reqlist_unchecked)>0){
      //loop over values of unchecked
    foreach($reqlist_unchecked as $id) updateReqSQL($id,$applicant_id, NULL);
    }
    

  $response[]=array(
    "status"=>($status),
    "error"=>($error)
    );


return $response;

 }

function  updateApplicantAppointment($applicant_id,$status,$qualtype,$arrNotif){
   
  global $conn;
  $sql = "UPDATE tbl_applicant_personal_info SET qualification ='$status', qual_type='$qualtype' WHERE id='$applicant_id' ";
  $query = mysqli_query($conn,$sql);
  
  if($query){
   
    foreach($arrNotif as $notiftype) {

      //set message notif
      $msg = setMessageAppoint();
      //send notification per applicant
       $subject = setNotifSub($status);
      notifyUser($applicant_id,$notiftype,$msg,$subject);


    }
   

    
  }
  

}
 
function  updateRequirementStatus($applicant_id,$status){

  date_default_timezone_set('Asia/Manila');
  $date=($status=='' || $status==NULL)?'':date('Y-m-d');

  global $conn;
  $sql = "UPDATE tbl_applicant_requirements SET approve ='$status', approval_date	='$date' WHERE applicant_id='$applicant_id' ";
  $query = mysqli_query($conn,$sql);

}
function  updateApplicantStatus($applicant_id,$status,$qualtype,$arrNotif){
  global $conn;
  $sql = "UPDATE tbl_applicant_personal_info SET qualification ='$status', qual_type='$qualtype' WHERE id='$applicant_id' ";
  $query = mysqli_query($conn,$sql);
  
  if($query){
    
    foreach($arrNotif as $notiftype) {
      //rephrase the status based in table notif
      $stat = setStatNotif($status);
      //set message notif
      $msg = setMessage($stat,$notiftype);
      //send notification per applicant
      $subject = setNotifSub($status);
      notifyUser($applicant_id,$notiftype,$msg,$subject);

    }

    
  }
  

}
 
function setMessageAppoint(){
  global $conn;
  $message= "";
  $description=mysqli_real_escape_string($conn,$_POST['txtDescription']);
  $date=mysqli_real_escape_string($conn,$_POST['txtDate']);
  $time=mysqli_real_escape_string($conn,$_POST['txtTime']);
  $notificationContent=mysqli_real_escape_string($conn,$_POST['txtNotificationAppoint']);

  $message= "[ Event: ".$description.", Date: ".$date." Time: ".$time." ]".$notificationContent ;
  return $message;
}
function setMessage($status,$notiftype){
  global $conn;
  $message = "";
  $sql = "SELECT * FROM tbl_auto_notification WHERE type='$notiftype' and status='$status' ";
  $query = mysqli_query($conn, $sql);
  while($row = mysqli_fetch_assoc($query)){
   $message= $row['message'];
  }
  return $message;
}
function savetoArchiveTbl($applicant_id,$reason){
  global $conn; 
	$sql = "CALL prod_archive('$applicant_id','$reason') ";
	$query=$conn->query($sql); 
   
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

function saveAppointment($event,$datesched,$status,$applicant_id){
  global $conn;

  date_default_timezone_set('Asia/Manila');
  $datetime=date('Y-m-d H:i:s');

  $sql = "INSERT INTO tbl_appointment(event,date_time,status,date_created,applicant_id) 
  VALUES('$event','$datesched','$status','$datetime','$applicant_id')";
  $query = mysqli_query($conn, $sql);


}


function setStatNotif($status){
  $notifStat = "";
  if($status=='qualified') $notifStat = "qualify"; 
  else if($status=='approved') $notifStat = "approve"; 
  else if($status=='disqualified') $notifStat = "disapprove"; 
  else  $notifStat = ""; 

  return $notifStat;
}
function setNotifSub($status){
  $subject = "";
  if($status=='qualified') $subject = "Qualified"; 
  else if($status=='approved') $subject = "Approved"; 
  else if($status=='disqualified') $subject = "Disqualified"; 
  else  $subject = "none"; 

  return $subject;
}

 
function getCourse($applicant_id){
  global $conn;
  $course = "";
  $sql = "SELECT course_enroll FROM tbl_applicant_personal_info WHERE id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
  while($row = mysqli_fetch_assoc($query)){
    $course= $row['course_enroll'];
  }
  return $course;
}
 
function getSchool($applicant_id){
  global $conn;
  $school = "";
  $sql = "SELECT school_enroll FROM tbl_applicant_personal_info WHERE id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
  while($row = mysqli_fetch_assoc($query)){
    $school= $row['school_enroll'];
  }
  return $school;
}
function getEmail($user_id){
  global $conn;
  $email = "";
  $sql = "SELECT email FROM tbl_user_account WHERE id='$user_id' ";
  $query = mysqli_query($conn, $sql);
  while($row = mysqli_fetch_assoc($query)){
   $email= $row['email'];
  }
  return $email;
}
 
function getPhone($user_id){
  global $conn;
  $cp = "";
  $phone = "";
  $sql = "SELECT mobile_number FROM tbl_user_account WHERE id='$user_id' ";
  $query = mysqli_query($conn, $sql);
  while($row = mysqli_fetch_assoc($query)){
   $cp= $row['mobile_number'];
  }
  $cp = substr($cp,2);
  $phone = '0'.$cp;
  return $phone;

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
 
function updateReqSQL($column,$applicant_id, $status){
  global $conn;
  $sql = "UPDATE tbl_applicant_requirements SET $column ='$status' WHERE applicant_id='$applicant_id' ";
  $query = mysqli_query($conn,$sql);
  
}
 function getRequirements(){
    global $conn;
    $response=array();
    $scholarship_id=mysqli_real_escape_string($conn,$_POST['scholarship_id']);
    $applicant_id=mysqli_real_escape_string($conn,$_POST['applicant_id']);
   /*
    $scholarship_id="1";
    $applicant_id="562";
    */
 

     $sql = "SELECT * FROM tbl_scholarship_requirements WHERE scholarship_id='$scholarship_id' ";

     $query = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($query)){
      $certofresidency= $row['certofresidency']=="yes"?"* Certificate of Residency":"";
      $certofindigency= $row['certofindigency']=="yes"?"* Cert. of Indigency or Cert. of Eligibility":"";
      $certofmoral= $row['certofmoral']=="yes"?"* Cert. Good Moral Character":"";
      $certoftaxparents= $row['certoftaxparents']=="yes"?"* ITR or Cert. of Tax Exemption of both parents":"";
      $certofaccreditation= $row['certofaccreditation']=="yes"?"* Cert. of Accreditation & Equivalency":"";
      $salnofparents= $row['salnofparents']=="yes"?"* SALN of the applicant's parent or guardian":"";
      $familydatasheet= $row['familydatasheet']=="yes"?"* Family Data sheet from CSSDO":"";
      $medcert= $row['medcert']=="yes"?"* Medical Certificate issued by a government hospital":"";
      $certoflawschool= $row['certoflawschool']=="yes"?"* Certificate from the medical or law school that the applicant has not availed of any scholarship grant offered by or administered by the school.":"";
      $swornstatement= $row['swornstatement']=="yes"?"* Sworn statement that the applicant has no parent or sibling who is already a grantee of any scholarship from the City government.":"";
      $philsatresult= $row['philsatresult']=="yes"?"* NMAT RESULT":"";
      $birthcert= $row['birthcert']=="yes"?"* Birth Certificate":"";
      $certofconfirmation= $row['certofconfirmation']=="yes"?"* Cert. of Confirmation from the NCIP":"";
      $recommendation= $row['recommendation']=="yes"?"* Recommendation from the Principal":"";
      $proofofenrollment= $row['proofofenrollment']=="yes"?"* Proof of enrollment":"";
      $certofadmission= $row['certofadmission']=="yes"?"* Cert. of admission from medical or law school.":"";
      $certofgwa= $row['certofgwa']=="yes"?"* Cert. of GWA.":"";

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
   				   "certofresidency_stat"=>(checkReqStat($applicant_id,'certofresidency')),
   				   "certofindigency_stat"=>(checkReqStat($applicant_id,'certofindigency')),
             "certofmoral_stat"=>(checkReqStat($applicant_id,'certofmoral')),
             "certoftaxparents_stat"=>(checkReqStat($applicant_id,'certoftaxparents')),
             "certofaccreditation_stat"=>(checkReqStat($applicant_id,'certofaccreditation')),
             "salnofparents_stat"=>(checkReqStat($applicant_id,'salnofparents')),
             "familydatasheet_stat"=>(checkReqStat($applicant_id,'familydatasheet')),
             "medcert_stat"=>(checkReqStat($applicant_id,'medcert')),
             "certoflawschool_stat"=>(checkReqStat($applicant_id,'certoflawschool')),
             "swornstatement_stat"=>(checkReqStat($applicant_id,'swornstatement')),
             "philsatresult_stat"=>(checkReqStat($applicant_id,'philsatresult')),
             "birthcert_stat"=>(checkReqStat($applicant_id,'birthcert')),
             "certofconfirmation_stat"=>(checkReqStat($applicant_id,'certofconfirmation')),
             "recommendation_stat"=>(checkReqStat($applicant_id,'recommendation')),
             "proofofenrollment_stat"=>(checkReqStat($applicant_id,'proofofenrollment')),
             "certofadmission_stat"=>(checkReqStat($applicant_id,'certofadmission')), 
             "certofgwa_stat"=>(checkReqStat($applicant_id,'certofgwa')),

   				  );

     }
     return $response;

 }

 function checkReqStat($applicant_id,$requirement){
  global $conn;
  $sql = "SELECT * FROM tbl_applicant_requirements WHERE $requirement='yes' AND applicant_id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
  $exist= mysqli_num_rows($query);
  if($exist>0)return true;
  else return false;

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
  $srch_qualification=isset($_POST['srch_qualification'])?mysqli_real_escape_string($conn,$_POST['srch_qualification']):'';
  $srch_gender=isset($_POST['srch_gender'])?mysqli_real_escape_string($conn,$_POST['srch_gender']):'';
  $srch_tribe=isset($_POST['srch_tribe'])?mysqli_real_escape_string($conn,$_POST['srch_tribe']):'';
  $srch_barangay=isset($_POST['srch_barangay'])?mysqli_real_escape_string($conn,$_POST['srch_barangay']):'';
  $srch_district=isset($_POST['srch_district'])?mysqli_real_escape_string($conn,$_POST['srch_district']):'';
  $srch_startDate=isset($_POST['srch_startDate'])?mysqli_real_escape_string($conn,$_POST['srch_startDate']):'';
  $srch_endDate=isset($_POST['srch_endDate'])?mysqli_real_escape_string($conn,$_POST['srch_endDate']):'';
  $srch_min=isset($_POST['srch_min'])?mysqli_real_escape_string($conn,$_POST['srch_min']):'';
  $srch_max=isset($_POST['srch_max'])?mysqli_real_escape_string($conn,$_POST['srch_max']):'';
  $srch_numApp=isset($_POST['srch_numApp'])?mysqli_real_escape_string($conn,$_POST['srch_numApp']):'';
  
  $srch_approve=isset($_POST['approve'])?mysqli_real_escape_string($conn,$_POST['approve']):'';
 
  $srch_qualification =formatQualification($srch_qualification);
      
      $concatScholar = ($srch_scholar<>"all" && $srch_scholar<>'')?" AND scholarship_id='$srch_scholar' ":'';
      $concatCourse = ($srch_course<>"all" && $srch_course<>'')?" AND course='$srch_course' ":'';
      $concatQualification = ($srch_qualification<>"all" && $srch_qualification<>'')?" AND qualification='$srch_qualification' ":'';
      $concatGender = ($srch_gender<>"all" && $srch_gender<>'')?" AND gender='$srch_gender' ":'';
      $concatTribe = ($srch_tribe<>"all" && $srch_tribe<>'')?" AND tribe='$srch_tribe' ":'';
      $concatBarangay = ($srch_barangay<>"all" && $srch_barangay<>'')?" AND brgy_id='$srch_barangay' ":'';
      $concatDistrict = ($srch_district<>"all" && $srch_district<>'')?" AND district='$srch_district' ":'';
      $concatDateRange = ($srch_endDate<>'' && $srch_startDate<>'')?" AND date_submit BETWEEN '$srch_startDate' AND '$srch_endDate' ":'';
      $concatGrade = ($srch_min<>'' && $srch_max<>''  && $srch_numApp<>'')?" AND average BETWEEN '$srch_min' AND '$srch_max' LIMIT $srch_numApp ":'';

      
      $concatType = ($srch_approve<>'')?" approve='$srch_approve' ":" (qualification NOT IN ('approved','disqualified') AND (approve IS NULL OR approve IN ('') ) ) ";
     
     // $concatType = "approve IS NULL ";
      $sql = "SELECT * FROM show_applicants WHERE $concatType  
              $concatScholar  
              $concatCourse  
              $concatQualification 
              $concatGender 
              $concatTribe 
              $concatBarangay 
              $concatDistrict 
              $concatDateRange 
              $concatGrade "; 
   return $sql;
 }

 function fetchImgBlog($name,$id){
  global $conn;
  $response=array();
  $sql = "SELECT * FROM tbl_applicant_file_req WHERE applicant_id='$id' ";
  $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){
    
    $response[]=array(
      "name"=>($name),
      "certofresidency"=>($row['certofresidency']),
      "certofindigency"=>($row['certofindigency']),
      "certofmoral"=>($row['certofmoral']),
      "certoftaxparents"=>($row['certoftaxparents']),
      "certofaccreditation"=>($row['certofaccreditation']),
      "salnofparents"=>($row['salnofparents']),
      "familydatasheet"=>($row['familydatasheet']),
      "medcert"=>($row['medcert']),
      "certoflawschool"=>($row['certoflawschool']),
      "swornstatement"=>($row['swornstatement']),
      "birthcert"=>($row['birthcert']),
      "philsatresult"=>($row['philsatresult']), 
      "certofconfirmation"=>($row['certofconfirmation']),
      "certofadmission"=>($row['certofadmission']),
      "recommendation"=>($row['recommendation']),
      "proofofenrollment"=>($row['proofofenrollment']),
      "certofgwa"=>($row['certofgwa'])
     );
  }
  return $response;
  
 }
 function fetchImg($loc,$file,$nameFiles,$name){
  $response=array();
  uncompressed($loc,$file,$nameFiles);
  for($i=0;$i<count($nameFiles)-1;$i++){
    $response[]=array(
      "img"=>($loc.$nameFiles[$i]),
      "name"=>($nameFiles[$i])
     );
  }
  return $response;
  
 }
 function getAppDocs(){
  global $conn;
  $response=array();

  $id=mysqli_real_escape_string($conn,$_POST['id']);
   //$id="3585";
 
   $sql = "SELECT * FROM show_applicants WHERE id='$id' ";
   $query = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($query)){

    $names = getAppReqNames($id);

    $nameFiles=explode('|', $names);
 
    $lastname = $row["lastname"];
    $middlename = $row["middlename"];
    $firstname = $row["firstname"];
  
    $name='dbNo.'.$id.'.'.$firstname.'_'.$middlename.'_'.$lastname;
    $file = $name.".zip";
    $loc = "../../img/requirements/".$name."/";
    

    /* FOR TEST
    $file = "dbNo.80.Corny_San_Toe.zip";
    $name = "dbNo.80.Corny_San_Toe";
    $loc = "../../img/requirements/dbNo.80.Corny_San_Toe/";


    echo $file." <br/>";
    echo $name." <br/>";
    echo $loc." <br/>";
       */
   // $imagesArr = fetchImg($loc,$file,$nameFiles,$name);
    $imagesArr = fetchImgBlog($name,$id);
  
     
   $response=$imagesArr;
  
    }
     

   
    return $response;
 }

 function getApplicants(){
    global $conn;
    $response=array();

   
   //  $sql = checkParamsSql() . " LIMIT 5";
    // $sql = checkParamsSql(); 
    $sql = checkParamsSql() . " ORDER BY id DESC  "; 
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

       
       $lastname = $row["lastname"];
       $middlename = $row["middlename"];
       $firstname = $row["firstname"];

    
       $filename='dbNo.'.$id.'.'.$firstname.'_'.$middlename.'_'.$lastname;
       $files = "../img/requirements/".$filename."/".$filename.".zip";
      
       // $file = $filename.".zip";
        /*
       $file = "dbNo.80.Corny_San_Toe.zip";
       $files = "img/requirements/dbNo.80.Corny_San_Toe/dbNo.80.Corny_San_Toe.zip";
      // $loc = "../../img/requirements/".$filename."/";
       $loc = "../../img/requirements/dbNo.80.Corny_San_Toe/";
        $names = getAppReqNames($id);
        $nameFiles=explode('|', $names);
    
        /*
       
    //  $imagesArr = fetchImg($loc,$file,$nameFiles);
    //  $imagesArr = $names;
      // $imagesArr = "";
    */
       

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
             "scholarship"=>($scholarship),
             "files"=>($files)
             /*
             "file"=>($file),
             "files"=>($files),
             "docFiles"=>($imagesArr)
             */
   				  );

     }
     return $response;



 }
 
 function getApplicantsPoints(){
    global $conn;
    $response=array();

   
    //$sql = checkParamsSql(). " LIMIT 5";
     $sql = checkParamsSql();
     
     $query = mysqli_query($conn, $sql);
     while($row = mysqli_fetch_assoc($query)){

       $id = $row["id"];
       $name = $row["name"];
       $gender = $row["gender"];
       $barangay = $row["barangay"];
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
     
       $lastname = $row["lastname"];
       $middlename = $row["middlename"];
       $firstname = $row["firstname"];

       $filename='dbNo.'.$id.'.'.$firstname.'_'.$middlename.'_'.$lastname;
       $files = "img/requirements/".$filename."/".$filename.".zip";
     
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
             "scholarship"=>($scholarship),
             "files"=>($files),
             "points"=>(checkExistPoints($id))?checkPoints($id):getPoints($id),
   				  );

     }
     return $response;



 }
 function checkPoints($applicant_id){
  global $conn;
  $response=array();
  $sql = "SELECT * FROM tbl_points WHERE applicant_id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
 
    while($row = mysqli_fetch_assoc($query)){
      $point_grade = $row["point_grade"]; 
      $point_eco_stat = $row["point_eco_stat"]; 
      $points_emp_stat = $row["points_emp_stat"]; 
      $points_siblings = $row["points_siblings"]; 
      $points_scholar = $row["points_scholar"]; 
      $points_total = $point_grade+$point_eco_stat+$points_emp_stat+$points_siblings+$points_scholar;
      $response[]=array(
        "point_grade"=>($point_grade),
        "point_eco_stat"=>($point_eco_stat),
        "points_emp_stat"=>($points_emp_stat),
        "points_siblings"=>($points_siblings),
        "points_scholar"=>($points_scholar),
        "points_total"=>($points_total)
       );

    }
    return $response;

 }
 function checkExistPoints($applicant_id){
  global $conn;
  
  $sql = "SELECT * FROM tbl_points WHERE applicant_id='$applicant_id' ";
  $query = mysqli_query($conn, $sql);
  $exist= mysqli_num_rows($query);
  if($exist>0)return true;
  else return false;

 }
 
 function getPoints($applicant_id){
  global $conn;
  $response=array();
 
   $sql = "SELECT * FROM applicant_points_info WHERE applicant_id='$applicant_id' ";

   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){

     $applicant_id = $row["applicant_id"];
     $tribe = $row["tribe"];
     $indigent = $row["indigent"];
     $eligible = $row["eligible"];
     $num_siblings = $row["num_siblings"]; 
     $grade = $row["grade"]; 
     $father_status = $row["father_status"]; 
     $father_occupation = $row["father_occupation"]; 
     $mother_status = $row["mother_status"]; 
     $mother_occupation = $row["mother_occupation"]; 
    
     $point_grade = checkGradePoints($grade);
    // $point_grade = 20;
     $point_eco_stat = checkEcoStat($indigent,$eligible,$tribe);
     $points_emp_stat = checkES($father_status,$father_occupation,$mother_status,$mother_occupation);
     $points_siblings = checkSib($num_siblings);
     $points_scholar = 20;
     $points_total = $point_grade+$point_eco_stat+$points_emp_stat+$points_siblings+$points_scholar;

   $response[]=array(
            "point_grade"=>($point_grade),
            "point_eco_stat"=>($point_eco_stat),
            "points_emp_stat"=>($points_emp_stat),
            "points_siblings"=>($points_siblings),
            "points_scholar"=>($points_scholar),
            "points_total"=>($points_total)
           );

   }
   return $response;



}
function checkES($father_status,$father_occupation,$mother_status,$mother_occupation){
  $points = 0;
  $father_occupation = strtolower($father_occupation);
  $mother_occupation = strtolower($mother_occupation);
  if($father_status=='Deceased' && $mother_status=='Deceased') $points = 20;
  elseif($father_status=='Living' && $father_occupation<>'N/A' && $mother_occupation=="N/A") $points = 16;
  elseif($mother_status=='Living' && $mother_occupation<>'N/A' && $father_occupation=="N/A") $points = 16;
  elseif(str_contains($father_occupation, 'retired') || str_contains($mother_occupation, 'retired')) $points = 15;
  elseif($father_status=='Living' && $father_occupation<>'N/A' && $mother_status=='Living' && $mother_occupation<>"N/A") $points = 11;
  elseif(str_contains($father_occupation, 'business') || str_contains($mother_occupation, 'business')) $points = 5;
  else $points = 0;
  return $points;
}
function checkSib($num_siblings){
  $points = 0;
  if($num_siblings>=5) $points = 20;
  elseif($num_siblings==4) $points = 17;
  elseif($num_siblings==3) $points = 13;
  elseif($num_siblings==2) $points = 9;
  elseif($num_siblings==1) $points = 5;
  else $points = 0;
  return $points;
}
function checkEcoStat($indigent,$eligible,$tribe){
  $points = 0;
  if($indigent<>'' && $tribe=='Yes') $points = 20;
  elseif($eligible<>'' && $tribe=='No') $points = 10;
  else $points = 0;
  return $points;
}
function checkGradePoints($grade){
  $points = 0;
  if($grade>=96 && $grade<=100) $points = 20;
  elseif($grade>=91 && $grade<=95) $points = 14;
  elseif($grade>=85 && $grade<=90) $points = 7;
  else $points = 0;
  return $points;
}

  
 function getApplicantId($userid){
  global $conn;
  $id = "";
   $sql = "SELECT * FROM tbl_applicant_personal_info WHERE  user_id='$userid' ";
   $query = mysqli_query($conn, $sql);
   while($row = mysqli_fetch_assoc($query)){
     $id = $row["id"];
   }
   return $id;
}

 function getApplicantInfo1(){
    global $conn;
    $response=array();
   $userid=mysqli_real_escape_string($conn,$_POST['userid']);
   //$userid="29";
    $id=getApplicantId($userid);

     $sql = "SELECT * FROM applicant_info WHERE id='$id'";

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

 function getApplicantInfo(){
    global $conn;
    $response=array();
    $id=mysqli_real_escape_string($conn,$_POST['id']);
    //$id="572";

     $sql = "SELECT * FROM applicant_info WHERE id='$id'";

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
 
   $sql = "SELECT * FROM tbl_parent_statement_children WHERE  applicant_id='$applicant_id' ";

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

 function convertDateFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y");
 }
 function convertDateTimeFormat($date_){
  $date=date_create($date_);
    return   date_format($date,"M j, Y h:i a");
 }
?>
