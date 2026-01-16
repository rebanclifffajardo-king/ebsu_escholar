<?php 

require_once("../../db/databaseConnection.php"); 

$response=array();
session_start();  

$display=mysqli_real_escape_string($conn,$_POST['display']);
$display="predict";
if($display=="scholarship") $response = getScholarship();    
if($display=="predict") $response = getScholarshipFlask();    

echo json_encode($response);
function getScholarship(){
    global $conn;
    $addressid=mysqli_real_escape_string($conn,$_POST['addressid']);
    $district=mysqli_real_escape_string($conn,$_POST['district']);
    $barangay=mysqli_real_escape_string($conn,$_POST['barangay']);
    $indiradio=mysqli_real_escape_string($conn,$_POST['indiradio']);
    $diffabledradio=mysqli_real_escape_string($conn,$_POST['diffabledradio']);
    $tribu=mysqli_real_escape_string($conn,$_POST['tribu']);
    $pungkol=mysqli_real_escape_string($conn,$_POST['pungkol']);
    $schoolnames=mysqli_real_escape_string($conn,$_POST['schoolnames']);
    $schoolname_text=mysqli_real_escape_string($conn,$_POST['schoolname_text']);
    $course=mysqli_real_escape_string($conn,$_POST['course']);
    $course_text=mysqli_real_escape_string($conn,$_POST['course_text']);

    $sql="SELECT * FROM tbl_scholarship ";
    $query=$conn->query($sql); 
    while($row=$query->fetch_assoc()){
        $id = $row['id'];
        $scholarship = $row['title'];
        $status = $row['apply_status'];
    

        $response[]=array(
            "id"=>($id),
            "scholarship"=>($scholarship),
            "status"=>($status)
        );
    }
 
      return $response;
  } 
function getScholarshipFlask(){
    global $conn;
    $addressid=mysqli_real_escape_string($conn,$_POST['addressid']);
    $district=mysqli_real_escape_string($conn,$_POST['district']);
    $barangay=mysqli_real_escape_string($conn,$_POST['barangay']);
    $indiradio=mysqli_real_escape_string($conn,$_POST['indiradio']);
    $diffabledradio=mysqli_real_escape_string($conn,$_POST['diffabledradio']);
    $tribu=mysqli_real_escape_string($conn,$_POST['tribu']);
    $pungkol=mysqli_real_escape_string($conn,$_POST['pungkol']);
    $schoolnames=mysqli_real_escape_string($conn,$_POST['schoolnames']);
    $schoolname_text=mysqli_real_escape_string($conn,$_POST['schoolname_text']);
    $course=mysqli_real_escape_string($conn,$_POST['course']);
    $course_text=mysqli_real_escape_string($conn,$_POST['course_text']);
        
    $ch = curl_init();
    $url = "http://127.0.0.1:5000/result";   
  /*
$parameters = array(
    'course' => 'Bachelor in Secondary Education Major in English', 
    'school' => 'Holy Cross of Davao College',
    'district' => 'District 3',  
    'indigent' => 'Yes',  
    'pwd' => 'No'
);
  */
    $parameters = array(
        'course' => $course_text, 
        'school' => $schoolname_text,
        'district' => $district,  
        'indigent' => $indiradio,  
        'pwd' => $diffabledradio
    );

    
    $data = http_build_query($parameters);

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    if($e = curl_error($ch)){
        echo $e;
    }else{

        $decoded = json_decode($response);
        $encoded = json_encode($decoded);
        //print_r($decoded);
       // print_r($encoded);
        //echo ($decoded);
        

    }

    curl_close($ch);
    return fetchSchInfo($decoded);
  } 

  function fetchSchInfo($scholarships){
    $scholarship_list = (array) $scholarships;
    $response = array();
    
    foreach ($scholarship_list as $name) {
        $schResult = getSchName($name);
        $response[]=array(
            "id"=>($schResult['id']),
            "status"=>($schResult['status']),
            "scholarship"=>($name)
        );
      }
      
      return $response;
      
   
}
  function getSchName($name){
    global $conn;
    $sch_arr = array();
    $sch_arr['id'] = '-';
    $sch_arr['status'] = '-';

    $sql = " SELECT *  FROM tbl_scholarship WHERE title='$name' ";
    $query = $conn->query($sql);
    while($row = $query->fetch_assoc()){
        $sch_arr['id'] = $row["id"];
        $sch_arr['status'] = $row["apply_status"];
    }
    return $sch_arr;
  
}

?>