<?php

require_once("../../db/databaseConnection.php"); 
include 'classes.php';
include 'image_compressed.php';
require_once('uploadblob.php');
session_start();
$response=array();
 
$form_id=mysqli_real_escape_string($conn,$_POST['form_id']);
//$form_id="1";
$userid=$_SESSION['id'];

$errortrapval = "error";
$status = "error";


//step 6 requirements

//get user details for folder creation
 
$userdetails=($conn->query("SELECT id, CONCAT('dbNo.',id,'.',firstname,'_',middlename,'_',lastname) AS 'name' FROM tbl_applicant_personal_info WHERE id=(SELECT MAX(id) FROM tbl_applicant_personal_info WHERE user_id=$userid)"))->fetch_array();
$id=$userdetails[0];
$name=$userdetails[1];
 
//$id = "1";
//$name = "this is try";

//if(!file_exists('../../img/requirements/'.$name)){ mkdir('../../img/requirements/'.$name,0777,true); }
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
		uploadFile($filename, $filetemp,$location, 'certofresidency',$name);
		
		 $ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		 
		 $certofresidency_name="certofresidency.".$ext;
			}
	}
 
	if($certofindigency=="yes"){
		if($_FILES['certofindigency']['name']){
		$filename=$_FILES['certofindigency']['name'];
		$filetemp  = $_FILES['certofindigency']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certofindigency',$name);

		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		$certofindigency_name="certofindigency.".$ext;
		}
	}
	if($certofmoral=="yes"){
			if($_FILES['certofmoral']['name']){
		$filename=$_FILES['certofmoral']['name'];
		$filetemp  = $_FILES['certofmoral']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certofmoral',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));

		$certofmoral_name="certofmoral.".$ext;
			}
	}
	if($certoftaxparents=="yes"){
		if($_FILES['certoftaxparents']['name']){
		$filename=$_FILES['certoftaxparents']['name'];
		$filetemp  = $_FILES['certoftaxparents']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certoftaxparents',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		$certoftaxparents_name="certoftaxparents.".$ext;

		}
	}
	if($certofaccreditation=="yes"){
			if($_FILES['certofaccreditation']['name']){
		$filename=$_FILES['certofaccreditation']['name'];
		$filetemp  = $_FILES['certofaccreditation']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certofaccreditation',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
		
		$certofaccreditation_name="certofaccreditation.".$ext;
			}
	}
	
	if($salnofparents=="yes"){
			if($_FILES['salnofparents']['name']){
		$filename=$_FILES['salnofparents']['name'];
		$filetemp  = $_FILES['salnofparents']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'salnofparents',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$salnofparents_name="salnofparents.".$ext;
			}
	}

	if($familydatasheet=="yes"){
			if($_FILES['familydatasheet']['name']){
		$filename=$_FILES['familydatasheet']['name'];
		$filetemp  = $_FILES['familydatasheet']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'familydatasheet',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$familydatasheet_name="familydatasheet.".$ext;
			}
	}
 
	if($medcert=="yes"){
			if($_FILES['medcert']['name']){
		$filename=$_FILES['medcert']['name'];
		$filetemp  = $_FILES['medcert']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'medcert',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$medcert_name="medcert.".$ext;
			}
	}
 
	if($certoflawschool=="yes"){
			if($_FILES['certoflawschool']['name']){
		$filename=$_FILES['certoflawschool']['name'];
		$filetemp  = $_FILES['certoflawschool']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certoflawschool',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certoflawschool_name="certoflawschool.".$ext;
			}
	}
 
	if($swornstatement=="yes"){
			if($_FILES['swornstatement']['name']){
		$filename=$_FILES['swornstatement']['name'];
		$filetemp  = $_FILES['swornstatement']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'swornstatement',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$swornstatement_name="swornstatement.".$ext;
			}
	}
 
	if($philsatresult=="yes"){
			if($_FILES['philsatresult']['name']){
		$filename=$_FILES['philsatresult']['name'];
		$filetemp  = $_FILES['philsatresult']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'philsatresult',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$philsatresult_name="philsatresult.".$ext;
			}
	}
 
	if($birthcert=="yes"){
			if($_FILES['birthcert']['name']){
		$filename=$_FILES['birthcert']['name'];
		$filetemp  = $_FILES['birthcert']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'birthcert',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$birthcert_name="birthcert.".$ext;
			}
	}
 
	if($certofconfirmation=="yes"){
			if($_FILES['certofconfirmation']['name']){
		$filename=$_FILES['certofconfirmation']['name'];
		$filetemp  = $_FILES['certofconfirmation']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certofconfirmation',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certofconfirmation_name="certofconfirmation.".$ext;
			}
	}
 
	if($recommendation=="yes"){
			if($_FILES['recommendation']['name']){
		$filename=$_FILES['recommendation']['name'];
		$filetemp  = $_FILES['recommendation']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'recommendation',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$recommendation_name="recommendation.".$ext;
			}
	}
 
	if($proofofenrollment=="yes"){
			if($_FILES['proofofenrollment']['name']){
		$filename=$_FILES['proofofenrollment']['name'];
		$filetemp  = $_FILES['proofofenrollment']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'proofofenrollment',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$proofofenrollment_name="proofofenrollment.".$ext;
			}
	}
 
	if($certofadmission=="yes"){
			if($_FILES['certofadmission']['name']){
		$filename=$_FILES['certofadmission']['name'];
		$filetemp  = $_FILES['certofadmission']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certofadmission',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certofadmission_name="certofadmission.".$ext;
			}
	}
 
	if($certofgwa=="yes"){
			if($_FILES['certofgwa']['name']){
		$filename=$_FILES['certofgwa']['name'];
		$filetemp  = $_FILES['certofgwa']['tmp_name'];
		uploadFile($filename, $filetemp,$location, 'certofgwa',$name);
	
		$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	
		$certofgwa_name="certofgwa.".$ext;
			}
	}
 

	//add to requirements table
 
	date_default_timezone_set('Asia/Manila');
	$curdate=date('Y-m-d');
	$curtime=date('h:i:s A');
	
	$insertquery="INSERT INTO tbl_applicant_file_req(certofresidency,certofindigency,certofmoral,certoftaxparents,certofaccreditation,salnofparents,familydatasheet,medcert,certoflawschool,swornstatement,certofgwa,philsatresult,birthcert,certofconfirmation,recommendation,proofofenrollment,certofadmission,submitted_date,submitted_time,unseen,applicant_id) 
				VALUES('$certofresidency_name','$certofindigency_name','$certofmoral_name','$certoftaxparents_name','$certofaccreditation_name','$salnofparents_name','$familydatasheet_name','$medcert_name','$certoflawschool_name','$swornstatement_name','$certofgwa_name','$philsatresult_name','$birthcert_name','$certofconfirmation_name','$recommendation_name','$proofofenrollment_name','$certofadmission_name','$curdate','$curtime',1,$id)";
	$conn->query($insertquery);

	  
	$status="success";
	$errortrapval="";
	
}

 
$response[]=array(
	"status"=>($status),
	"error"=>($errortrapval)
	);


echo json_encode($response);
   
function uploadFile($filename, $filetemp,$location, $columnname,$name){

	$ext=strtolower(pathinfo($filename, PATHINFO_EXTENSION));
	//$filename="certofresidency".'.'.$ext;
	
	$newfilename=$columnname.'.'.$ext;
	/*
	if($ext=="pdf") move_uploaded_file($filetemp, $location.$newfilename);
	else resize_image('none',$filename,$filetemp, $location,550,800,$columnname);
	
	 compressed($location,$filename,$columnname,$name);
	 */
	$filepath =$filetemp;
	$storageAccountname = "ebsublob"; 
	$containerName = "ebsu";
	$blobName = "requirements/".$name."/".$newfilename;
	$URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
	$accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
	uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);
	
}
 
?>