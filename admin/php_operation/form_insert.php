<?php
require_once("../../db/databaseConnection.php"); 
include 'image_compressed.php';
include 'classes.php';

session_start();
$response=array();
$form_id=mysqli_real_escape_string($conn,$_POST['form_id']);
$userid=$_SESSION['id'];
  
 
date_default_timezone_set('Asia/Manila');
$date=date('Y-m-d').' '.date('H:i:s');
 
$errortrapval = "error";
$status = "error";
 

$scholarship = getScholarshipStatus($form_id);
$user = getUserData($userid);
$attempt=1;	

if(!isset($_SESSION['login'])){
	$status = "error";
	$errortrapval='You are being logged out due to inactivity. Please reload your page and try again.';
}elseif($scholarship->activate==0){
	$status = "error";
  	$errortrapval='notdisplay';
}elseif(strtolower($scholarship->apply_status)=="cut off"){
	$status = "error";
  	$errortrapval='cutoff';
}elseif($user->numofscholar>=$attempt){
	$status = "error";
  	$errortrapval='You already attempted this scholarship. Please check your myaccount for status.';
}else{
	
	
	 
}
$errortrapval = "";

	$application = setApplication();
 
	if(!$application->success_educ){
		$status = "error";
 	 	$errortrapval='cant insert data in educational background!';
	}
	if(!$application->success_parent){
		$status = "error";
 	 	$errortrapval='cant insert data in parent information!';
	}
	if(!$application->success_child){
		$status = "error";
 	 	$errortrapval='cant insert data in children information!';
	}else{
		$status = "success";
		$errortrapval='';
  
	}
 
	 
$response[]=array(
	"status"=>($status),
	"error"=>($errortrapval)
	);



echo json_encode($response);
function setApplication(){
	 

	global $conn;
	$form_id=mysqli_real_escape_string($conn,$_POST['form_id']);
	$userid=$_SESSION['id'];
	date_default_timezone_set('Asia/Manila');
	$date=date('Y-m-d').' '.date('H:i:s');

	/* step 1
	$name=$_FILES['pic']['name'];
	$temp_name  = $_FILES['pic']['tmp_name'];
	$cardimage=$_FILES['file']['name'];
	$imgtemp=$_FILES['file']['tmp_name'];
	*/
	//step 2
	$newimagename=mysqli_real_escape_string($conn,$_POST['newimagename']);
	$newcardname=mysqli_real_escape_string($conn,$_POST['newcardname']);
	$lastname=mysqli_real_escape_string($conn,$_POST['lastname']);
	$firstname=mysqli_real_escape_string($conn,$_POST['firstname']);
	$middlename=mysqli_real_escape_string($conn,$_POST['middlename']);
	$txtAge=mysqli_real_escape_string($conn,$_POST['txtAge']);
	$sex=mysqli_real_escape_string($conn,$_POST['sex']);
	$placebirth=mysqli_real_escape_string($conn,$_POST['placebirth']);
	$extension=mysqli_real_escape_string($conn,$_POST['extension']);
	$birtdate=mysqli_real_escape_string($conn,$_POST['birtdate']);
	$civilstatus=mysqli_real_escape_string($conn,$_POST['status']);
	$addressid=mysqli_real_escape_string($conn,$_POST['addressid']);
	$district=mysqli_real_escape_string($conn,$_POST['district']);
	$barangay=mysqli_real_escape_string($conn,$_POST['barangay']);
	$religionid=mysqli_real_escape_string($conn,$_POST['religionid']);
	$mobileno=mysqli_real_escape_string($conn,$_POST['mobileno']);
	$telephoneno=mysqli_real_escape_string($conn,$_POST['telephoneno']);
	$indiradio=mysqli_real_escape_string($conn,$_POST['indiradio']);
	$tribu=mysqli_real_escape_string($conn,$_POST['tribu']);
	$diffabledradio=mysqli_real_escape_string($conn,$_POST['diffabledradio']);
	$pungkol=mysqli_real_escape_string($conn,$_POST['pungkol']);
	$schoolnames=mysqli_real_escape_string($conn,$_POST['schoolnames']);
	$course=mysqli_real_escape_string($conn,$_POST['course']);
	$empedradio=mysqli_real_escape_string($conn,$_POST['empedradio']);
	$emp=mysqli_real_escape_string($conn,$_POST['emp']);
	$stu_income=mysqli_real_escape_string($conn,$_POST['stu_income']);
	$nationalid=mysqli_real_escape_string($conn,$_POST['nationalid']);
	$scholaradio=mysqli_real_escape_string($conn,$_POST['scholaradio']);
	$det=mysqli_real_escape_string($conn,$_POST['det']);

	//step 3
	$avg=mysqli_real_escape_string($conn,$_POST['avg']);
	$elemschool=mysqli_real_escape_string($conn,$_POST['elemschool']);
	$elemdeg=mysqli_real_escape_string($conn,$_POST['elemdeg']);
	$elemfrom=mysqli_real_escape_string($conn,$_POST['elemfrom']);
	$elemto=mysqli_real_escape_string($conn,$_POST['elemto']);
	$elemacad=mysqli_real_escape_string($conn,$_POST['elemacad']);
	$secondschool=mysqli_real_escape_string($conn,$_POST['secondschool']);
	$seconddeg=mysqli_real_escape_string($conn,$_POST['seconddeg']);
	$secondfrom=mysqli_real_escape_string($conn,$_POST['secondfrom']);
	$secondto=mysqli_real_escape_string($conn,$_POST['secondto']);
	$secondacad=mysqli_real_escape_string($conn,$_POST['secondacad']);
	$vocschool=mysqli_real_escape_string($conn,$_POST['vocschool']);
	$vocdeg=mysqli_real_escape_string($conn,$_POST['vocdeg']);
	$vocfrom=mysqli_real_escape_string($conn,$_POST['vocfrom']);
	$vocto=mysqli_real_escape_string($conn,$_POST['vocto']);
	$vocacad=mysqli_real_escape_string($conn,$_POST['vocacad']);

	//step 4
	$flivingradio=mysqli_real_escape_string($conn,$_POST['flivingradio']);
	$f_name=mysqli_real_escape_string($conn,$_POST['f_name']);
	$f_address=mysqli_real_escape_string($conn,$_POST['f_address']);
	$f_occupation=mysqli_real_escape_string($conn,$_POST['f_occupation']);
	$f_education=mysqli_real_escape_string($conn,$_POST['f_education']);
	$f_salary=mysqli_real_escape_string($conn,$_POST['f_salary']);
	$f_share=mysqli_real_escape_string($conn,$_POST['f_share']);
	$f_debts=mysqli_real_escape_string($conn,$_POST['f_debts']);
	$mlivingradio=mysqli_real_escape_string($conn,$_POST['mlivingradio']);
	$m_name=mysqli_real_escape_string($conn,$_POST['m_name']);
	$m_address=mysqli_real_escape_string($conn,$_POST['m_address']);
	$m_occupation=mysqli_real_escape_string($conn,$_POST['m_occupation']);
	$m_education=mysqli_real_escape_string($conn,$_POST['m_education']);
	$m_salary=mysqli_real_escape_string($conn,$_POST['m_salary']);
	$m_share=mysqli_real_escape_string($conn,$_POST['m_share']);
	$m_debts=mysqli_real_escape_string($conn,$_POST['m_debts']);
	$homeradio=mysqli_real_escape_string($conn,$_POST['homeradio']);
	$ypurchased=mysqli_real_escape_string($conn,$_POST['ypurchased']);
	$homeprice=mysqli_real_escape_string($conn,$_POST['homeprice']);
	$amountrent=mysqli_real_escape_string($conn,$_POST['amountrent']);
	//step 5
	$childname=$_POST['childnames'];
	$childage=$_POST['childages'];
	$childcourseyr=$_POST['childcourseyrs'];
	$childoccupation=$_POST['childoccupations'];

	$application = new Application();

	
	$application->form_id = $form_id; 
	$application->userid = $userid; 
	//$application->name= $name; 
	//$application->temp_name= $temp_name; 
	//$application->newimagename= savePicData($application);
	$application->newimagename= $newimagename;

	$application->date = $date; 

	$application->lastname= $lastname; 
	$application->firstname= $firstname; 
	$application->middlename= $middlename; 
	$application->txtAge= $txtAge; 
	$application->sex= $sex; 
	$application->placebirth= $placebirth; 
	$application->extension= $extension; 
	$application->birtdate= $birtdate; 
	$application->civilstatus= $civilstatus; 
	$application->addressid= $addressid; 
	$application->district= $district; 
	$application->barangay= $barangay; 
	$application->religionid= $religionid; 
	$application->mobileno= $mobileno; 
	$application->telephoneno= $telephoneno; 
	$application->indiradio= $indiradio; 
	$application->tribu= $tribu; 
	$application->diffabledradio= $diffabledradio; 
	$application->pungkol= $pungkol; 
	$application->schoolnames= $schoolnames; 
	$application->course= $course; 
	$application->empedradio= $empedradio; 
	$application->emp= $emp; 
	$application->stu_income= $stu_income; 
	$application->nationalid= $nationalid; 
	$application->scholaradio= $scholaradio; 
	$application->det= $det; 
 	$application->applicant_id= savePersonalInfo($application); 

	//$application->id= $application->applicant_id;
	 
	 /*
	$sql = "INSERT INTO tbl_applicant_file_req(applicant_id)
	VALUES($application->applicant_id)";
	$query = mysqli_query($conn,$sql);	
	 */
	//$application->cardimage= $cardimage; 
	//$application->imgtemp= $imgtemp; 
	//$application->newcardname= saveCardData($application);
	$application->newcardname= $newcardname;
	$application->success_grade =saveCardData($application);
 
	$application->avg= $avg; 
	$application->elemschool= $elemschool; 
	$application->elemdeg= $elemdeg; 
	$application->elemfrom= $elemfrom; 
	$application->elemto= $elemto; 
	$application->elemacad= $elemacad; 
	$application->secondschool= $secondschool; 
	$application->seconddeg= $seconddeg; 
	$application->secondfrom= $secondfrom; 
	$application->secondto= $secondto; 
	$application->secondacad= $secondacad; 
	$application->vocschool= $vocschool; 
	$application->vocdeg= $vocdeg; 
	$application->vocfrom= $vocfrom; 
	$application->vocto= $vocto; 
	$application->vocacad= $vocacad; 
	$application->success_educ =saveEducBg($application);
 
	$application->flivingradio= $flivingradio;
	$application->f_name= $f_name;
	$application->f_address= $f_address;
	$application->f_occupation= $f_occupation;
	$application->f_education= $f_education;
	$application->f_salary= $f_salary;
	$application->f_share= $f_share;
	$application->f_debts= $f_debts;
	$application->mlivingradio= $mlivingradio;
	$application->m_name= $m_name;
	$application->m_address= $m_address;
	$application->m_occupation= $m_occupation;
	$application->m_education= $m_education;
	$application->m_salary= $m_salary;
	$application->m_share= $m_share;
	$application->m_debts= $m_debts;
	$application->homeradio= $homeradio;
	$application->ypurchased= $ypurchased;
	$application->homeprice= $homeprice;
	$application->amountrent= $amountrent;
	$application->success_parent = saveParentData($application);

	$application->childname= $childname;
	$application->childage= $childage;
	$application->childcourseyr= $childcourseyr;
	$application->childoccupation= $childoccupation;
	$application->success_child = saveChildrenData($childname,$childage,$childcourseyr,$childoccupation,$application->applicant_id);


	updateScholarshipRequest($application);

	return $application;


}
function updateScholarshipRequest($application){
	global $conn;
	//insert applicant info
	$sql ="UPDATE tbl_user_account SET numofscholar=1 WHERE id='$application->userid' ";
	$query = mysqli_query($conn,$sql);
 
	}
function saveCardData($application){
	/*
	$fileloc="images/cardphotos/";
	$ext=strtolower(pathinfo($application->cardimage, PATHINFO_EXTENSION));
	$curname=str_replace($ext, "", $application->cardimage);
	$newcardname=$curname."user_id--_".$application->id.'.'.$ext;
	resize_image($application->id,$application->cardimage,$application->imgtemp,$fileloc,1000,1000); // user id, name, temp name, location, width, height //

 */
	//insert requirements tbl
	
	global $conn;
	$sql = "INSERT INTO tbl_applicant_requirements(applicant_id)
	VALUES('$application->applicant_id')";
	$query = mysqli_query($conn,$sql);	

	return $query;

	}

	function savePicData($application){

	$location = 'images/applicants_photo/';
	$ext=strtolower(pathinfo($application->name, PATHINFO_EXTENSION));
	$curname=str_replace($ext, "", $application->name);
	$newimagename=$curname."user_id--_".$application->userid.'.'.$ext;
	resize_image($application->userid,$application->name,$application->temp_name,$location,280,330); // user id, name, temp name, location, width, height //

	return $newimagename;
	
	}
	function savePersonalInfo($application){
	global $conn;
	//insert applicant info
	$sql ="INSERT INTO tbl_applicant_personal_info (
	lastname, firstname, middlename, age, sex, status, address, 
	barangay, congdistrict, dateofbirth, placeofbirth, religion, 
	contactnumber, indi_culture, tribe, diff_abled, typeofdisability, 
	school_enroll, course_enroll, employed, employer, stdnt_annual_income, 
	receipant, details, dateofFiling, typeofForm, applicant_photo,
	qualification,user_id,extension,tel_number,nationalid) 
	VALUES 
	('$application->lastname', '$application->firstname', '$application->middlename', 
	'$application->txtAge', '$application->sex', '$application->civilstatus', 
	'$application->addressid', '$application->barangay', '$application->district', 
	'$application->birtdate', '$application->placebirth', '$application->religionid', 
	'$application->mobileno', '$application->indiradio', '$application->tribu', 
	'$application->diffabledradio', '$application->pungkol', '$application->schoolnames', 
	'$application->course', '$application->empedradio', '$application->emp', 
	'$application->stu_income', '$application->scholaradio', '$application->det', 
	'$application->date', '$application->form_id', '$application->newimagename' ,'','$application->userid',
	'$application->extension','$application->telephoneno','$application->nationalid')";

	$query = mysqli_query($conn,$sql);
	$applicant_id=mysqli_insert_id($conn);

	return $applicant_id;
	}
	function saveEducBg($application){
		global $conn;	 
		//insert educ bg info
		$sql =" INSERT INTO tbl_educational_background (
		elem_school, secondary_school, tertiary_school, elem_degree, 
		secondary_degree, tertiary_degree, elem_dateofattendance_from, 
		secondary_dateofattendance_from, tertiary_dateofattendance_from, 
		elem_dateofattendance_to, secondary_dateofattendance_to, 
		tertiary_dateofattendance_to, elem_academhonors, secondary_academhonors,
		tertiary_academhonors, general_average, card_photo, applicant_id) 
		VALUES 
		( '$application->elemschool', '$application->secondschool', 
		'$application->vocschool', '$application->elemdeg', '$application->seconddeg', 
		'$application->vocdeg', '$application->elemfrom', '$application->secondfrom', 
		'$application->vocfrom', '$application->elemto', '$application->secondto', 
		'$application->vocto', '$application->elemacad', '$application->secondacad', 
		'$application->vocacad', '$application->avg', '$application->newcardname', 
		'$application->applicant_id')
		";
		$query = mysqli_query($conn,$sql);
 
		return ($query)?true:false;
		}
	function saveParentData($application){
		global $conn;	 
		//insert applicant info
		$sql ="INSERT INTO tbl_parent_statement_father 
		(status, name, address, occupation, educ_attainment, annual_salary, 
		share, other_debts, home, year_purchased, price, amnt_monthly, applicant_id) 
		VALUES (
		'$application->flivingradio', '$application->f_name', '$application->f_address', 
		'$application->f_occupation', '$application->f_education', 
		'$application->f_salary', '$application->f_share', '$application->f_debts', 
		'$application->homeradio', '$application->ypurchased', '$application->homeprice', 
		'$application->amountrent', '$application->applicant_id')";
		$query = mysqli_query($conn,$sql);

		$sql1 ="INSERT INTO tbl_parent_statement_mother 
		(status, name, address, occupation, educ_attainment, annual_salary, 
		share, other_debts, applicant_id) 
		VALUES (
		'$application->mlivingradio', '$application->m_name', '$application->m_address', 
		'$application->m_occupation', '$application->m_education', 
		'$application->m_salary', '$application->m_share', '$application->m_debts',
		'$application->applicant_id')";
		$query1 = mysqli_query($conn,$sql1);

		return ($query  && $query1)?true:false;
		
	}
	function saveChildrenData($childname,$childage,$childcourseyr,$childoccupation,$applicant_id){
		global $conn;	 
		
	for ($i=0; $i < count($childname); $i++) {
	
		if(!empty($childname[$i])){
		//insert children info
		$sql ="INSERT INTO tbl_parent_statement_children (
				name, age, courseandyear, occupation, applicant_id) 
				VALUES (
				'$childname[$i]', '$childage[$i]', 
				'$childcourseyr[$i]', '$childoccupation[$i]', 
				'$applicant_id')
				";
			$query = mysqli_query($conn,$sql);
		
		 
		}
	} 
		return ($query)?true:false;
		
	}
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


?>