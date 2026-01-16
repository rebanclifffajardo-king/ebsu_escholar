<?php 
require_once("../../db/databaseConnection.php"); 
 

$response=array();
session_start();  

$req_id = $_POST['req_id'];
//$req_id = '2';

 

$sql="SELECT * FROM tbl_inst_file_req_sub WHERE req_id='$req_id'";
$query=$conn->query($sql); 
while($row=$query->fetch_assoc()){
    $id = $row['id'];
    $req_id = $row['req_id'];
    $docname = $row['docname'];
    $filename = $row['filename'];
    //$filename= '../../img/institution_submission/'. $filename;
    $submit_date = $row['submit_date']; 


    $response[]=array(
        "id"=>($id),
        "req_id"=>($req_id),
        "docname"=>($docname),
        "filename"=>($filename),
        "submit_date"=>($submit_date), 
    );
}


echo json_encode($response);

?>