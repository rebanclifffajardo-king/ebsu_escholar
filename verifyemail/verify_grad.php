<?php
require_once("../dbconfig.php");
require_once("user_class.php");
session_start();

$userid = $_GET['userid'];

$sql = "SELECT * FROM verify_grad_tbl WHERE user_id='$userid' ";
$query = $cn->query($sql);
$row = $query->num_rows;

if($row){
  //  echo " verified!<br/>";
  getRegDetails($cn, $userid);
}else{
    header("location: verify_error.php");

}


function getRegDetails($cn, $id){
    $sql = "SELECT * FROM tbl_tmp_graduate_accnt WHERE id='$id' ";
    $query = $cn->query($sql);
    while($row = $query->fetch_assoc()){
        $grad = new Graduate();
        $grad->firstname = $row['firstname'];
        $grad->middlename = $row['middlename'];
        $grad->lastname = $row['lastname'];
        $grad->ext = $row['ext'];
        $grad->address = $row['address'];
        $grad->mobile = $row['mobile'];
        $grad->telephone = $row['telephone'];
        $grad->email = $row['email'];
        $grad->fblink = $row['fblink'];
        $grad->username = $row['username'];
        $grad->password = $row['password'];
        $grad->school = $row['school'];
        $grad->course = $row['course'];
        $grad->year_started = $row['year_started'];
        $grad->year_graduated = $row['year_graduated'];
        $grad->scholarship = $row['scholarship'];
        $grad->employer = $row['employer'];
        $grad->position = $row['position'];
        $grad->no_of_years = $row['no_of_years'];
        

        insertToUser($cn, $grad,$id);

    }

}
function insertToUser($cn, $grad,$id){

    $sql="INSERT INTO tbl_graduate_accnt(firstname,middlename,lastname,ext,address,mobile,telephone,email,fblink,username,password,school,course,year_started,year_graduated,scholarship,employer,position,no_of_years) 
    VALUES('$grad->firstname',
           '$grad->middlename',
           '$grad->lastname',
           '$grad->ext',
           '$grad->address',
           '$grad->mobile',
           '$grad->telephone',
           '$grad->email',
           '$grad->fblink',
           '$grad->username',
           '$grad->password',
           '$grad->school',
           '$grad->course',
           '$grad->year_started',
           '$grad->year_graduated',
           '$grad->scholarship',
           '$grad->employer',
           '$grad->position',
           '$grad->no_of_years')";
 
     
     $query=$cn->query($sql);
     if($query){
       
        deleteTmpReg($cn, $id,'verify_grad_tbl','user_id');
        deleteTmpReg($cn, $id,'tbl_tmp_graduate_accnt','id');
       // echo " registration complete, please login your account.<br/>";
       header("location: verify_complete.php");
     }else{
       // echo " registration failed, please try again.";
        header("location: verify_error.php");
     }

}

function deleteTmpReg($cn, $id,$table,$column){
    $sql = "DELETE FROM $table WHERE $column='$id' ";
    $query = $cn->query($sql);
}


?>
