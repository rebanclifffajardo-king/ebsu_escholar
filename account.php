<?php
session_start();
require_once 'db/databaseConnection.php';
require_once 'main_components/links.php';
require_once 'admin/php_operation/sessioncheck_user.php';
if($user==null || $_SESSION['type']<>'user' || !isset($_SESSION['type']) ) header('location: index.php');

?>

<!DOCTYPE html>
<html lang="en">




<body class="hold-transition layout-top-nav">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>

    <!-- Main content -->
    <div class="content">
      <div class="container" >
        <div class="row">
        <div class="col-sm-3">
        <input type="hidden"  id="userID_sess" value="<?php echo $user->id; ?>">
            <!-- Profile Image -->
          
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center"> 
                  <img class="profile-user-img img-fluid img-circle"
                      src="<?php echo $user->picprofile; ?>"
                      alt="User profile picture">
                      <br/>
                      <button type="button" class="btn btn-default bg-gradient-default btn-xs" href="#"  data-toggle="modal" data-target="#modalChangePic"> <i class="fas fa-pencil-alt"></i>  Edit Picture</button>

                </div>

                <h3 class="profile-username text-center"><?php echo $user->name; ?> </h3>
                <p class="text-muted text-center">Student</p>

              
                <ul class="list-group list-group-unbordered mb-3">
                  <li class="list-group-item">
                    <span>Date Submitted</span> <b class="float-right"><?php echo $user->submit_date; ?> </b>
                  </li>
                  <li class="list-group-item">
                    <span>Status</span> <b class="float-right"><?php echo $user->submit_type; ?> </b>
                  </li>
                  <?php if($user->scholarship<>'N/A'){
                    ?>
                  <li class="list-group-item text-center">
                   <a  href="#"><strong>SUBMITTED</strong></a>
                   <br>
                   <div class="d-grid">
                   <a class="btn btn-outline-success btn-sm" href="form_update_student.php?id=<?php echo $user->scholarship_id; ?>">View Application <i class="fa fa-eye ml-1"></i></a>
      
                    <button type="button" class="btn btn-outline-info btn-sm my-2" id="btnInfo" > Print&nbsp;<i class="fas fa-print"></i></button>
    
                  </div>
                 
               
                   </li>
                    <?php
                    } 
                    ?>
                   
                </ul>

               
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card --> 
            </div>
            <!-- /.col -->
          
          <div class="col-sm-9"> <!-- offset-1 -->
            <div class="card">
              <div class="card-body" id="divAccount">
              <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active " id="custom-content-below-myaccount-tab" data-toggle="pill" href="#custom-content-below-myaccount" role="tab" aria-controls="custom-content-below-myaccount" aria-selected="true"><i class="fas fa-info-circle mr-1"></i> My Account</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link " id="custom-content-below-update-tab" data-toggle="pill" href="#custom-content-below-update" role="tab" aria-controls="custom-content-below-update" aria-selected="false"><i class="fas fa-edit mr-1"></i> Update Account</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link " id="custom-content-below-password-tab" data-toggle="pill" href="#custom-content-below-password" role="tab" aria-controls="custom-content-below-password" aria-selected="false"><i class="fas fa-lock mr-1"></i> Change Password</a>
                </li>
               
          </ul>
          <hr/>
             <div class="tab-content mt-2" id="custom-content-below-tabContent">
                <div class="tab-pane fade show active text-justify m-2" id="custom-content-below-myaccount" role="tabpanel" aria-labelledby="custom-content-below-myaccount-tab">
               
                <div class="row">
                  <div class="col-sm-6">
                  <strong><i class="fas fa-user-circle mr-1"></i> Name</strong> 
                  <p class="text-muted">
                   <?php echo $user->name; ?>
                  </p> 
                  
                  <hr> 
                  <strong><i class="fas fa-mobile mr-1"></i> Mobile</strong>
                  <p class="text-muted"> <?php echo $user->mobile_number; ?> </p>
                  <hr>
                  <strong><i class="fas fa-phone mr-1"></i> Telephone</strong>
                  <p class="text-muted"> <?php echo $user->tel_number; ?> </p>
                  <hr>
                 
                    
                  </div>
                  <div class="col-sm-6">
                  <strong><i class="fas fa-envelope mr-1"></i> Email Address</strong>
                  <p class="text-muted">  <?php echo $user->email; ?>  </p>
                  <hr>
                  <strong><i class="fa fa-globe mr-1"></i> Facebook</strong>
                  <p class="text-muted"> <?php echo $user->fb_link; ?> </p>
                  <hr>
                  <strong><i class="fa fa-graduation-cap mr-1"></i> Scholarship</strong>
                  <p class="text-muted"> <?php echo $user->scholarship; ?> </p>
             
                  <hr>
                  

                  </div>
                 </div>
              
                </div>
                <div class="tab-pane  fade show  text-justify" id="custom-content-below-update" role="tabpanel" aria-labelledby="custom-content-below-update-tab">
                <input type="hidden" id="lblID" value="<?php echo $user->id; ?>">
                        
                <form class="form-horizontal">
                      <div class="form-group row">
                        <label for="lblName" class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-3">
                          <input type="text" class="form-control" id="lblFName" placeholder="First Name" value="<?php echo $user->firstname; ?>">
                        </div>
                        <div class="col-sm-3">
                          <input type="text" class="form-control" id="lblMName" placeholder="Middle Name" value="<?php echo $user->middlename; ?>">
                          <small>leave blank if none</small>
                        </div>
                        <div class="col-sm-3">
                          <input type="text" class="form-control" id="lblLName" placeholder="Last Name" value="<?php echo $user->lastname; ?>">
                        </div>
                        <div class="col-sm-1">
                          <input type="text" class="form-control" id="lblExt" placeholder="Ext." value="<?php echo $user->extension; ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="lblMobile" class="col-sm-2 col-form-label">Contact Number</label>
                        <div class="col-sm-5">
                          <input type="number" class="form-control" id="lblMobile" placeholder="Mobile Number" value="<?php echo $user->mobile_number; ?>">
                          <small>(10 digits only) start with 9.</small>
                        </div>
                        <div class="col-sm-5">
                          <input type="number" class="form-control" id="lblPhone" placeholder="Telephone Number" value="<?php echo ($user->tel_number=='N/A')?'':$user->tel_number; ?>">
                          <small>(7 digits only) leave blank if none</small>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="lblEmail" class="col-sm-2 col-form-label">Email Address</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="lblEmail" placeholder="Email Address" value="<?php echo $user->email; ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="lblFacebook" class="col-sm-2 col-form-label">Facebook</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="lblFacebook" placeholder="Facebook Link" value="<?php echo $user->fb_link; ?>">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="lblUsername" class="col-sm-2 col-form-label">Username</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="lblUsername" placeholder="Username" value="<?php echo $user->username; ?>" readonly>
                          <small> The username cant be changed.</small>
                        </div>
                      </div>
                      
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                           <button type="button" id="btnSaveAccDet"  class="btn btn-success">Save Changes</button>
                        </div>
                      </div>
                    </form>
                </div>
                
                <div class="tab-pane  fade show  text-justify" id="custom-content-below-password" role="tabpanel" aria-labelledby="custom-content-below-password-tab">
                <form class="form-horizontal">
                     
                      <div class="form-group row">
                        <label for="lblPass_old" class="col-sm-3 col-form-label">Enter old password</label>
                        <div class="col-sm-9">
                          <input type="password" class="form-control" id="lblPass_old" placeholder="Old Password" >
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="lblPass_new" class="col-sm-3 col-form-label">Enter new password</label>
                        <div class="col-sm-9">
                          <input type="password" class="form-control" id="lblPass_new" placeholder="New Password" >
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="lblPass_cnew" class="col-sm-3 col-form-label">Confirm password</label>
                        <div class="col-sm-9">
                          <input type="password" class="form-control" id="lblPass_cnew" placeholder="Confirm New Password" >
                        </div>
                      </div>
                     
                      <div class="form-group row">
                        <div class="offset-sm-3 col-sm-9">
                           <button type="button" id="btnSavePass"  class="btn btn-success">Save Changes</button>
                        </div>
                      </div>
                    </form>
                </div>

              </div>

               
              </div><!-- /.card -->
          </div>
          
        </div>
        <!-- /.row -->
        <?php include 'main_components/modal.php'; ?>
        
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

 

  <!-- Main Footer -->
  <?php include 'main_components/footer.php'; ?>

</div>
<!-- ./wrapper -->


<?php include 'main_components/scripts.php'; ?>

<script>
 bsCustomFileInput.init();  
 

function validateimage(input) {;
		var validExtensions = ['jpg','png','jpeg','gif','bmp','tif']; //array of valid extensions
		var fileName = input.files[0].name;
    
    $('#output').attr('src',window.URL.createObjectURL(input.files[0]));
		 
    }

$('#btnSavePic').on('click', function(e){
  var id = $("#lblID").val(); 
  var file_len = $('#file').get(0).files.length;


    
  if(file_len==0){
    showAlert('error','Error','Please select an image file!');
    return;
     } 


  var values = {
    "id": id,
    "file": file_len, 
    "display": 'update_image'
    }

    dialog("question",
      "Are you sure you want to change your profile picture?",
      "This will not undo any changes in the database",
      values,
      "update_image" );  
   
});

$('#btnSaveAccDet').on('click', function(e){
   //console.log('logged');
   var id = $("#lblID").val(); 
   var fname = $("#lblFName").val(); 
   var mname = $("#lblMName").val();  
   var lname = $("#lblLName").val();  
   var ext = $("#lblExt").val();  
   var mobile = $("#lblMobile").val();  
   var telephone = $("#lblPhone").val();  
   var email = $("#lblEmail").val();  
   var fb = $("#lblFacebook").val();  
      
   if(fname==""){
    showAlert('error','Error','Please enter your first name!');
    return;
     }  
    
   if(lname==""){
    showAlert('error','Error','Please enter your last name!');
    return;
     }  
   if(mobile==""){
    showAlert('error','Error','Please enter your mobile phone!');
    return;
     }  
   if(mobile.substring(0, 1)!="9"){
    showAlert('error','Error','The mobile phone must start with 9!');
    return;
    }  
     
   if(email==""){
    showAlert('error','Error','Please enter your email address!');
    return;
     }  
   if(fb==""){
    showAlert('error','Error','Please enter your facebook link!');
    return;
     }  


  var values = {
    "id": id,
    "fname": fname,
    "mname": mname,
    "lname": lname,
    "ext": ext,
    "mobile": mobile,
    "telephone": telephone,
    "email": email,
    "fb": fb,
    "display": 'update_user'
    }

    dialog("question",
      "Are you sure you want to update your information?",
      "This will not undo any changes in the database",
      values,
      "update_user" );

  
 });

$('#btnSavePass').on('click', function(e){
   //console.log('logged');
   var id = $("#lblID").val(); 
   var pass_old = $("#lblPass_old").val(); 
   var pass_new = $("#lblPass_new").val();  
   var pass_cnew = $("#lblPass_cnew").val();  
    
      
   if(pass_old==""){
    showAlert('error','Error','Please enter your old password!');
    return;
     }  
    
   if(pass_new==""){
    showAlert('error','Error','Please enter your new password!');
    return;
     }  
   if(pass_cnew==""){
    showAlert('error','Error','Please enter the confirm new password!');
    return;
     }  
    if(pass_cnew.length<6){
    showAlert('error','Error','The password must be atleast 6 characters!');
    return;
    }  
     
   if(pass_new!=pass_cnew){
    showAlert('error','Error','Both new passwords must be the same!');
    return;
     }  
    


  var values = {
    "id": id,
    "pass_old": pass_old,
    "pass_new": pass_new,
    "display": 'update_pass'
    }

    dialog("question",
      "Are you sure you want to update your password?",
      "This will not undo any changes in the database",
      values,
      "update_pass" );

  
 });

 
function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) {
      if(type == "update_user") updateUser(values); 
      if(type == "update_pass") updatePass(values); 
      if(type == "update_image")   uploadPics();
      

  }
  });
}

function updatePass(values){

  showLoading('Updating your password...');
    $.ajax({
      type: "POST",
      url: "admin/php_operation/logincode.php",
      data: values,
      dataType: 'JSON',
      success: function(response){
  
        var status = response[0].status;
        var error = response[0].error;
  
        if(status=="success")  showAlert('success','Success','You successfully updated your password!');
        if(status=="error")  showAlert('error','Error',error);
  
      }
  
 
    });
    

}
function updateUser(values){

  showLoading('Updating your account details...');
    $.ajax({
      type: "POST",
      url: "admin/php_operation/logincode.php",
      data: values,
      dataType: 'JSON',
      success: function(response){
  
        var status = response[0].status;
        var error = response[0].error;
  
        if(status=="success")  showAlert('success','Success','You successfully updated your account!');
        if(status=="error")  showAlert('error','Error',error);
  
      }
  
 
    });
    

}

function uploadPics(){
var id = $("#lblID").val(); 
var file = $('#file')[0].files[0]; 

var fdata = new FormData();
fdata.append('file',file);
fdata.append('id',id);
fdata.append('display','update_image');
uploadImage(fdata,'add');

}

var uploadImage = function (data,type) {
var xhr = new XMLHttpRequest();
xhr.open("POST", "admin/php_operation/logincode.php", true);
xhr.upload.addEventListener("progress", progressHandler, false);

xhr.addEventListener("load", completeHandler, false); 
xhr.addEventListener("error", errorHandler, false);
xhr.addEventListener("abort", abortHandler, false);
xhr.send(data);
};	
function progressHandler(event) {

$('#upload_status').text( "Uploading... please wait"); 
showLoading('Uploading images to server . Please wait...');

}
function completeHandler(event) {
var response = event.target.responseText;
var responseArray = JSON.parse(response); 
console.log(JSON.stringify(response));

var status = responseArray[0].status;
var error = responseArray[0].error;


if(status=="success"){ 
  showAlert('success','Success','New Image Added!'); 
  }else{
  showAlert('error','Error',error);
  }
} 

function errorHandler(event) {
  $('#upload_status').text("Upload Failed. Please check your internet connection or select another image. "); 
}

function abortHandler(event) {
  $('#upload_status').text("Upload Aborted.Please try again."); 
}

$(document).on('click', '#btnInfo', function () {
    var userid = $('#userID_sess').val();
    console.log("user id: "+ userid);
    getApplicantInfo(userid);
    $('#modalInfo').modal('show');
    
  });	
  function getApplicantInfo(userid){

var data = {
       'userid': userid,
       'display': "specific1"
       };

  $.ajax({
       type: "POST",
       url: "admin/php_operation/applicantcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){

          var len = response.length;
          var col="";
         

             for(var i=0; i<len; i++){
                    
                   
                   $("#infoImg").attr("src","https://ebsublob.blob.core.windows.net/ebsu/applicants_photo/"+response[i].applicant_photo);
                   $("#btnInfoViewGrade").attr("href","https://ebsublob.blob.core.windows.net/ebsu/cardphotos/"+response[i].card_photo);
                   
                  
                   $("#infoFileDate").html(response[i].date_submit);
                   $("#infoApproveDate").html(response[i].approval_date);

                   $("#infoName").html(response[i].name);
                   $("#infoAge").html(response[i].age);
                   $("#infoGender").html(response[i].gender);
                   $("#infoStatus").html(response[i].status);
                   $("#infoScholarship").html(response[i].scholarship);
                   $("#infoAddress").html(response[i].address);
                   $("#infoBarangay").html(response[i].barangay);
                   $("#infoDistrict").html(response[i].district);
                   $("#infoBirthdate").html(response[i].dateofbirth);
                   $("#infoBirthplace").html(response[i].placeofbirth);
                   $("#infoReligion").html(response[i].religion);
                   $("#infoMobile").html(response[i].contactnumber);
                   $("#infoTelephone").html(response[i].tel_number);
                   $("#infoIndi").html(response[i].indi_culture);

                   (response[i].indi_culture=="No")?$('#infoIC').hide():$('#infoIC').show();

                   $("#infoTribe").html(response[i].tribe);
                   $("#infoDisabled").html(response[i].typeofdisability);
                   $("#infoSchool").html(response[i].school);
                   $("#infoCourse").html(response[i].course);
                   $("#infoEmployed").html(response[i].employed);

                   (response[i].employed=="No")?$('#infoEmp').hide():$('#infoEmp').show();

                   $("#infoEmployer").html(response[i].employer);
                   $("#infoIncome").html(response[i].stdnt_annual_income);
                   $("#infoRecipient").html(response[i].receipant);
                   
                   $("#infoPrevSchool").html(response[i].elem_school);
                   $("#infoStrand").html(response[i].elem_degree);
                   $("#infoFrom").html(response[i].elem_dateofattendance_from);
                   $("#infoTo").html(response[i].elem_dateofattendance_to);
                   $("#infoAcad").html(response[i].elem_academhonors);
                  
                   $("#infoPrevSchool1").html(response[i].secondary_school);
                   $("#infoStrand1").html(response[i].secondary_degree);
                   $("#infoFrom1").html(response[i].secondary_dateofattendance_from);
                   $("#infoTo1").html(response[i].secondary_dateofattendance_to);
                   $("#infoAcad1").html(response[i].secondary_academhonors);
                
                   $("#infoPrevSchool2").html(response[i].tertiary_school);
                   $("#infoStrand2").html(response[i].tertiary_degree);
                   $("#infoFrom2").html(response[i].tertiary_dateofattendance_from);
                   $("#infoTo2").html(response[i].tertiary_dateofattendance_to);
                   $("#infoAcad2").html(response[i].tertiary_academhonors);
                  
                   $("#infoGrade").html(response[i].average);

                   $("#infofStat").html(response[i].f_status);
                   $("#infofName").html(response[i].f_name);
                   $("#infofAdd").html(response[i].f_address);
                   $("#infofOcc").html(response[i].f_occupation);
                   $("#infofEduc").html(response[i].f_educ_attainment);
                   $("#infofSalary").html(response[i].f_annual_salary);
                   $("#infofShare").html(response[i].f_share);
                   $("#infofDebts").html(response[i].f_other_debts);
                   $("#infoHome").html(response[i].home);
                   
                   
                   (response[i].home=="Rented")?$('#infoOwned').hide():$('#infoOwned').show();
                   $("#infoRented").text((response[i].home=="Owned")?'Price':'Monthly Payment');
                   
                   $("#infoYrPurchased").html(response[i].year_purchased);
                   $("#infoPayment").html(response[i].price);

                   $("#infomStat").html(response[i].m_status);
                   $("#infomName").html(response[i].m_name);
                   $("#infomAdd").html(response[i].m_address);
                   $("#infomOcc").html(response[i].m_occupation);
                   $("#infomEduc").html(response[i].m_educ_attainment);
                   $("#infomSalary").html(response[i].m_annual_salary);
                   $("#infomShare").html(response[i].m_share);
                   $("#infomDebts").html(response[i].m_other_debts);

                  
                   displayChildrenData(response[i].childrenData);


           }
          
 
        }

        });
      }

  function displayChildrenData(response){
    //console.log(response);
     var col = "";
    var len = response.length;
    var col="";
      for(var i=0; i<len; i++){
        //console.log(response[i].name);
        col+= '<tr>';
        col+= '<td>' + response[i].name + '</td>';
        col+= '<td>' + response[i].age + '</td>';
        col+= '<td>' + response[i].courseandyear + '</td>';
        col+= '<td>' + response[i].occupation + '</td>';
        col+= '</tr>';
      }
      $("#tblChildren tbody").html(col);
  }
  $(document).on('click', '#btnPrintApp', function () { 
  $('#btnInfoViewGrade').hide();

 $('#printViewInfo').printElement({
  css:'extend',
  title:'Applicant Form',
    });

    $('#btnInfoViewGrade').show();
    
    
  });
</script>
</body>
</html>
