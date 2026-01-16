<?php 

require_once("../../db/databaseConnection.php"); 

$response=array();
session_start();  

$student_id = $_POST['student_id'];
//$student_id = '81';

 

$sql="SELECT * FROM applicant_get_detailed WHERE applicant_id='$student_id' LIMIT 1 ";
$query=$conn->query($sql); 
while($row=$query->fetch_assoc()){
    $name = $row['name'];
    $applicant_photo = $row['applicant_photo'];
    $course = $row['course'];
    $school = $row['school'];
    $address = $row['address'];
    $contactnumber = $row['contactnumber'];
    $tel_number = $row['tel_number'];
    $email = $row['email'];
    $fb_link = $row['fb_link'];
    $scholar_id = $row['scholar_id'];
    $school_id = $row['school_id'];
    $school_year = $row['school_year'];
    $year_level = $row['year_level'];
    $entitlement = $row['entitlement'];


    $response[]=array(
        "name"=>($name),
        "applicant_photo"=>($applicant_photo),
        "course"=>($course),
        "school"=>($school),
        "address"=>($address),
        "contactnumber"=>($contactnumber),
        "tel_number"=>($tel_number),
        "email"=>($email),
        "fb_link"=>($fb_link),
        "scholar_id"=>($scholar_id),
        "school_id"=>($school_id),
        "school_year"=>($school_year),
        "year_level"=>($year_level),
        "entitlement"=>($entitlement),
    );
}


echo json_encode($response);

?>