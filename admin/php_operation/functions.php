<?php 

require_once("classes.php");
function getUserDataStud($id){
	global $conn;
	  $user = new User();
  
	  $sql = " SELECT *  FROM tbl_user_account WHERE id='$id' ";
  
	  $query = $conn->query($sql);
	  while($row = $query->fetch_assoc()){
  
         $user->id = $row["id"];
         $user->username = $row["username"];
         $user->firstname = $row["firstname"];
         $user->middlename = $row["middlename"];
         $user->lastname = $row["lastname"];
         $user->extension = $row["extension"];
         $user->name = $user->firstname. " ".$user->lastname;
         $user->mobile_number = checkNull($row["mobile_number"]);
         $user->mobile_number =($user->mobile_number<>'N/A')?substr($user->mobile_number, 2):$user->mobile_number; 
         $user->tel_number = checkNull($row["tel_number"]);
         $user->email = checkNull($row["email"]);
         $user->fb_link = checkNull($row["fb_link"]);
         $user->picprofile = checkNullPic($row["picprofile"]);
         $user->numofscholar = ($row["numofscholar"]);
         $user->submit_date='N/A'; 
         $user->submit_type='NOT SUBMITTED YET'; 
         $user->scholarship='N/A'; 
        
       //  if($user->numofscholar>0){
          $schResult = checkScholarStat($user->id);
          $user->submit_date =($schResult['date']<>'N/A')?convertDateFormat($schResult['date']):'N/A';
          $user->submit_type = checkStat($schResult['type']);
          $user->scholarship = $schResult['scholarship'];
          $user->scholarship_id = $schResult['scholarship_id'];
     //    }
        
           
  
	  }
  
	  return $user;
  
  
  }
function getUserDataIns($id){
	global $conn;
	  $institution = new Institution();
  
	  $sql = " SELECT *  FROM tbl_inst_accnt WHERE id='$id' ";
  
	  $query = $conn->query($sql);
	  while($row = $query->fetch_assoc()){
  
      $institution->id = $row["id"];
      $institution->username = $row["username"];
      $institution->firstname = $row["firstname"];
      $institution->middlename = $row["middlename"];
      $institution->lastname = $row["lastname"];
      $institution->extension = $row["extension"];
      $institution->name = $institution->firstname. " ".$institution->lastname;
      $institution->mobile_number = checkNull($row["mobile_number"]);
      $institution->mobile_number =($institution->mobile_number<>'N/A')?substr($institution->mobile_number, 2):$institution->mobile_number; 
      $institution->tel_number = checkNull($row["tel_number"]);
      $institution->email = checkNull($row["email"]);
      $institution->fb_link = checkNull($row["fb_link"]);
      $institution->picprofile = checkNullPic($row["picprofile"]);
      $institution->schoolname = ($row["schoolname"]);
      $institution->school_id = ($row["school_id"]);
      $institution->tot_stud = getTotalStud($row["school_id"]);
       
           
  
	  }
  
	  return $institution;
  
  
  }
  function checkStat($status){
    $type = '';
    if($status=='') $type = 'PENDING';
    if($status=='qualified') $type = 'QUALIFIED';
    if($status=='disqualified') $type = 'DISQUALIFIED';
    if($status=='approved') $type = 'APPROVED';
    if($status=='graduated') $type = 'GRADUATED';
    if($status=='lapse LOA') $type = 'LAPSED LOA';
    return $type;
   }
  function convertDateFormat($date_){
    $date=date_create($date_);
      return   date_format($date,"M j, Y");
   }
  function checkNullPic($value){
    $path =  'img/user_avatar.png';
    $url = "https://ebsublob.blob.core.windows.net/ebsu/profile_pic/".$value;
    $header_response = get_headers($url);
    if ($header_response) {
        if ( strpos( $header_response[0], "404" ) !== false ){
            // FILE DOES NOT EXIST
              $path =  'img/user_avatar.png';
        }else{
          // FILE EXISTS!!
          $path =  $url;
        }
    }else {
      $path =  'img/user_avatar.png';
    }
    return $path; 
  //return (file_exists('ebsublob.blob.core.windows.net/ebsu/profile_pic/'.$value) && $value<>null && $value<>'')?'img/profile_pic/'.$value:'img/user_avatar.png';
  }
  function checkNull($value){
    return ($value<>null && $value<>'')?$value:'N/A';
  }
  
function checkScholarStat($id){
	global $conn;
  
	 $submit= array();
   $submit['date'] = 'N/A';
    $submit['type'] = 'NOT YET SUBMITTED';
    $submit['scholarship'] = 'N/A';
    $submit['scholarship_id'] = '';
	
	  $sql = " SELECT a.dateofFiling,a.qualification, b.title, a.typeofForm
      FROM tbl_applicant_personal_info a 
      INNER JOIN tbl_scholarship b ON a.typeofForm=b.id
       WHERE user_id='$id' ";
  
	  $query = $conn->query($sql);
	  while($row = $query->fetch_assoc()){
        $submit['date'] = $row["dateofFiling"];
        $submit['type'] = $row["qualification"];
        $submit['scholarship'] = $row["title"];
        $submit['scholarship_id'] = $row["typeofForm"];
   	
  
	  }
	  return $submit;
  
  
  }
function getTotalStud($id){
	global $conn;
	  $sql = " SELECT * FROM tbl_applicant_personal_info WHERE school_enroll='$id' AND qualification='approved' ";
	  $query = $conn->query($sql);
	  
	  return $query->num_rows;
  
  }
function getUserData($id){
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
   
  function checkUser($username){
    global $conn;

    $sql="SELECT * FROM tbl_user_account WHERE username='$username' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
 
    if($exist>0)return true;
    else return false;
    }
    
  function checkEmailUpdate($email,$id){
    global $conn;

    $sql="SELECT * FROM tbl_user_account WHERE email='$email' AND id<>'$id' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
 
    if($exist>0)return true;
    else return false;
    }
  function checkEmailUpdateIns($email,$id){
    global $conn;

    $sql="SELECT * FROM tbl_inst_accnt WHERE email='$email' AND id<>'$id' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
 
    if($exist>0)return true;
    else return false;
    }
    
  function checkEmail($email){
    global $conn;

    $sql="SELECT * FROM tbl_user_account WHERE email='$email' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
 
    if($exist>0)return true;
    else return false;
    }
  function checkCode($code,$userid){
    global $conn; 
    $sql="SELECT * FROM tbl_user_account WHERE code_forgotpass='$code' AND id='$userid' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
 
    if($exist>0)return true;
    else return false;
    }
    
  function checkExistUser($username,$password){
    global $conn;
	$correct_pass = false; 
    $sql="SELECT * FROM tbl_user_account WHERE username='$username' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
	while($row = $query->fetch_assoc()){
	 $correct_pass = password_verify($password, $row["password"]);	 
	 
	}
    
    if($exist>0 && $correct_pass)return true;
    else return false;
    }
  function checkExistUserIns($username,$password){
    global $conn;
	$correct_pass = false; 
    $sql="SELECT * FROM tbl_inst_accnt WHERE username='$username' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
	while($row = $query->fetch_assoc()){
	 $correct_pass = password_verify($password, $row["password"]);	 
	 
	}
    
    if($exist>0 && $correct_pass)return true;
    else return false;
    }

  function checkExist($username,$password){
    global $conn;
	$correct_pass = false;
	$activate = false;
    $sql="SELECT * FROM tbl_admin_account WHERE username='$username' ";
    $query=$conn->query($sql); 
    $exist = $query->num_rows;
	while($row = $query->fetch_assoc()){
	 $correct_pass = password_verify($password, $row["password"]);	 
	 $activate =($row["status"]=='Activated')?true:false;	 
	}
    
    if($exist>0 && $correct_pass && $activate)return true;
    else return false;
    }
  function checkPassword($id,$password){
      global $conn;
      $correct_pass = false; 
      $sql="SELECT * FROM tbl_user_account WHERE id='$id' ";
      $query=$conn->query($sql); 
      $exist = $query->num_rows;
      while($row = $query->fetch_assoc()){
      $correct_pass = password_verify($password, $row["password"]);	 

      }
      if($exist>0 && $correct_pass)return true;
      else return false;
    }
  function checkPasswordIns($id,$password){
      global $conn;
      $correct_pass = false; 
      $sql="SELECT * FROM tbl_inst_accnt WHERE id='$id' ";
      $query=$conn->query($sql); 
      $exist = $query->num_rows;
      while($row = $query->fetch_assoc()){
      $correct_pass = password_verify($password, $row["password"]);	 

      }
      if($exist>0 && $correct_pass)return true;
      else return false;
    }

    function getUserIdStud($username){
        global $conn; 
        $sql = "SELECT * FROM tbl_user_account WHERE username='$username'  ";
        $query=$conn->query($sql); 
        while($row=$query->fetch_assoc()){
            $id = $row['id'];
             
        }
        return $id;
    
    }
    function getUserIdIns($username){
        global $conn; 
        $sql = "SELECT * FROM tbl_inst_accnt WHERE username='$username'  ";
        $query=$conn->query($sql); 
        while($row=$query->fetch_assoc()){
            $id = $row['id'];
             
        }
        return $id;
    
    }
    function getUserId($username){
        global $conn; 
        $sql = "SELECT * FROM tbl_admin_account WHERE username='$username'  ";
        $query=$conn->query($sql); 
        while($row=$query->fetch_assoc()){
            $id = $row['id'];
             
        
    
        }
        return $id;
    
    }

    function getUserIdByEmail($email){
      global $conn; 
      $id ="";
      $sql = "SELECT * FROM tbl_user_account WHERE email='$email'  ";
      $query=$conn->query($sql); 
      while($row=$query->fetch_assoc()){
          $id = $row['id'];
          
      }
      return $id;
  
  }
    function deleteNotif(){
      global $conn;  
      $user_id = $_SESSION['id'];
      $sql = "DELETE FROM countnotiftbl_user WHERE user_id='$user_id' ";
      $query = mysqli_query($conn, $sql);
  
  }
    
?>