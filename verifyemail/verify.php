<?php
require_once("../db/databaseConnection.php");
require_once("user_class.php");
session_start();

$userid = $_GET['userid'];

$sql = "SELECT * FROM verifytbl WHERE user_id='$userid' ";
$query = $conn->query($sql);
$row = $query->num_rows;

if($row){
  //  echo " verified!<br/>";
  getRegDetails($conn, $userid);
}else{
    header("location: verify_error.php");

}


function getRegDetails($cn, $id){
    global $conn;
    $sql = "SELECT * FROM tbl_tmp_reg_account WHERE id='$id' ";
    $query = $conn->query($sql);
    while($row = $query->fetch_assoc()){
        $user = new User();
        $user->firstname = $row['firstname'];
        $user->middlename = $row['middlename'];
        $user->lastname = $row['lastname'];
        $user->extension = $row['extension'];
        $user->mobile_number = $row['mobile_number'];
        $user->tel_number = $row['tel_number'];
        $user->email = $row['email'];
        $user->fb_link = $row['fb_link'];
        $user->username = $row['username'];
        $user->password = $row['password'];

        insertToUser($cn, $user,$id);

    }

}
function insertToUser($conn, $user,$id){

    $sql="INSERT INTO tbl_user_account(firstname,middlename,lastname,extension,mobile_number,tel_number,email,fb_link,username,password) 
    VALUES('$user->firstname',
           '$user->middlename',
           '$user->lastname',
           '$user->extension',
           '$user->mobile_number',
           '$user->tel_number',
           '$user->email',
           '$user->fb_link',
           '$user->username',
           '$user->password')";
     
     $query=$conn->query($sql);
     if($query){
       
        deleteTmpReg($conn, $id,'verifytbl','user_id');
        deleteTmpReg($conn, $id,'tbl_tmp_reg_account','id');
       // echo " registration complete, please login your account.<br/>";
       header("location: verify_complete.php");
     }else{
       // echo " registration failed, please try again.";
        header("location: verify_error.php");
     }

}

function deleteTmpReg($conn, $id,$table,$column){
    $sql = "DELETE FROM $table WHERE $column='$id' ";
    $query = $conn->query($sql);
}


?>
