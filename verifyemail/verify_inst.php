<?php
require_once("../dbconfig.php");
require_once("user_class.php");
session_start();

$userid = $_GET['userid'];

$sql = "SELECT * FROM verify_inst_tbl WHERE user_id='$userid' ";
$query = $cn->query($sql);
$row = $query->num_rows;

if($row){
  //  echo " verified!<br/>";
  getRegDetails($cn, $userid);
}else{
    header("location: verify_error.php");

}


function getRegDetails($cn, $id){
    $sql = "SELECT * FROM tbl_inst_tmp_reg_account WHERE id='$id' ";
    $query = $cn->query($sql);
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
        $user->schoolname = $row['schoolname'];
        $user->school_id = $row['school_id'];

        insertToUser($cn, $user,$id);

    }

}
function insertToUser($cn, $user,$id){

    $sql="INSERT INTO tbl_inst_accnt(firstname,middlename,lastname,extension,mobile_number,tel_number,email,fb_link,username,password,schoolname,school_id) 
    VALUES('$user->firstname',
           '$user->middlename',
           '$user->lastname',
           '$user->extension',
           '$user->mobile_number',
           '$user->tel_number',
           '$user->email',
           '$user->fb_link',
           '$user->username',
           '$user->password',
           '$user->schoolname',
           '$user->school_id'
           )";
     
     $query=$cn->query($sql);
     if($query){
       
        deleteTmpReg($cn, $id,'verify_inst_tbl','user_id');
        deleteTmpReg($cn, $id,'tbl_inst_tmp_reg_account','id');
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
