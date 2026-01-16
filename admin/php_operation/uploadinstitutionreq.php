
<?php
//PHP part
require_once("../../db/databaseConnection.php"); 
require_once("classes.php");
require_once('uploadblob.php');

$response=array();
session_start();
date_default_timezone_set('Asia/Manila');
$date_=date('Y-m-d H:i:s');
$response_stat = 'success';
$response_err = '';

$file_names = $_FILES["docfile"]["name"];
$doc_names = $_POST["docnames"];
$req_id = $_POST["req_id"];
$comments = $_POST["comments"];

$absolute_destination = "../../img/institution_submission/".$req_id;
//add directory

if(!file_exists($absolute_destination)){ 
  mkdir($absolute_destination,0777,true);
}
$absolute_destination.= "/"; //add slash for directory path



for ($i = 0; $i < count($file_names); $i++) {
   $docname=$doc_names[$i];
   $docname=str_replace(' ', '', $docname);
   $file_name=$file_names[$i];
   
   #$tmp = (explode(".", $file_name));
   #$extension = end($tmp);
   $extension=strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
   $original_file_name = pathinfo($file_name, PATHINFO_FILENAME);
  // $file_url = $original_file_name . "-" . date("YmdHis") . "." . $extension;
   $file_url = $docname . "-" . date("YmdHis") . "." . $extension;

  $filetemp = $_FILES["docfile"]["tmp_name"][$i];


  $filepath =$filetemp;
  $storageAccountname = "ebsublob"; 
  $containerName = "ebsu";
  $blobName = "institution_submission/".$req_id."/".$file_url;
  $URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
  $accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
  uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);

  // move_uploaded_file($_FILES["docfile"]["tmp_name"][$i], $absolute_destination . $file_url);
 
 
 

 $reqsub = new tbl_inst_file_req_sub();
 $reqsub->req_id = $req_id;
 $reqsub->docname = $docname;
 $reqsub->filename = $req_id."/".$file_url;
 $reqsub->submit_date = $date_;
 $reqsub->comments = $comments;

 $save_stat = saveDB($conn, $reqsub);
 

}



$update_stat = updateDB($conn, $reqsub);

if($update_stat<>''){
  $response_stat = 'error';
  $response_err.= $update_stat;
}
if($save_stat<>''){
  $response_stat = 'error';
  $response_err.= $save_stat;
}

$response[]=array(
  "status"=>($response_stat),
   "error"=>($response_err)
  );
  
echo json_encode($response);

/* ------------------ functions ------------------ */

function saveDB($conn, $reqsub){
try{
  $sql="INSERT INTO tbl_inst_file_req_sub(req_id,docname,filename,submit_date) 
        VALUES ('$reqsub->req_id', 
                '$reqsub->docname', 
                '$reqsub->filename', 
                '$reqsub->submit_date')";
  $query=$conn->query($sql); 

  if($query) return '';

}catch(Exception $e) {
  $error = 'Message: ' .$e->getMessage();
  return $error;
}

}

function updateDB($conn, $reqsub){
try{    
  $sql="UPDATE tbl_inst_req 
        SET submit_date='$reqsub->submit_date', 
        comments='$reqsub->comments',
        status='submitted' 
        WHERE id='$reqsub->req_id' ";
  $query=$conn->query($sql); 
  if($query) return '';

}catch(Exception $e) {
  $error = 'Message: ' .$e->getMessage();
  return $error;
}

}

?>