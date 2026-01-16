
<?php
//PHP part
require_once("../../db/databaseConnection.php"); 
include 'image_compressed.php';

$response=array();
session_start();
 

  $type = $_POST["type"]; 
  //$type ="documents"; 

  if($type=="grades") $response = saveGrades();
  if($type=="personinfo") $response = savePersonInfo();
  if($type=="educbg") $response = saveEducInfo();
  if($type=="parentinfo") $response = saveParentInfo();
  if($type=="children") $response = saveChildrenInfo();
  if($type=="documents") $response = saveDocInfo();
 
 echo json_encode($response);

// functions //----------------------------------------
function saveDocInfo(){
 
$form_id = $_POST["form_id"]; 
$user_id =$_SESSION['id'];
global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';


  $docname = $_POST["name"]; 
  $form_id = $_POST["form_id"]; 
  $user_id =$_SESSION['id']; 
    
   $userdetails=($conn->query("SELECT id, CONCAT('dbNo.',id,'.',firstname,'_',middlename,'_',lastname) AS 'name' FROM tbl_applicant_personal_info WHERE id=(SELECT MAX(id) FROM tbl_applicant_personal_info WHERE user_id=$user_id)"))->fetch_array();
   $id=$userdetails[0];
   $name=$userdetails[1];
   
   
  
    if(!file_exists('../../img/requirements/'.$name)){ mkdir('../../img/requirements/'.$name,0777,true); }
  $location = '../../img/requirements/'.$name.'/';
   
  
   //columns and values to add in requirements table
  $certofresidency_name="";
  $certofindigency_name="";
  $certofmoral_name="";
  $certoftaxparents_name="";
  $certofaccreditation_name="";
  $salnofparents_name="";
  
  
  $familydatasheet_name ="";
  $medcert_name ="";
  $certoflawschool_name = "";
  $swornstatement_name = "";
  $philsatresult_name = "";
  $birthcert_name ="";
  $certofconfirmation_name = "";
  $recommendation_name ="";
  $proofofenrollment_name ="";
  $certofadmission_name = "";
  $certofgwa_name = "";
   
   
  //get needed scholarship requirements
  $sql  = "SELECT * FROM tbl_scholarship_requirements WHERE scholarship_id='$form_id' ";
  $query = $conn->query($sql);
  while($row = $query->fetch_assoc()){
  
    $certofresidency=$row['certofresidency'];
    $certofindigency=$row['certofindigency'];
    $certofmoral=$row['certofmoral'];
    $certoftaxparents=$row['certoftaxparents'];
    $certofaccreditation=$row['certofaccreditation'];
    $salnofparents=$row['salnofparents'];
  
    $familydatasheet =$row['familydatasheet'];
    $medcert =$row['medcert'];
    $certoflawschool = $row['certoflawschool'];
    $swornstatement = $row['swornstatement'];
    $philsatresult = $row['philsatresult'];
    $birthcert =$row['birthcert'];
    $certofconfirmation = $row['certofconfirmation'];
    $recommendation =$row['recommendation'];
    $proofofenrollment =$row['proofofenrollment'];
    $certofadmission = $row['certofadmission'];
    $certofgwa = $row['certofgwa'];
  
    if($certofresidency=="yes"){
      if($_FILES['certofresidency']['name']){
      $filename=$_FILES['certofresidency']['name'];
      $filetemp  = $_FILES['certofresidency']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofresidency',$name);
      
       $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
       
       $certofresidency_name="certofresidency.".$ext;
        }
    }
   
    if($certofindigency=="yes"){
      if($_FILES['certofindigency']['name']){
      $filename=$_FILES['certofindigency']['name'];
      $filetemp  = $_FILES['certofindigency']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofindigency',$name);
  
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
      
      $certofindigency_name="certofindigency.".$ext;
      }
    }
    if($certofmoral=="yes"){
        if($_FILES['certofmoral']['name']){
      $filename=$_FILES['certofmoral']['name'];
      $filetemp  = $_FILES['certofmoral']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofmoral',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
  
      $certofmoral_name="certofmoral.".$ext;
        }
    }
    if($certoftaxparents=="yes"){
      if($_FILES['certoftaxparents']['name']){
      $filename=$_FILES['certoftaxparents']['name'];
      $filetemp  = $_FILES['certoftaxparents']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certoftaxparents',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
      
      $certoftaxparents_name="certoftaxparents.".$ext;
  
      }
    }
    if($certofaccreditation=="yes"){
        if($_FILES['certofaccreditation']['name']){
      $filename=$_FILES['certofaccreditation']['name'];
      $filetemp  = $_FILES['certofaccreditation']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofaccreditation',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
      
      $certofaccreditation_name="certofaccreditation.".$ext;
        }
    }
    if($salnofparents=="yes"){
        if($_FILES['salnofparents']['name']){
      $filename=$_FILES['salnofparents']['name'];
      $filetemp  = $_FILES['salnofparents']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'salnofparents',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $salnofparents_name="salnofparents.".$ext;
        }
    }
  
    if($familydatasheet=="yes"){
        if($_FILES['familydatasheet']['name']){
      $filename=$_FILES['familydatasheet']['name'];
      $filetemp  = $_FILES['familydatasheet']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'familydatasheet',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $familydatasheet_name="familydatasheet.".$ext;
        }
    }
   
    if($medcert=="yes"){
        if($_FILES['medcert']['name']){
      $filename=$_FILES['medcert']['name'];
      $filetemp  = $_FILES['medcert']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'medcert',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $medcert_name="medcert.".$ext;
        }
    }
   
    if($certoflawschool=="yes"){
        if($_FILES['certoflawschool']['name']){
      $filename=$_FILES['certoflawschool']['name'];
      $filetemp  = $_FILES['certoflawschool']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certoflawschool',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $certoflawschool_name="certoflawschool.".$ext;
        }
    }
   
    if($swornstatement=="yes"){
        if($_FILES['swornstatement']['name']){
      $filename=$_FILES['swornstatement']['name'];
      $filetemp  = $_FILES['swornstatement']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'swornstatement',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $swornstatement_name="swornstatement.".$ext;
        }
    }
   
    if($philsatresult=="yes"){
        if($_FILES['philsatresult']['name']){
      $filename=$_FILES['philsatresult']['name'];
      $filetemp  = $_FILES['philsatresult']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'philsatresult',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $philsatresult_name="philsatresult.".$ext;
        }
    }
   
    if($birthcert=="yes"){
        if($_FILES['birthcert']['name']){
      $filename=$_FILES['birthcert']['name'];
      $filetemp  = $_FILES['birthcert']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'birthcert',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $birthcert_name="birthcert.".$ext;
        }
    }
   
    if($certofconfirmation=="yes"){
        if($_FILES['certofconfirmation']['name']){
      $filename=$_FILES['certofconfirmation']['name'];
      $filetemp  = $_FILES['certofconfirmation']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofconfirmation',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $certofconfirmation_name="certofconfirmation.".$ext;
        }
    }
   
    if($recommendation=="yes"){
        if($_FILES['recommendation']['name']){
      $filename=$_FILES['recommendation']['name'];
      $filetemp  = $_FILES['recommendation']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'recommendation',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $recommendation_name="recommendation.".$ext;
        }
    }
   
    if($proofofenrollment=="yes"){
        if($_FILES['proofofenrollment']['name']){
      $filename=$_FILES['proofofenrollment']['name'];
      $filetemp  = $_FILES['proofofenrollment']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'proofofenrollment',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $proofofenrollment_name="proofofenrollment.".$ext;
        }
    }
   
    if($certofadmission=="yes"){
        if($_FILES['certofadmission']['name']){
      $filename=$_FILES['certofadmission']['name'];
      $filetemp  = $_FILES['certofadmission']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofadmission',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $certofadmission_name="certofadmission.".$ext;
        }
    }
    if($certofgwa=="yes"){
        if($_FILES['certofgwa']['name']){
      $filename=$_FILES['certofgwa']['name'];
      $filetemp  = $_FILES['certofgwa']['tmp_name'];
      uploadFileNew($filename, $filetemp,$location, 'certofgwa',$name);
    
      $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
      $certofgwa_name="certofgwa.".$ext;
        }
    }
   
  }
  
      $qry_update=" UPDATE tbl_applicant_file_req  SET 
                       certofresidency='$certofresidency_name',  
                       certofindigency='$certofindigency_name',  
                       certofmoral='$certofmoral_name',  
                       certoftaxparents='$certoftaxparents_name',  
                       certofaccreditation='$certofaccreditation_name',  
                       salnofparents='$salnofparents_name',  
                       familydatasheet='$familydatasheet_name',  
                       medcert='$medcert_name',  
                       certoflawschool='$certoflawschool_name',  
                       swornstatement='$swornstatement_name',  
                       certofgwa='$certofgwa_name',  
                       philsatresult='$philsatresult_name',  
                       birthcert='$birthcert_name',  
                       certofconfirmation='$certofconfirmation_name',  
                       recommendation='$recommendation_name',  
                       proofofenrollment='$proofofenrollment_name',  
                       certofadmission='$certofadmission_name'
                      WHERE applicant_id='$id' ";
  
    $conn->query($qry_update);
   
  $step6Exist = checkExistEntry('tbl_applicant_step6',$user_id,$form_id);
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
  if(!$step6Exist){
   
    $insertquery=" INSERT INTO tbl_applicant_step6(cert_residency,cert_indigency,good_moral,itr,cert_accr,saln,user_id,form_id,date_) 
                   VALUES ( '$certofresidency_name','$certofindigency_name', '$certofmoral_name', '$certoftaxparents_name', '$certofaccreditation_name','$salnofparents_name', '$user_id', '$form_id', '$date'); ";
    $conn->query($insertquery);
    $status="success";
  
  
    $error="";
  }else{
  $status="success";
    $error="";
  }
   




  $response[]=array(
"status"=>($status),
"error"=>($error)
);

return $response;
 

}
function saveChildrenInfo(){

$form_id = $_POST["form_id"]; 
$user_id =$_SESSION['id'];
global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';

  $applicant_id = getApplicantId($user_id,$form_id);

 
  $childname=$_POST['childnames'];
  $childage=$_POST['childages'];
  $childcourseyr=$_POST['childcourseyrs'];
  $childoccupation=$_POST['childoccupations'];
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
    
  deleteChildrenMain($applicant_id);
 
 for ($i=0; $i < count($childname); $i++) {
    $sql="INSERT INTO tbl_parent_statement_children (name, age, courseandyear, occupation, applicant_id) 
          VALUES ('$childname[$i]', '$childage[$i]', '$childcourseyr[$i]', '$childoccupation[$i]', '$applicant_id'); ";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
 }
 

  $response[]=array(
"status"=>($status),
"error"=>($error)
);

return $response;
 
}

function saveStep6New($form_id,$user_id){

global $conn;
$response=array();
$status = 'error';
$error = 'error'; 

$docname = $_POST["name"]; 
$form_id = $_POST["form_id"]; 
$user_id =$_SESSION['id'];
 //$name=('dbNo.'.$user_id.'.'.$docname);
 
  
 $userdetails=($conn->query("SELECT id, CONCAT('dbNo.',id,'.',firstname,'_',middlename,'_',lastname) AS 'name' FROM tbl_applicant_personal_info WHERE id=(SELECT MAX(id) FROM tbl_applicant_personal_info WHERE user_id=$user_id)"))->fetch_array();
 $id=$userdetails[0];
 $name=$userdetails[1];
 
 

 //if(!file_exists('../images/student_tmp_req/'.$name)){ mkdir('../images/student_tmp_req/'.$name,0777,true); }
 //$location = '../images/student_tmp_req/'.$name.'/';
if(!file_exists('../../img/requirements/'.$name)){ mkdir('../../img/requirements/'.$name,0777,true); }
$location = '../../img/requirements/'.$name.'/';

  //$output = '../images/requirements/'.$name.'/';
 // if(!file_exists($output)){ mkdir($output,0755,true); }
  /*
 if(!file_exists($output)){
    if (!mkdir($output, 0755, true)) {//0755
        die('Failed to create folders...');
    }

}
 
*/
  

 //columns and values to add in requirements table
$certofresidency_name="";
$certofindigency_name="";
$certofmoral_name="";
$certoftaxparents_name="";
$certofaccreditation_name="";
$salnofparents_name="";


$familydatasheet_name ="";
$medcert_name ="";
$certoflawschool_name = "";
$swornstatement_name = "";
$philsatresult_name = "";
$birthcert_name ="";
$certofconfirmation_name = "";
$recommendation_name ="";
$proofofenrollment_name ="";
$certofadmission_name = "";
$certofgwa_name = "";
 
 
//get needed scholarship requirements
$sql  = "SELECT * FROM tbl_scholarship_requirements WHERE scholarship_id='$form_id' ";
$query = $conn->query($sql);
while($row = $query->fetch_assoc()){

	$certofresidency=$row['certofresidency'];
	$certofindigency=$row['certofindigency'];
	$certofmoral=$row['certofmoral'];
	$certoftaxparents=$row['certoftaxparents'];
	$certofaccreditation=$row['certofaccreditation'];
	$salnofparents=$row['salnofparents'];

  $familydatasheet =$row['familydatasheet'];
	$medcert =$row['medcert'];
	$certoflawschool = $row['certoflawschool'];
	$swornstatement = $row['swornstatement'];
	$philsatresult = $row['philsatresult'];
	$birthcert =$row['birthcert'];
	$certofconfirmation = $row['certofconfirmation'];
	$recommendation =$row['recommendation'];
	$proofofenrollment =$row['proofofenrollment'];
	$certofadmission = $row['certofadmission'];
	$certofgwa = $row['certofgwa'];

	if($certofresidency=="yes"){
		if($_FILES['certofresidency']['name']){
		$filename=$_FILES['certofresidency']['name'];
		$filetemp  = $_FILES['certofresidency']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofresidency',$name);
		
		 $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		 
		 $certofresidency_name="certofresidency.".$ext;
			}
	}
 
	if($certofindigency=="yes"){
		if($_FILES['certofindigency']['name']){
		$filename=$_FILES['certofindigency']['name'];
		$filetemp  = $_FILES['certofindigency']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofindigency',$name);

		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		$certofindigency_name="certofindigency.".$ext;
		}
	}
	if($certofmoral=="yes"){
			if($_FILES['certofmoral']['name']){
		$filename=$_FILES['certofmoral']['name'];
		$filetemp  = $_FILES['certofmoral']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofmoral',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		$certofmoral_name="certofmoral.".$ext;
			}
	}
	if($certoftaxparents=="yes"){
		if($_FILES['certoftaxparents']['name']){
		$filename=$_FILES['certoftaxparents']['name'];
		$filetemp  = $_FILES['certoftaxparents']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certoftaxparents',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		$certoftaxparents_name="certoftaxparents.".$ext;

		}
	}
	if($certofaccreditation=="yes"){
			if($_FILES['certofaccreditation']['name']){
		$filename=$_FILES['certofaccreditation']['name'];
		$filetemp  = $_FILES['certofaccreditation']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofaccreditation',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		$certofaccreditation_name="certofaccreditation.".$ext;
			}
	}
	if($salnofparents=="yes"){
			if($_FILES['salnofparents']['name']){
		$filename=$_FILES['salnofparents']['name'];
		$filetemp  = $_FILES['salnofparents']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'salnofparents',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$salnofparents_name="salnofparents.".$ext;
			}
	}

  if($familydatasheet=="yes"){
			if($_FILES['familydatasheet']['name']){
		$filename=$_FILES['familydatasheet']['name'];
		$filetemp  = $_FILES['familydatasheet']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'familydatasheet',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$familydatasheet_name="familydatasheet.".$ext;
			}
	}
 
	if($medcert=="yes"){
			if($_FILES['medcert']['name']){
		$filename=$_FILES['medcert']['name'];
		$filetemp  = $_FILES['medcert']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'medcert',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$medcert_name="medcert.".$ext;
			}
	}
 
	if($certoflawschool=="yes"){
			if($_FILES['certoflawschool']['name']){
		$filename=$_FILES['certoflawschool']['name'];
		$filetemp  = $_FILES['certoflawschool']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certoflawschool',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certoflawschool_name="certoflawschool.".$ext;
			}
	}
 
	if($swornstatement=="yes"){
			if($_FILES['swornstatement']['name']){
		$filename=$_FILES['swornstatement']['name'];
		$filetemp  = $_FILES['swornstatement']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'swornstatement',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$swornstatement_name="swornstatement.".$ext;
			}
	}
 
	if($philsatresult=="yes"){
			if($_FILES['philsatresult']['name']){
		$filename=$_FILES['philsatresult']['name'];
		$filetemp  = $_FILES['philsatresult']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'philsatresult',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$philsatresult_name="philsatresult.".$ext;
			}
	}
 
	if($birthcert=="yes"){
			if($_FILES['birthcert']['name']){
		$filename=$_FILES['birthcert']['name'];
		$filetemp  = $_FILES['birthcert']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'birthcert',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$birthcert_name="birthcert.".$ext;
			}
	}
 
	if($certofconfirmation=="yes"){
			if($_FILES['certofconfirmation']['name']){
		$filename=$_FILES['certofconfirmation']['name'];
		$filetemp  = $_FILES['certofconfirmation']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofconfirmation',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certofconfirmation_name="certofconfirmation.".$ext;
			}
	}
 
	if($recommendation=="yes"){
			if($_FILES['recommendation']['name']){
		$filename=$_FILES['recommendation']['name'];
		$filetemp  = $_FILES['recommendation']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'recommendation',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$recommendation_name="recommendation.".$ext;
			}
	}
 
	if($proofofenrollment=="yes"){
			if($_FILES['proofofenrollment']['name']){
		$filename=$_FILES['proofofenrollment']['name'];
		$filetemp  = $_FILES['proofofenrollment']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'proofofenrollment',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$proofofenrollment_name="proofofenrollment.".$ext;
			}
	}
 
	if($certofadmission=="yes"){
			if($_FILES['certofadmission']['name']){
		$filename=$_FILES['certofadmission']['name'];
		$filetemp  = $_FILES['certofadmission']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofadmission',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certofadmission_name="certofadmission.".$ext;
			}
	}
	if($certofgwa=="yes"){
			if($_FILES['certofgwa']['name']){
		$filename=$_FILES['certofgwa']['name'];
		$filetemp  = $_FILES['certofgwa']['tmp_name'];
		uploadFileNew($filename, $filetemp,$location, 'certofgwa',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certofgwa_name="certofgwa.".$ext;
			}
	}
 
}

  	$qry_update=" UPDATE tbl_applicant_file_req  SET 
                     certofresidency='$certofresidency_name',  
                     certofindigency='$certofindigency_name',  
                     certofmoral='$certofmoral_name',  
                     certoftaxparents='$certoftaxparents_name',  
                     certofaccreditation='$certofaccreditation_name',  
                     salnofparents='$salnofparents_name',  
                     familydatasheet='$familydatasheet_name',  
                     medcert='$medcert_name',  
                     certoflawschool='$certoflawschool_name',  
                     swornstatement='$swornstatement_name',  
                     certofgwa='$certofgwa_name',  
                     philsatresult='$philsatresult_name',  
                     birthcert='$birthcert_name',  
                     certofconfirmation='$certofconfirmation_name',  
                     recommendation='$recommendation_name',  
                     proofofenrollment='$proofofenrollment_name',  
                     certofadmission='$certofadmission_name'
                    WHERE applicant_id='$id' ";

	$conn->query($qry_update);
 
$step6Exist = checkExistEntry('tbl_applicant_step6',$user_id,$form_id);
date_default_timezone_set('Asia/Manila');
$date=date('Y-m-d').' '.date('H:i:s');
if(!$step6Exist){
 
	$insertquery=" INSERT INTO tbl_applicant_step6(cert_residency,cert_indigency,good_moral,itr,cert_accr,saln,user_id,form_id,date_) 
                 VALUES ( '$certofresidency_name','$certofindigency_name', '$certofmoral_name', '$certoftaxparents_name', '$certofaccreditation_name','$salnofparents_name', '$user_id', '$form_id', '$date'); ";
	$conn->query($insertquery);
	$status="success";


	$error="";
}else{
$status="success";
	$error="";
}
 
 


$response[]=array(
    "status"=>($status),
    "error"=>($error)
    );
    
    return $response;
}



 
function deleteChildrenData($form_id,$user_id){
 global $conn;
 $sql="DELETE FROM  tbl_applicant_step5  WHERE user_id='$user_id' AND form_id='$form_id' ";
 $query=$conn->query($sql); 


}
function deleteChildrenMain($applicant_id){
 global $conn;
 $sql="DELETE FROM  tbl_parent_statement_children  WHERE applicant_id='$applicant_id' ";
 $query=$conn->query($sql); 


}
function saveStep5New($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $childname=$_POST['childnames'];
  $childage=$_POST['childages'];
  $childcourseyr=$_POST['childcourseyrs'];
  $childoccupation=$_POST['childoccupations'];
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
    
  deleteChildrenData($form_id,$user_id);

 for ($i=0; $i < count($childname); $i++) {
    $sql="INSERT INTO tbl_applicant_step5 (name, age, courseandyear, occupation, user_id, form_id, date_) 
          VALUES ('$childname[$i]', '$childage[$i]', '$childcourseyr[$i]', '$childoccupation[$i]', '$user_id', '$form_id', '$date'); ";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
 }
          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function saveParentInfo(){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
   
$form_id = $_POST["form_id"]; 
$user_id =$_SESSION['id'];

$applicant_id = getApplicantId($user_id,$form_id);

$flivingradio=($_POST['flivingradio']);
  $f_name=($_POST['f_name']);
  $f_address=($_POST['f_address']);
  $f_occupation=($_POST['f_occupation']);
  $f_education=($_POST['f_education']);
  $f_salary=($_POST['f_salary']);
  $f_share=($_POST['f_share']);
  $f_debts=($_POST['f_debts']);
  $mlivingradio=($_POST['mlivingradio']);
  $m_name=($_POST['m_name']);
  $m_address=($_POST['m_address']);
  $m_occupation=($_POST['m_occupation']);
  $m_education=($_POST['m_education']);
  $m_salary=($_POST['m_salary']);
  $m_share=($_POST['m_share']);
  $m_debts=($_POST['m_debts']);
  $homeradio=($_POST['homeradio']);
  $ypurchased=($_POST['ypurchased']);
  $homeprice=($_POST['homeprice']);
  $amountrent=($_POST['amountrent']); 
 
    $sql="UPDATE tbl_parent_statement_father SET 
    status = '$flivingradio', 
    name = '$f_name', 
    address = '$f_address', 
    occupation = '$f_occupation', 
    educ_attainment = '$f_education', 
    annual_salary = '$f_salary', 
    share = '$f_share',
    other_debts = '$f_debts', 
    home = '$homeradio', 
    year_purchased = '$ypurchased', 
    price = '$homeprice', 
    amnt_monthly = '$amountrent'
    WHERE applicant_id='$applicant_id'  ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
  
  $sql="UPDATE tbl_parent_statement_mother SET 
      status = '$mlivingradio', 
      name = '$m_name', 
      address = '$m_address', 
      occupation = '$m_occupation', 
      educ_attainment = '$m_education', 
      annual_salary = '$m_salary', 
      share = '$m_share', 
      other_debts = '$m_debts'
      WHERE applicant_id='$applicant_id'  ";

          $query=$conn->query($sql); 

          if($query){ 
            $status = "success";
            $error = "";
            }

$response[]=array(
"status"=>($status),
"error"=>($error)
);

return $response;
 
}
function updateStep4($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $flivingradio=($_POST['flivingradio']);
  $f_name=($_POST['f_name']);
  $f_address=($_POST['f_address']);
  $f_occupation=($_POST['f_occupation']);
  $f_education=($_POST['f_education']);
  $f_salary=($_POST['f_salary']);
  $f_share=($_POST['f_share']);
  $f_debts=($_POST['f_debts']);
  $mlivingradio=($_POST['mlivingradio']);
  $m_name=($_POST['m_name']);
  $m_address=($_POST['m_address']);
  $m_occupation=($_POST['m_occupation']);
  $m_education=($_POST['m_education']);
  $m_salary=($_POST['m_salary']);
  $m_share=($_POST['m_share']);
  $m_debts=($_POST['m_debts']);
  $homeradio=($_POST['homeradio']);
  $ypurchased=($_POST['ypurchased']);
  $homeprice=($_POST['homeprice']);
  $amountrent=($_POST['amountrent']);
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
 
    $sql="UPDATE tbl_applicant_step4 SET 
    f_status = '$flivingradio', 
    f_name = '$f_name', 
    f_address = '$f_address', 
    f_occupation = '$f_occupation', 
    f_educ_attainment = '$f_education', 
    f_annual_salary = '$f_salary', 
    f_share = '$f_share',
    f_other_debts = '$f_debts', 
    m_status = '$mlivingradio', 
    m_name = '$m_name', 
    m_address = '$m_address', 
    m_occupation = '$m_occupation', 
    m_educ_attainment = '$m_education', 
    m_annual_salary = '$m_salary', 
    m_share = '$m_share', 
    m_other_debts = '$m_debts', 
    home = '$homeradio', 
    year_purchased = '$ypurchased', 
    price = '$homeprice', 
    amnt_monthly = '$amountrent', 
    date_ = '$date' 
    WHERE user_id='$user_id' AND form_id='$form_id' ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
 
          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function saveStep4New($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $flivingradio=($_POST['flivingradio']);
  $f_name=($_POST['f_name']);
  $f_address=($_POST['f_address']);
  $f_occupation=($_POST['f_occupation']);
  $f_education=($_POST['f_education']);
  $f_salary=($_POST['f_salary']);
  $f_share=($_POST['f_share']);
  $f_debts=($_POST['f_debts']);
  $mlivingradio=($_POST['mlivingradio']);
  $m_name=($_POST['m_name']);
  $m_address=($_POST['m_address']);
  $m_occupation=($_POST['m_occupation']);
  $m_education=($_POST['m_education']);
  $m_salary=($_POST['m_salary']);
  $m_share=($_POST['m_share']);
  $m_debts=($_POST['m_debts']);
  $homeradio=($_POST['homeradio']);
  $ypurchased=($_POST['ypurchased']);
  $homeprice=($_POST['homeprice']);
  $amountrent=($_POST['amountrent']);
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
   
 
    $sql="INSERT INTO tbl_applicant_step4 (f_status, f_name, f_address, f_occupation, f_educ_attainment, f_annual_salary, f_share, f_other_debts, m_status, m_name, m_address, m_occupation, m_educ_attainment, m_annual_salary, m_share, m_other_debts, home, year_purchased, price, amnt_monthly, user_id, form_id, date_) 
    VALUES ('$flivingradio', '$f_name', '$f_address', '$f_occupation', '$f_education', '$f_salary', '$f_share', '$f_debts', '$mlivingradio', '$m_name', '$m_address', '$m_occupation', '$m_education', '$m_salary', '$m_share', '$m_debts', '$homeradio', '$ypurchased', '$homeprice', '$amountrent', '$user_id', '$form_id','$date'); ";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
 
          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function saveEducInfo(){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  
$form_id = $_POST["form_id"]; 
$user_id =$_SESSION['id'];

$applicant_id = getApplicantId($user_id,$form_id);
 $elemschool=($_POST['elemschool']);
  $elemdeg=($_POST['elemdeg']);
  $elemfrom=($_POST['elemfrom']);
  $elemto=($_POST['elemto']);
  $elemacad=($_POST['elemacad']);
  $secondschool=($_POST['secondschool']);
  $seconddeg=($_POST['seconddeg']);
  $secondfrom=($_POST['secondfrom']);
  $secondto=($_POST['secondto']);
  $secondacad=($_POST['secondacad']);
  $vocschool=($_POST['vocschool']);
  $vocdeg=($_POST['vocdeg']);
  $vocfrom=($_POST['vocfrom']);
  $vocto=($_POST['vocto']);
  $vocacad=($_POST['vocacad']);
 

    $sql="UPDATE tbl_educational_background 
          SET elem_school = '$elemschool', 
          secondary_school = '$secondschool', 
          tertiary_school = '$vocschool', 
          elem_degree = '$elemdeg', 
          secondary_degree = '$seconddeg', 
          tertiary_degree = '$vocdeg', 
          elem_dateofattendance_from = '$elemfrom', 
          secondary_dateofattendance_from = '$secondfrom', 
          tertiary_dateofattendance_from = '$vocfrom', 
          elem_dateofattendance_to = '$elemto', 
          secondary_dateofattendance_to = '$secondto', 
          tertiary_dateofattendance_to = '$vocto', 
          elem_academhonors = '$elemacad', 
          secondary_academhonors = '$secondacad', 
          tertiary_academhonors = '$vocacad'
          WHERE applicant_id='$applicant_id' ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }


$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );
  
  return $response;
}
function updateStep3($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $elemschool=($_POST['elemschool']);
  $elemdeg=($_POST['elemdeg']);
  $elemfrom=($_POST['elemfrom']);
  $elemto=($_POST['elemto']);
  $elemacad=($_POST['elemacad']);
  $secondschool=($_POST['secondschool']);
  $seconddeg=($_POST['seconddeg']);
  $secondfrom=($_POST['secondfrom']);
  $secondto=($_POST['secondto']);
  $secondacad=($_POST['secondacad']);
  $vocschool=($_POST['vocschool']);
  $vocdeg=($_POST['vocdeg']);
  $vocfrom=($_POST['vocfrom']);
  $vocto=($_POST['vocto']);
  $vocacad=($_POST['vocacad']);
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');

    $sql="UPDATE tbl_applicant_step3 
          SET elem_school = '$elemschool', 
          secondary_school = '$secondschool', 
          tertiary_school = '$vocschool', 
          elem_degree = '$elemdeg', 
          secondary_degree = '$seconddeg', 
          tertiary_degree = '$vocdeg', 
          elem_dateofattendance_from = '$elemfrom', 
          secondary_dateofattendance_from = '$secondfrom', 
          tertiary_dateofattendance_from = '$vocfrom', 
          elem_dateofattendance_to = '$elemto', 
          secondary_dateofattendance_to = '$secondto', 
          tertiary_dateofattendance_to = '$vocto', 
          elem_academhonors = '$elemacad', 
          secondary_academhonors = '$secondacad', 
          tertiary_academhonors = '$vocacad', 
          date_ = '$date'
          WHERE user_id='$user_id' AND form_id='$form_id' ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }

          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function saveStep3New($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $elemschool=($_POST['elemschool']);
  $elemdeg=($_POST['elemdeg']);
  $elemfrom=($_POST['elemfrom']);
  $elemto=($_POST['elemto']);
  $elemacad=($_POST['elemacad']);
  $secondschool=($_POST['secondschool']);
  $seconddeg=($_POST['seconddeg']);
  $secondfrom=($_POST['secondfrom']);
  $secondto=($_POST['secondto']);
  $secondacad=($_POST['secondacad']);
  $vocschool=($_POST['vocschool']);
  $vocdeg=($_POST['vocdeg']);
  $vocfrom=($_POST['vocfrom']);
  $vocto=($_POST['vocto']);
  $vocacad=($_POST['vocacad']);
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
   

    $sql="INSERT INTO tbl_applicant_step3 (elem_school, secondary_school, tertiary_school, elem_degree, secondary_degree, tertiary_degree, elem_dateofattendance_from, secondary_dateofattendance_from, tertiary_dateofattendance_from, elem_dateofattendance_to, secondary_dateofattendance_to, tertiary_dateofattendance_to, elem_academhonors, secondary_academhonors, tertiary_academhonors, user_id, form_id, date_) 
    VALUES ('$elemschool', '$secondschool', '$vocschool', '$elemdeg', '$seconddeg', '$vocdeg', '$elemfrom', '$secondfrom', '$vocfrom', '$elemto', '$secondto', '$vocto', '$elemacad', '$secondacad', '$vocacad', '$user_id', '$form_id', '$date');";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }

          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}

function savePersonInfo(){
  global $conn;
  $status = "error";
  $error = "error";
  $form_id = $_POST["form_id"]; 
  $user_id =$_SESSION['id'];


$applicant_id = getApplicantId($user_id,$form_id);

 $orgfilename = getFileName($applicant_id);

 $orgfilepath = "../../img/requirements/".$orgfilename;

 
 
 $lastname=($_POST['lastname']);
  $firstname=($_POST['firstname']);
  $middlename=($_POST['middlename']);
  $txtAge=($_POST['txtAge']);
  $sex=($_POST['sex']);
  $placebirth=($_POST['placebirth']);
  $extension=($_POST['extension']);
  $birtdate=($_POST['birtdate']);
  $civilstatus=($_POST['status']);
  $addressid=($_POST['addressid']);
  $district=($_POST['district']);
  $barangay=($_POST['barangay']);
  $religionid=($_POST['religionid']);
  $mobileno=($_POST['mobileno']);
  $telephoneno=($_POST['telephoneno']);
  $indiradio=($_POST['indiradio']);
  $tribu=($_POST['tribu']);
  $diffabledradio=($_POST['diffabledradio']);
  $pungkol=($_POST['pungkol']);
  $schoolnames=($_POST['schoolnames']);
  $course=($_POST['course']);
  $empedradio=($_POST['empedradio']);
  $emp=($_POST['emp']);
  $stu_income=($_POST['stu_income']);
  $scholaradio=($_POST['scholaradio']);
  $det=($_POST['det']);

 

  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');

    $sql="UPDATE tbl_applicant_personal_info 
    SET firstname = '$firstname', 
        middlename = '$middlename', 
        lastname = '$lastname', 
        age = '$txtAge', 
        sex = '$sex', 
        placeofbirth = '$placebirth', 
        extension = '$extension', 
        dateofbirth = '$birtdate', 
        status = '$civilstatus', 
        address = '$addressid', 
        congdistrict = '$district', 
        barangay = '$barangay', 
        religion = '$religionid', 
        contactnumber = '$mobileno', 
        tel_number = '$telephoneno', 
        indi_culture = '$indiradio', 
        tribe = '$tribu', 
        diff_abled = '$diffabledradio', 
        typeofdisability = '$pungkol', 
        school_enroll = '$schoolnames', 
        course_enroll = '$course', 
        employed = '$empedradio', 
        employer = '$emp', 
        stdnt_annual_income = '$stu_income', 
        receipant = '$scholaradio', 
        details = '$det',
        dateofFiling = '$date' 
        WHERE id='$applicant_id' ";
 
 
  

  $query=$conn->query($sql); 

  
  
 $newfilename =  getFileName($applicant_id);

 $newpath = "../../img/requirements/".$newfilename;
 rename($orgfilepath,$newpath);
 rename($newpath."/".$orgfilename.".zip",$newpath."/".$newfilename.".zip");
 



  if($query){ 
    $status = "success";
    $error = "";
    }
  
$response[]=array(
  "status"=>($status),
  "error"=>($error)
  );
  
  return $response;
}

function updateStep2($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $lastname=htmlentities($_POST['lastname']);
  $firstname=htmlentities($_POST['firstname']);
  $middlename=htmlentities($_POST['middlename']);
  $txtAge=($_POST['txtAge']);
  $sex=($_POST['sex']);
  $placebirth=htmlentities($_POST['placebirth']);
  $extension=($_POST['extension']);
  $birtdate=($_POST['birtdate']);
  $civilstatus=($_POST['status']);
  $addressid=htmlentities($_POST['addressid']);
  $district=($_POST['district']);
  $barangay=($_POST['barangay']);
  $religionid=($_POST['religionid']);
  $mobileno=($_POST['mobileno']);
  $telephoneno=($_POST['telephoneno']);
  $indiradio=($_POST['indiradio']);
  $tribu=($_POST['tribu']);
  $diffabledradio=($_POST['diffabledradio']);
  $pungkol=($_POST['pungkol']);
  $schoolnames=($_POST['schoolnames']);
  $course=($_POST['course']);
  $empedradio=($_POST['empedradio']);
  $emp=($_POST['emp']);
  $stu_income=($_POST['stu_income']);
  $scholaradio=($_POST['scholaradio']);
  $det=($_POST['det']);

  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
  
    $sql="UPDATE tbl_applicant_step2 
    SET firstname = '$firstname', 
        middlename = '$middlename', 
        lastname = '$lastname', 
        age = '$txtAge', 
        sex = '$sex', 
        placebirth = '$placebirth', 
        extension = '$extension', 
        birthdate = '$birtdate', 
        civilstatus = '$civilstatus', 
        address = '$addressid', 
        district = '$district', 
        barangay = '$barangay', 
        religion = '$religionid', 
        mobile = '$mobileno', 
        telephone = '$telephoneno', 
        indi_culture = '$indiradio', 
        tribe = '$tribu', 
        pwd = '$diffabledradio', 
        disability = '$pungkol', 
        school = '$schoolnames', 
        course = '$course', 
        employed = '$empedradio', 
        employer = '$emp', 
        income = '$stu_income', 
        scholarship = '$scholaradio', 
        details = '$det',
        date_ = '$date' 
        WHERE user_id='$user_id' AND form_id='$form_id' ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }

          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function saveStep2New($form_id,$user_id){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
  $lastname=htmlentities($_POST['lastname']);
  $firstname=htmlentities($_POST['firstname']);
  $middlename=htmlentities($_POST['middlename']);
  $txtAge=($_POST['txtAge']);
  $sex=($_POST['sex']);
  $placebirth=htmlentities($_POST['placebirth']);
  $extension=($_POST['extension']);
  $birtdate=($_POST['birtdate']);
  $civilstatus=($_POST['status']);
  $addressid=htmlentities($_POST['addressid']);
  $district=($_POST['district']);
  $barangay=($_POST['barangay']);
  $religionid=($_POST['religionid']);
  $mobileno=($_POST['mobileno']);
  $telephoneno=($_POST['telephoneno']);
  $indiradio=($_POST['indiradio']);
  $tribu=($_POST['tribu']);
  $diffabledradio=($_POST['diffabledradio']);
  $pungkol=($_POST['pungkol']);
  $schoolnames=($_POST['schoolnames']);
  $course=($_POST['course']);
  $empedradio=($_POST['empedradio']);
  $emp=($_POST['emp']);
  $stu_income=($_POST['stu_income']);
  $scholaradio=($_POST['scholaradio']);
  $det=($_POST['det']);

  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
   

    $sql="INSERT INTO tbl_applicant_step2 (lastname, firstname, middlename, age, sex, placebirth, extension, birthdate, civilstatus, address, district, barangay, religion, mobile, telephone, indi_culture, tribe, pwd, disability, school, course, employed, employer, income, scholarship, details, user_id, form_id, date_) 
    VALUES ('$lastname', '$firstname', '$middlename', '$txtAge', '$sex', '$placebirth', '$extension', '$birtdate', '$civilstatus', '$addressid', '$district', '$barangay', '$religionid', '$mobileno', '$telephoneno', '$indiradio', '$tribu','$diffabledradio', '$pungkol', '$schoolnames', '$course', '$empedradio', '$emp', '$stu_income', '$scholaradio', '$det', '$user_id', '$form_id','$date');";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }

          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function saveGrades(){

  global $conn;
  $response=array();
  $status = "success";
  $error = "";
  
$form_id = $_POST["form_id"]; 
$user_id =$_SESSION['id'];

$avg = $_POST["avg"]; 
$pic=$_FILES['pic']['name'];
$pic_tmp = $_FILES['pic']['tmp_name'];
$file=$_FILES['file']['name'];
$file_tmp = $_FILES['file']['tmp_name']; 

    $absolute_destination_pic = "../../img/applicants_photo/";
    $absolute_destination_card = "../../img/cardphotos/";
    $ext=strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $ext_pic=strtolower(pathinfo($pic, PATHINFO_EXTENSION));
     
    $newpicname="pic_photo_user_id--_".$user_id;
    $newcardname="card_photo_user_id--_".$user_id;
    $pic_url = uploadFile($pic,$pic_tmp,$newpicname,$absolute_destination_pic,$user_id);
    $grade_url = uploadFile($file,$file_tmp,$newcardname,$absolute_destination_card,$user_id);

  
    $applicant_id = getApplicantId($user_id,$form_id);
 
    $sql="UPDATE tbl_educational_background SET 
      general_average='$avg',
      card_photo='$newcardname'
      WHERE applicant_id='$applicant_id'  ";
    
      $query=$conn->query($sql); 
    
  
    $sql="UPDATE tbl_applicant_personal_info SET 
      applicant_photo='$newpicname' 
      WHERE id='$applicant_id'  ";
    
      $query=$conn->query($sql); 
      
      if($query){ 
        $status = "success";
        $error = "";
        }
   
  $response[]=array(
  "status"=>($status),
  "error"=>($error)
  );

  return $response;
    
 

}
function saveGradesNew($form_id,$user_id,$grade_url,$pic_url,$avg){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';
date_default_timezone_set('Asia/Manila');
$date=date('Y-m-d').' '.date('H:i:s');
   

    $sql="INSERT INTO tbl_applicant_step1(general_average,file_grade,profile_pic,user_id,form_id,date_) 
        VALUES ('$avg','$grade_url','$pic_url','$user_id','$form_id','$date')";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }

          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}
function updateGrades($form_id,$user_id,$grade_url,$pic_url,$avg){
  global $conn;
  $response=array();
  $status = 'error';
  $error = 'error';

  
date_default_timezone_set('Asia/Manila');
$date=date('Y-m-d').' '.date('H:i:s');
   
 
    $sql="UPDATE tbl_applicant_step1 SET 
    general_average='$avg',
    file_grade='$grade_url',
    profile_pic='$pic_url',
    date_='$date'
    WHERE user_id='$user_id' AND form_id='$form_id' ";
    $query=$conn->query($sql); 

    if($query){ 
      $status = "success";
      $error = "";
      }

   
          
      $response[]=array(
        "status"=>($status),
        "error"=>($error)
        );
        
        return $response;

}

function uploadFile($file,$file_tmp,$name,$absolute_destination,$user_id){

$tmp = (explode(".", $file));
$extension = end($tmp);
$file_url = $name . "." . $extension;
move_uploaded_file($file_tmp, $absolute_destination . $file_url);

return $user_id."/".$file_url;

}
function uploadFileReq($file, $filetemp,$location, $name){
    $tmp = (explode(".", $file));
    $extension = end($tmp);
    $file_url = $name . "." . $extension;
    $filename="certofresidency".'.'.$extension;
   //move_uploaded_file($filetemp, $location . $file_url);
	resize_image('none',$filename,$filetemp, $location,550,800,$name);
	 compressed($location,$filename,$name,$name);


  	//resize_image('none',$file_url,$filetemp, $location,550,800,$name);
	 // compressed($location,$file_url,$name,$name);
 

   
}
   
function uploadFileNew($filename, $filetemp,$location, $columnname,$name){

	$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	$filename="certofresidency".'.'.$ext;
	
	$newfilename=$columnname.'.'.$ext;
	if($ext=="pdf") move_uploaded_file($filetemp, $location.$newfilename);
	else resize_image('none',$filename,$filetemp, $location,550,800,$columnname);
	
	 compressed($location,$filename,$columnname,$name);
}


function checkExistEntry($tbl_name,$user_id,$form_id){
global $conn;
$query="SELECT * FROM $tbl_name WHERE user_id='$user_id' AND form_id='$form_id' ";
$result=$conn->query($query);
$exist=$result->num_rows;

if($exist) return true;
else return false;


}
function getApplicantId($user_id,$form_id){
global $conn;
$id='';
$sql="SELECT id FROM tbl_applicant_personal_info WHERE user_id='$user_id' AND typeofForm='$form_id' ";
$query=$conn->query($sql);
	while($row=$query->fetch_assoc()){
    $id= $row['id'];

  }

return $id;

}
function saveStep1Main($form_id,$user_id,$avg,$newcardname,$newpicname){
global $conn;
$applicant_id = getApplicantId($user_id,$form_id);

$sql="UPDATE tbl_educational_background SET 
  general_average='$avg',
  card_photo='$newcardname'
  WHERE applicant_id='$applicant_id'  ";

  $query=$conn->query($sql); 

  
$sql="UPDATE tbl_applicant_personal_info SET 
  applicant_photo='$newpicname' 
  WHERE id='$applicant_id'  ";

  $query=$conn->query($sql); 
  if($query){ 
    $status = "success";
    $error = "";
    }


}
function saveStep2Main($form_id,$user_id){
global $conn;
$applicant_id = getApplicantId($user_id,$form_id);

 $orgfilename = getFileName($applicant_id);
 $orgfilepath = "../../img/requirements/".$orgfilename;
 
 $lastname=($_POST['lastname']);
  $firstname=($_POST['firstname']);
  $middlename=($_POST['middlename']);
  $txtAge=($_POST['txtAge']);
  $sex=($_POST['sex']);
  $placebirth=($_POST['placebirth']);
  $extension=($_POST['extension']);
  $birtdate=($_POST['birtdate']);
  $civilstatus=($_POST['status']);
  $addressid=($_POST['addressid']);
  $district=($_POST['district']);
  $barangay=($_POST['barangay']);
  $religionid=($_POST['religionid']);
  $mobileno=($_POST['mobileno']);
  $telephoneno=($_POST['telephoneno']);
  $indiradio=($_POST['indiradio']);
  $tribu=($_POST['tribu']);
  $diffabledradio=($_POST['diffabledradio']);
  $pungkol=($_POST['pungkol']);
  $schoolnames=($_POST['schoolnames']);
  $course=($_POST['course']);
  $empedradio=($_POST['empedradio']);
  $emp=($_POST['emp']);
  $stu_income=($_POST['stu_income']);
  $scholaradio=($_POST['scholaradio']);
  $det=($_POST['det']);




  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');

    $sql="UPDATE tbl_applicant_personal_info 
    SET firstname = '$firstname', 
        middlename = '$middlename', 
        lastname = '$lastname', 
        age = '$txtAge', 
        sex = '$sex', 
        placeofbirth = '$placebirth', 
        extension = '$extension', 
        dateofbirth = '$birtdate', 
        status = '$civilstatus', 
        address = '$addressid', 
        congdistrict = '$district', 
        barangay = '$barangay', 
        religion = '$religionid', 
        contactnumber = '$mobileno', 
        tel_number = '$telephoneno', 
        indi_culture = '$indiradio', 
        tribe = '$tribu', 
        diff_abled = '$diffabledradio', 
        typeofdisability = '$pungkol', 
        school_enroll = '$schoolnames', 
        course_enroll = '$course', 
        employed = '$empedradio', 
        employer = '$emp', 
        stdnt_annual_income = '$stu_income', 
        receipant = '$scholaradio', 
        details = '$det',
        dateofFiling = '$date' 
        WHERE id='$applicant_id' ";
 
 
  

  $query=$conn->query($sql); 

  
  
 $newfilename =  getFileName($applicant_id);

 $newpath = "../../img/requirements/".$newfilename;
 rename($orgfilepath,$newpath);
 rename($newpath."/".$orgfilename.".zip",$newpath."/".$newfilename.".zip");
 



  if($query){ 
    $status = "success";
    $error = "";
    }
  


}


function saveStep3Main($form_id,$user_id){
global $conn;
$applicant_id = getApplicantId($user_id,$form_id);
 $elemschool=($_POST['elemschool']);
  $elemdeg=($_POST['elemdeg']);
  $elemfrom=($_POST['elemfrom']);
  $elemto=($_POST['elemto']);
  $elemacad=($_POST['elemacad']);
  $secondschool=($_POST['secondschool']);
  $seconddeg=($_POST['seconddeg']);
  $secondfrom=($_POST['secondfrom']);
  $secondto=($_POST['secondto']);
  $secondacad=($_POST['secondacad']);
  $vocschool=($_POST['vocschool']);
  $vocdeg=($_POST['vocdeg']);
  $vocfrom=($_POST['vocfrom']);
  $vocto=($_POST['vocto']);
  $vocacad=($_POST['vocacad']);
 

    $sql="UPDATE tbl_educational_background 
          SET elem_school = '$elemschool', 
          secondary_school = '$secondschool', 
          tertiary_school = '$vocschool', 
          elem_degree = '$elemdeg', 
          secondary_degree = '$seconddeg', 
          tertiary_degree = '$vocdeg', 
          elem_dateofattendance_from = '$elemfrom', 
          secondary_dateofattendance_from = '$secondfrom', 
          tertiary_dateofattendance_from = '$vocfrom', 
          elem_dateofattendance_to = '$elemto', 
          secondary_dateofattendance_to = '$secondto', 
          tertiary_dateofattendance_to = '$vocto', 
          elem_academhonors = '$elemacad', 
          secondary_academhonors = '$secondacad', 
          tertiary_academhonors = '$vocacad'
          WHERE applicant_id='$applicant_id' ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }



}

function saveStep4Main($form_id,$user_id){
global $conn;
$applicant_id = getApplicantId($user_id,$form_id);

$flivingradio=($_POST['flivingradio']);
  $f_name=($_POST['f_name']);
  $f_address=($_POST['f_address']);
  $f_occupation=($_POST['f_occupation']);
  $f_education=($_POST['f_education']);
  $f_salary=($_POST['f_salary']);
  $f_share=($_POST['f_share']);
  $f_debts=($_POST['f_debts']);
  $mlivingradio=($_POST['mlivingradio']);
  $m_name=($_POST['m_name']);
  $m_address=($_POST['m_address']);
  $m_occupation=($_POST['m_occupation']);
  $m_education=($_POST['m_education']);
  $m_salary=($_POST['m_salary']);
  $m_share=($_POST['m_share']);
  $m_debts=($_POST['m_debts']);
  $homeradio=($_POST['homeradio']);
  $ypurchased=($_POST['ypurchased']);
  $homeprice=($_POST['homeprice']);
  $amountrent=($_POST['amountrent']); 
 
    $sql="UPDATE tbl_parent_statement_father SET 
    status = '$flivingradio', 
    name = '$f_name', 
    address = '$f_address', 
    occupation = '$f_occupation', 
    educ_attainment = '$f_education', 
    annual_salary = '$f_salary', 
    share = '$f_share',
    other_debts = '$f_debts', 
    home = '$homeradio', 
    year_purchased = '$ypurchased', 
    price = '$homeprice', 
    amnt_monthly = '$amountrent'
    WHERE applicant_id='$applicant_id'  ";

        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
  
  $sql="UPDATE tbl_parent_statement_mother SET 
      status = '$mlivingradio', 
      name = '$m_name', 
      address = '$m_address', 
      occupation = '$m_occupation', 
      educ_attainment = '$m_education', 
      annual_salary = '$m_salary', 
      share = '$m_share', 
      other_debts = '$m_debts'
      WHERE applicant_id='$applicant_id'  ";

          $query=$conn->query($sql); 

          if($query){ 
            $status = "success";
            $error = "";
            }
  
}


function saveStep5Main($form_id,$user_id){
global $conn;
$applicant_id = getApplicantId($user_id,$form_id);

 
  $childname=$_POST['childnames'];
  $childage=$_POST['childages'];
  $childcourseyr=$_POST['childcourseyrs'];
  $childoccupation=$_POST['childoccupations'];
  date_default_timezone_set('Asia/Manila');
  $date=date('Y-m-d').' '.date('H:i:s');
    
  deleteChildrenMain($applicant_id);
 
 for ($i=0; $i < count($childname); $i++) {
    $sql="INSERT INTO tbl_parent_statement_children (name, age, courseandyear, occupation, applicant_id) 
          VALUES ('$childname[$i]', '$childage[$i]', '$childcourseyr[$i]', '$childoccupation[$i]', '$applicant_id'); ";
        $query=$conn->query($sql); 

        if($query){ 
          $status = "success";
          $error = "";
          }
 }
 
  
}

function getFileName($applicant_id){
global $conn; 
  $id="";
  $name="";
  
 $query=($conn->query("SELECT id, CONCAT('dbNo.',id,'.',firstname,'_',middlename,'_',lastname) AS 'name' FROM tbl_applicant_personal_info WHERE id='$applicant_id' "));
 while($row = $query->fetch_assoc()){
  $id=$row['id'];
  $name=$row['name'];
  
 }


return $name;

}
?>