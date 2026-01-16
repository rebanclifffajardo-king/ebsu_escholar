<?php
/*

$server = "localhost";
$username = "rayedban";
$password = "Rebancliff3$";
$db = "dbstep";
$conn = new mysqli(
  $server,
            $username,
            $password,
  $db);

if($conn->connect_error){
die("Connection Failed: " . $conn->connect_error);
}
*/
$server = "localhost";
$username = "root";
$password = "";
$db = "dbstep";

$conn = mysqli_connect($server, $username, $password, $db);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

//echo "database connected";
 


?>
