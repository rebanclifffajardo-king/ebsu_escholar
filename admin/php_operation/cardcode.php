<?php

session_start();
require_once("../../db/databaseConnection.php"); 
$response=array();

$display=mysqli_real_escape_string($conn,$_POST['display']);
  //$display="card";

 if($display=="card") $response = getCardInfo();   

 echo json_encode($response);
//functions ------------------------- 

function getCardInfo(){
  global $conn;
  $response=array();

   $sql = "CALL getcardinfo(@total_new,@tot_applicants,@tot_scholars,@tot_schools,@tot_alumni,@total_archive)";
   $sql1 = "SELECT @total_new as total_new, 
            @tot_applicants AS tot_applicants,
            @tot_scholars AS tot_scholars,
            @tot_schools AS tot_schools,
            @tot_alumni AS tot_alumni,
            @total_archive AS total_archive
            ";
   $query = mysqli_query($conn, $sql);
   $query = mysqli_query($conn, $sql1); 
   while($row = mysqli_fetch_assoc($query)){

    $total_new =  $row["total_new"];
    $tot_applicants =  $row["tot_applicants"];  
    $tot_scholars =  $row["tot_scholars"];  
    $tot_schools =  $row["tot_schools"];  
    $tot_alumni =  $row["tot_alumni"];  
    $total_archive =  $row["total_archive"];  

    $response[]=array(
      "total_new"=>($total_new),
      "tot_applicants"=>($tot_applicants),
      "tot_scholars"=>($tot_scholars),
      "tot_schools"=>($tot_schools),
      "tot_alumni"=>($tot_alumni),
      "total_archive"=>($total_archive)
     );

   }
   return $response;
} 