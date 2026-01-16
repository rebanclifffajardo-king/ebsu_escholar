<?php

//require_once("../../db/databaseConnection.php");
//include 'classes.php';

$user_id =$_SESSION['id'];
 
	$applicant = new Application();

$sql = "SELECT * FROM tbl_applicant_personal_info WHERE user_id='$user_id' ";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){

	$applicant->id =  $row["id"];
	$applicant->lastname =  $row["lastname"];
	$applicant->firstname =  $row["firstname"];
	$applicant->middlename =  $row["middlename"];
	$applicant->extension =  $row["extension"];
	$applicant->birtdate =  $row["dateofbirth"];
	$applicant->age =  $row["age"];
	$applicant->placebirth =  $row["placeofbirth"];
	$applicant->sex =  $row["sex"];
	$applicant->civilstatus =  $row["status"];
	$applicant->addressid =  $row["address"];
	$applicant->district =  $row["congdistrict"];
	$applicant->barangay =  $row["barangay"];
	$applicant->religionid =  $row["religion"];
	$applicant->mobileno =  $row["contactnumber"];
	$applicant->telephoneno =  $row["tel_number"];
	$applicant->indiradio =  $row["indi_culture"];
	$applicant->tribu =  $row["tribe"];
	$applicant->diffabledradio =  $row["diff_abled"];
	$applicant->pungkol =  $row["typeofdisability"];
	$applicant->schoolnames =  $row["school_enroll"];
	$applicant->course =  $row["course_enroll"];
	$applicant->empedradio =  $row["employed"];
	$applicant->emp =  $row["employer"];
	$applicant->stu_income =  $row["stdnt_annual_income"];
	$applicant->nationalid =  $row["nationalid"];
	$applicant->scholaradio =  $row["receipant"];
	$applicant->det =  $row["details"];
	$applicant->newimagename =  $row["applicant_photo"];

}

$sql = "SELECT * FROM tbl_educational_background WHERE applicant_id='$applicant->id' ";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){


	$applicant->avg =  $row["general_average"];
	$applicant->elemschool =  $row["elem_school"];
	$applicant->elemdeg =  $row["elem_degree"];
	$applicant->elemfrom =  $row["elem_dateofattendance_from"];
	$applicant->elemto =  $row["elem_dateofattendance_to"];
	$applicant->elemacad =  $row["elem_academhonors"];
	$applicant->secondschool =  $row["secondary_school"];
	$applicant->seconddeg =  $row["secondary_degree"];
	$applicant->secondfrom =  $row["secondary_dateofattendance_from"];
	$applicant->secondto =  $row["secondary_dateofattendance_to"];
	$applicant->secondacad =  $row["secondary_academhonors"];
	$applicant->vocschool =  $row["tertiary_school"];
	$applicant->vocdeg =  $row["tertiary_degree"];
	$applicant->vocfrom =  $row["tertiary_dateofattendance_from"];
	$applicant->vocto =  $row["tertiary_dateofattendance_to"];
	$applicant->vocacad =  $row["tertiary_academhonors"];

	 
}


$sql = "SELECT * FROM tbl_parent_statement_father WHERE applicant_id='$applicant->id' ";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){


 
	$applicant->flivingradio =  $row["status"];
	$applicant->f_name =  $row["name"];
	$applicant->f_address =  $row["address"];
	$applicant->f_occupation =  $row["occupation"];
	$applicant->f_education =  $row["educ_attainment"];
	$applicant->f_salary =  $row["annual_salary"];
	$applicant->f_share =  $row["share"];
	$applicant->f_debts =  $row["other_debts"];
	
	$applicant->homeradio =  $row["home"];
	$applicant->ypurchased =  $row["year_purchased"];
	$applicant->homeprice =  $row["price"];
	$applicant->amountrent =  $row["amnt_monthly"];
 

}

$sql = "SELECT * FROM tbl_parent_statement_mother WHERE applicant_id='$applicant->id' ";
$query = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($query)){


  
	$applicant->mlivingradio =  $row["status"];
	$applicant->m_name =  $row["name"];
	$applicant->m_address =  $row["address"];
	$applicant->m_occupation =  $row["occupation"];
	$applicant->m_education =  $row["educ_attainment"];
	$applicant->m_salary =  $row["annual_salary"];
	$applicant->m_share =  $row["share"];
	$applicant->m_debts =  $row["other_debts"]; 
	
	 
 

}

$sql = "SELECT * FROM tbl_parent_statement_children WHERE applicant_id='$applicant->id' ";
$query_children = mysqli_query($conn, $sql);

?>