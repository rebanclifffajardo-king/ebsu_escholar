<?php
require_once("../../db/databaseConnection.php"); 
include 'classes.php';
include 'image_compressed.php';
require_once('uploadblob.php');
session_start();
$response=array();
 
$form_id=mysqli_real_escape_string($conn,$_POST['form_id']);
$userid=$_SESSION['id'];

$errortrapval = "error";
$status = "error";
$newcardname="none";
$newimagename="none";

//step 1 
//pic
$name=$_FILES['pic']['name'];
$temp_name  = $_FILES['pic']['tmp_name'];
$cardimage=$_FILES['file']['name'];
$imgtemp=$_FILES['file']['tmp_name'];

date_default_timezone_set('Asia/Manila');
$date=date('Y-m-d').' '.date('H:i:s');
 
$scholarship = getScholarshipStatus($form_id);
$user = getUserData($userid);
$attempt=1;	
 
	
	
			$location = '../../img/applicants_photo/';
			$ext=strtolower(pathinfo($name, PATHINFO_EXTENSION));
			$curname=str_replace($ext, "", $name);
			$newimagename=$curname."user_id--_".$userid.'.'.$ext;
			
			
		//	resize_image($userid,$name,$temp_name,$location,280,330); // user id, name, temp name, location, width, height //
			$filepath =$_FILES["pic"]["tmp_name"];
			$storageAccountname = "ebsublob"; 
			$containerName = "ebsu";
			$blobName = "applicants_photo/".$newimagename;
			$URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
			$accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
			uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);
			



			$fileloc="../../img/cardphotos/";
			$ext=strtolower(pathinfo($cardimage, PATHINFO_EXTENSION));
			$curname=str_replace($ext, "", $cardimage);
			$newcardname=$curname."user_id--_".$userid.'.'.$ext;
			/*
			if($ext=="pdf"){ 
				//move_uploaded_file($imgtemp, $fileloc.$newcardname);
			
			}
			else{
				//resize_image($userid,$cardimage,$imgtemp,$fileloc,1000,1000); // user id, name, temp name, location, width, height //
		
			}
			*/
			$filepath =$_FILES["file"]["tmp_name"];
			$storageAccountname = "ebsublob"; 
			$containerName = "ebsu";
			$blobName = "cardphotos/".$newcardname;
			$URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
			$accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
			uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);
			

			
			$status = "success";
			$errortrapval = "";


 
 
$response[]=array(
	"status"=>($status),
	"error"=>($errortrapval),
	"newimagename"=>($newimagename),
	"newcardname"=>($newcardname)
	);



echo json_encode($response);
  
function getScholarshipStatus($form_id){

global $conn;
$scholarship = new Scholarship();

$sql="SELECT * FROM tbl_scholarship WHERE id='$form_id' ";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){

	$scholarship->id = $row["apply_status"];
	$scholarship->title = $row["apply_status"];
	$scholarship->description = $row["description"];
	$scholarship->apply_status = $row["apply_status"];
	$scholarship->min_grade = $row["min_grade"];
	$scholarship->bg_image = $row["bg_image"];
	$scholarship->activate = $row["activate"];
	 
}

return $scholarship;
}
function getUserData($userid){

	global $conn;
	$user = new User();
	
	$sql="SELECT * FROM tbl_user_account WHERE id='$userid' ";
	$query = mysqli_query($conn, $sql);
	while($row = mysqli_fetch_assoc($query)){
		$user->numofscholar = $row["numofscholar"]; 
	}
	
	return $user;
	}
function saveApplicantPhoto($applicant_id){

	global $conn;
	//insert requirements info
	$sql = "INSERT INTO tbl_applicant_requirements(applicant_id)
	VALUES('$applicant_id')";
	$query = mysqli_query($conn,$sql);	
	return ($query)?true:false;
}
 
	 
?>