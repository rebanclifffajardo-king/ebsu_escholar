<?php

session_start();
require_once("../../db/databaseConnection.php"); 
require_once("classes.php");
require_once("functions.php");
require_once('../../verifyemail/sendemail.php');
require_once('uploadblob.php');
 $response=array();

 $display=mysqli_real_escape_string($conn,$_POST['display']);
 //$display="admin";

 if($display=="admin") $response = loginAdmin();      
 if($display=="user") $response = loginUser();      
 if($display=="institution") $response = loginUserIns();      
 if($display=="update_user") $response = updateUser();      
 if($display=="update_user_ins") $response = updateUserIns();      
 if($display=="update_pass") $response = updatePass();      
 if($display=="update_pass_ins") $response = updatePassIns();      
 if($display=="update_image") $response = uploadImg();      
 if($display=="update_image_ins") $response = uploadImgIns();      
 if($display=="register_user") $response = register();      
 if($display=="forgotpass_user") $response = forgotpass_user();      
 if($display=="reset_pass") $response = resetpass_user();      

 echo json_encode($response);
 function resetpass_user(){
	global $conn;
	$userid=mysqli_real_escape_string($conn,$_POST['userid']);
	$code=mysqli_real_escape_string($conn,$_POST['code']);
	$password=mysqli_real_escape_string($conn,$_POST['password']);
	$password1=mysqli_real_escape_string($conn,$_POST['password1']);
	 
	if(!checkCode($code,$userid)){
		$status = "error";
		$error = "Invalid Code";
		$response[]=array(
		  "status"=>($status),
		  "error"=>($error)
		  );
		return $response;
	}
	

	$changecost=['cost' => 04];
	$cbpassword = password_hash($password, PASSWORD_BCRYPT, $changecost);
  
	$sql = "UPDATE tbl_user_account set password='$cbpassword' WHERE id='$userid'";
	$query = mysqli_query($conn,$sql);
	
	$status = "success";
	$error = "";


	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 
 function forgotpass_user(){
	global $conn;
	$email=mysqli_real_escape_string($conn,$_POST['email']);
	 
	if(!checkEmail($email)){
		$status = "error";
		$error = "No account is associated to this email address.";
		$response[]=array(
		  "status"=>($status),
		  "error"=>($error)
		  );
		return $response;
	}
	 
	$characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    $code = '';
    for ($i = 0; $i < 5; $i++){
      $code .= $characters[mt_rand(0, 61)];
    }
	$id = getUserIdByEmail($email);
	sendforgotpasswordEmail_user($email,$id,$code);

	$sql = "UPDATE tbl_user_account set code_forgotpass='$code' WHERE email='$email'";

	$query = mysqli_query($conn,$sql);
	

	$status = "success";
	$error = "";


	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 
  
 function register(){
	global $conn;
	$fname=mysqli_real_escape_string($conn,$_POST['fname']);
	$mname=mysqli_real_escape_string($conn,$_POST['mname']);
	$lname=mysqli_real_escape_string($conn,$_POST['lname']);
	$ext=mysqli_real_escape_string($conn,$_POST['ext']);
	$mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
	$telephone=mysqli_real_escape_string($conn,$_POST['telephone']);
	$email=mysqli_real_escape_string($conn,$_POST['email']);
	$fb=mysqli_real_escape_string($conn,$_POST['fb']);
	$username=mysqli_real_escape_string($conn,$_POST['username']);
	$pass=mysqli_real_escape_string($conn,$_POST['pass']);
	
	if(checkUser($username)){
		$status = "error";
		$error = "The username is already taken. Please choose another username";
		$response[]=array(
		  "status"=>($status),
		  "error"=>($error)
		  );
		return $response;
	}
	if(checkEmail($email)){
		$status = "error";
		$error = "The email address is already taken. Please choose another email";
		$response[]=array(
		  "status"=>($status),
		  "error"=>($error)
		  );
		return $response;
	}
	 
	$mobile = "63". $mobile;
	$changecost=['cost' => 04];
	$cbpassword = password_hash($pass, PASSWORD_BCRYPT, $changecost);
  
	$sql = "INSERT INTO tbl_tmp_reg_account(firstname,middlename,lastname,extension,mobile_number,tel_number,email,fb_link,username,password) 
									VALUES('$fname','$mname','$lname','$ext','$mobile','$telephone','$email','$fb','$username','$cbpassword')";
	$query = mysqli_query($conn,$sql);
	$insertid =mysqli_insert_id($conn);
	sendverificationTbl($conn, $insertid );
	sendverificationEmail($email,$insertid,$fname);
     

	$status = "success";
	$error = "";


	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 

 function uploadImg(){
	global $conn;
	$response=array(); 
  
	date_default_timezone_set('Asia/Manila');
	$date=date('Y-m-d');
	$id=($_POST['id']);
	
	$statstatus = "";
	$error = "";
  
	
	$name = $_FILES['file']['name'];
	$fileType = $_FILES['file']['type'];
	$temp_name  = $_FILES['file']['tmp_name']; 
	$allowed = array("image/jpeg", "image/gif", "image/png");
	$location = "../../img/profile_pic/";
	
	if(!in_array($fileType, $allowed)) {
		$statstatus = "error";
		$error = 'Only jpg, gif, and png files are allowed.';
	
	}
	else{
		$rand = substr(str_shuffle("1234567890abcdefghijklmnopqrstuvwxyz"), 0, 5);
		$ext = explode('.', $name);
		$newfilename = 'pic-'.$rand.'-'. date("YmdHis"). '.' . $ext[1];
		$finalpath = $location . $newfilename;
		

		//$filepath = realpath('profile_pic/sample.png');
		//$filepath = realpath('./blankpdf.pdf');
		// 
		$filepath =$_FILES["file"]["tmp_name"];
		$storageAccountname = "ebsublob"; 
		$containerName = "ebsu";
		$blobName = "profile_pic/".$newfilename;
		$URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
		$accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
		$uploadfile = uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);
		
		//$uploadfile = true;
		//if(move_uploaded_file($temp_name,$finalpath)){
		if($uploadfile){
		$statstatus = "success";
		$error = "";
		
		//$sql = " UPDATE tbl_user_account SET picprofile='$newfilename' WHERE id='$id' ";
		$sql = " UPDATE tbl_user_account SET picprofile='$newfilename' WHERE id='$id' ";
		$query = mysqli_query($conn,$sql);
		if($query){
		$statstatus = "success";
		$error = "";
		}
		}else{
		$statstatus = "error";
		$error = 'The image was not uploaded.';
		}
	}

/*
	$user = getUserDataStud($_SESSION['id']);
	$_SESSION['user'] = serialize($user); 
*/	
		$response[]=array(
		"status"=>($statstatus),
		"error"=>($error)
		);
	return $response;
	
  } 
 function uploadImgIns(){
	global $conn;
	$response=array(); 
  
	date_default_timezone_set('Asia/Manila');
	$date=date('Y-m-d');
	$id=($_POST['id']);
	
	$statstatus = "";
	$error = "";
	 
	
	$name = $_FILES['file']['name'];
	$fileType = $_FILES['file']['type'];
	$temp_name  = $_FILES['file']['tmp_name']; 
	$allowed = array("image/jpeg", "image/gif", "image/png");
	$location = "../../img/profile_pic/";
	
	if(!in_array($fileType, $allowed)) {
		$statstatus = "error";
		$error = 'Only jpg, gif, and png files are allowed.';
	
	}
	else{
 
		$rand = substr(str_shuffle("1234567890abcdefghijklmnopqrstuvwxyz"), 0, 5);
		$ext = explode('.', $name);
		$newfilename = 'pic-'.$rand.'-'. date("YmdHis"). '.' . $ext[1];
		$finalpath = $location . $newfilename;

		$filepath =$_FILES["file"]["tmp_name"];
		$storageAccountname = "ebsublob"; 
		$containerName = "ebsu";
		$blobName = "profile_pic/".$newfilename;
		$URL = "https://$storageAccountname.blob.core.windows.net/$containerName/$blobName";
		$accesskey = "qnLaBX02YATEJWAKp7n7ScFPWtGAT25/5WHre0za9anSwLygLp3MgY2NjCRDf3a5K8iG3qTbqdgx+ASt3TmdIg==";
		$uploadfile = uploadBlob($filepath, $storageAccountname, $containerName, $blobName, $URL, $accesskey);
		
	
		if($uploadfile){
	//	if(move_uploaded_file($temp_name,$finalpath)){
		$statstatus = "success";
		$error = "";
		
		$sql = " UPDATE tbl_inst_accnt SET picprofile='$newfilename' WHERE id='$id' ";
		$query = mysqli_query($conn,$sql);
		if($query){
		$statstatus = "success";
		$error = "";
		}
		}else{
		$statstatus = "error";
		$error = 'The image was not uploaded.';
		}
		 
	}

	$institution = getUserDataIns($_SESSION['id']);
	$_SESSION['institution'] = serialize($institution); 
	
		$response[]=array(
		"status"=>($statstatus),
		"error"=>($error)
		);
	return $response;
	
  } 
 function updatePass(){
	global $conn;
	$id=mysqli_real_escape_string($conn,$_POST['id']);
	$pass_old=mysqli_real_escape_string($conn,$_POST['pass_old']);
	$pass_new=mysqli_real_escape_string($conn,$_POST['pass_new']);
	 
	if(!checkPassword($id,$pass_old)){
		$status = "error";
		$error = "Your old password is incorrect!";
		$response[]=array(
		"status"=>($status),
		"error"=>($error)
		);
		return $response;
  
	}

	$changecost=['cost' => 04];
	$cbpassword = password_hash($pass_new, PASSWORD_BCRYPT, $changecost);
  
	$sql = "UPDATE tbl_user_account 
	SET password='$cbpassword'
		WHERE id='$id' ";
	$query = mysqli_query($conn,$sql);
	
	$status = "success";
	$error = "";
/*
	$user = getUserDataStud($_SESSION['id']);
	$_SESSION['user'] = serialize($user); 
*/
	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 
 function updatePassIns(){
	global $conn;
	$id=mysqli_real_escape_string($conn,$_POST['id']);
	$pass_old=mysqli_real_escape_string($conn,$_POST['pass_old']);
	$pass_new=mysqli_real_escape_string($conn,$_POST['pass_new']);
	 
	if(!checkPasswordIns($id,$pass_old)){
		$status = "error";
		$error = "Your old password is incorrect!";
		$response[]=array(
		"status"=>($status),
		"error"=>($error)
		);
		return $response;
  
	}

	$changecost=['cost' => 04];
	$cbpassword = password_hash($pass_new, PASSWORD_BCRYPT, $changecost);
  
	$sql = "UPDATE tbl_inst_accnt 
	SET password='$cbpassword'
		WHERE id='$id' ";
	$query = mysqli_query($conn,$sql);
	
	$status = "success";
	$error = "";
/*
	$institution = getUserDataIns($_SESSION['id']);
	$_SESSION['institution'] = serialize($institution); 
*/
	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 
  
 function updateUser(){
	global $conn;
	$id=mysqli_real_escape_string($conn,$_POST['id']);
	$fname=mysqli_real_escape_string($conn,$_POST['fname']);
	$mname=mysqli_real_escape_string($conn,$_POST['mname']);
	$lname=mysqli_real_escape_string($conn,$_POST['lname']);
	$ext=mysqli_real_escape_string($conn,$_POST['ext']);
	$mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
	$telephone=mysqli_real_escape_string($conn,$_POST['telephone']);
	$email=mysqli_real_escape_string($conn,$_POST['email']);
	$fb=mysqli_real_escape_string($conn,$_POST['fb']);
	
	 
	if(checkEmailUpdate($email,$id)){
		$status = "error";
		$error = "The email address is already taken. Please choose another email";
		$response[]=array(
		  "status"=>($status),
		  "error"=>($error)
		  );
		return $response;
	}

	$mobile = "63". $mobile;

	$sql = "UPDATE tbl_user_account 
	SET firstname='$fname',
		middlename='$mname',
		lastname='$lname',
		extension='$ext',
		mobile_number='$mobile',
		tel_number='$telephone',
		email='$email',
		fb_link='$fb'
		WHERE id='$id' ";
	$query = mysqli_query($conn,$sql);
	
	$status = "success";
	$error = "";

	$user = getUserDataStud($_SESSION['id']);
	$_SESSION['user'] = serialize($user); 

	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 
 function updateUserIns(){
	global $conn;
	$id=mysqli_real_escape_string($conn,$_POST['id']);
	$fname=mysqli_real_escape_string($conn,$_POST['fname']);
	$mname=mysqli_real_escape_string($conn,$_POST['mname']);
	$lname=mysqli_real_escape_string($conn,$_POST['lname']);
	$ext=mysqli_real_escape_string($conn,$_POST['ext']);
	$mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
	$telephone=mysqli_real_escape_string($conn,$_POST['telephone']);
	$email=mysqli_real_escape_string($conn,$_POST['email']);
	$fb=mysqli_real_escape_string($conn,$_POST['fb']);
	
	 
	if(checkEmailUpdateIns($email,$id)){
		$status = "error";
		$error = "The email address is already taken. Please choose another email";
		$response[]=array(
		  "status"=>($status),
		  "error"=>($error)
		  );
		return $response;
	}

	$mobile = "63". $mobile;

	$sql = "UPDATE tbl_inst_accnt 
	SET firstname='$fname',
		middlename='$mname',
		lastname='$lname',
		extension='$ext',
		mobile_number='$mobile',
		tel_number='$telephone',
		email='$email',
		fb_link='$fb'
		WHERE id='$id' ";
	$query = mysqli_query($conn,$sql);
	
	$status = "success";
	$error = "";

	$institution = getUserDataIns($_SESSION['id']);
	$_SESSION['institution'] = serialize($institution); 

	$response[]=array(
	  "status"=>($status),
	  "error"=>($error)
	  );
  
	
  return $response;

  } 

 function loginUser(){
	global $conn;

	$username=mysqli_real_escape_string($conn,$_POST['username']);
	$password=mysqli_real_escape_string($conn,$_POST['password']);
	
	
	$status = "";
	$error = "";
	 
	if($username=="" || $password==""){
		$status = "error";
		$error = "Empty Fields";
	}


	if(!checkExistUser($username,$password)){
		$status = "error";
		$error = "The Account Details doesn't exist. Please try again";

		$_SESSION['logged'] = '';
		unset($_SESSION['logged']);
	}
	 

	if($error==""){

		$_SESSION['logged'] = 'logged';
		$_SESSION['type'] = 'user';
		$_SESSION['id'] = (getUserIdStud($username));
		/*
		$user = getUserDataStud($_SESSION['id']);
		$_SESSION['user'] = serialize($user); 
	*/
		$status = "success_login";
		$error = "";
		

	
	}


	$response[]=array(
					"status"=>($status),
					"error"=>($error)
					);

	
		return $response;
  } 
 function loginUserIns(){
	global $conn;
	$username=mysqli_real_escape_string($conn,$_POST['username']);
	$password=mysqli_real_escape_string($conn,$_POST['password']);
	
	
	$status = "";
	$error = "";

	if($username=="" || $password==""){
		$status = "error";
		$error = "Empty Fields";
	}


	if(!checkExistUserIns($username,$password)){
		$status = "error";
		$error = "The Account Details doesn't exist. Please try again";

		$_SESSION['logged_ins'] = '';
		unset($_SESSION['logged_ins']);
	}

	if($error==""){

		$_SESSION['logged_ins'] = 'logged';
		$_SESSION['type'] = 'institution';
		$_SESSION['id'] = (getUserIdIns($username));
		/*
		$institution = getUserDataIns($_SESSION['id']);
		$_SESSION['institution'] = serialize($institution); 
	*/
		$status = "success_login_ins";
		$error = "";
		

	
	}


	$response[]=array(
					"status"=>($status),
					"error"=>($error)
					);

	
		return $response;
  } 
 function loginAdmin(){
	global $conn;
	$username=mysqli_real_escape_string($conn,$_POST['username']);
	$password=mysqli_real_escape_string($conn,$_POST['password']);
	
	
	$status = "";
	$error = "";


	if($username=="" || $password==""){
		$status = "error";
		$error = "Empty Fields";
	}


	if(!checkExist($username,$password)){
		$status = "error";
		$error = "The Account Details doesn't exist. Please try again";

		$_SESSION['logged'] = '';
		unset($_SESSION['logged']);
	}

	if($error==""){
		

		$_SESSION['logged'] = 'logged';
		$_SESSION['type'] = 'admin';
		$_SESSION['id'] = (getUserIdAdmin($username));
		$admin = getUserDataAdmin($_SESSION['id']);
		$_SESSION['admintype'] = $admin->admin_type;
	
		$status = "success";
		$error = "";
		

	
	}


	$response[]=array(
					"status"=>($status),
					"error"=>($error)
					);

	
		return $response;
  } 
  function getUserIdAdmin($username){
	global $conn; 
	$sql = "SELECT * FROM tbl_admin_account WHERE username='$username'  ";
	$query=$conn->query($sql); 
	while($row=$query->fetch_assoc()){
		$id = $row['id'];
		 
	

	}
	return $id;

}
  function getUserDataAdmin($id){
	global $conn;
	  $admin = new Administrator();
  
	  $sql = " SELECT *  FROM tbl_admin_account WHERE id='$id' ";
  
	  $query = $conn->query($sql);
	  while($row = $query->fetch_assoc()){
  
		  $admin->id = $row["id"];
		  $admin->username = $row["username"]; 
		  $admin->name = $row["name"];
		  $admin->status = $row["status"];
		  $admin->admin_type = $row["admin_type"];
  
		
  
	  }
  
	  return $admin;
  
  
  }

  function sendverificationTbl($conn, $user_id){
  
	date_default_timezone_set('Asia/Manila');
	$date=date('Y-m-d');
	$sql = "INSERT INTO verifytbl(user_id,date_,status) VALUES('$user_id','$date','pending')";
	$query = mysqli_query($conn,$sql);

  }
?>
