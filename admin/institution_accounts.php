<?php
session_start();
require_once("../db/databaseConnection.php");
include("php_operation/sessioncheck.php");



?>
<!DOCTYPE html>
<html lang="en">
  
<?php include 'components/links.php'; ?>


<body >
<div>
   <?php include 'components/navbar_payment.php'; ?> 
 
  <div class="content"> 
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Institution Accounts</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="institution_accounts.php">Institution Accounts</a></li> 
            </ol>
          </div> 
        </div> 
      </div> 
    </div>
     
      <div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h2 class="card-title" id="titleName"> List of Institution Accounts</h2>
                
              </div>
              <div class="card-body">
              
                <div class="row">
             
                  <div class="col-sm-12"> 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblIns" > 
                    <thead>
                      <tr>               
                      <th>#</th> 
                      <th>Name</th> 
                      <th>Mobile</th>
                      <th>Phone</th>
                      <th>Facebook</th>
                      <th>Email</th>
                      <th>Username</th>
                      <th>School</th> 
                      </tr>
                    </thead>
                    <tbody> 
                    </tbody>
                  </table>
                  </div>
                
                </div>
                <div class="row ">
                          <div class="col-12">
                         
                            <button type="button" id="btnAddIns" class="btn btn-outline-success"><i class="fas fa-plus-circle mr-2"></i> Add New Account</button>
                           
                       
                         </div>
                         
                         
                        
                     
                      </div>
             
              </div>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->
               <!-- row-->
            </div>
            <!-- container-fluid--> 
            <?php include 'components/modal_admin.php'; ?>
          </div>
           <!-- content-->
        </div>
      </div>
    </div>
  
  <?php include 'components/footer_payment.php'; ?>
  <?php include 'components/aside.php'; ?>

</div>
<!-- ./wrapper -->
<?php include 'components/scripts.php'; ?>

<script> 

//get notif
checkParams(); 

function checkParams(){
  var data = {'display': "all"};
  
  getInsData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getInsData(data){ 

  restartDatatable("#tblIns");
  $.ajax({
       type: "POST",
       url: "php_operation/institutioncode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setInsData(response);
        else{
          $("#tblIns tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setInsData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var name = response[i].name; 
        var email = response[i].email; 
        var mobile = response[i].mobile; 
        var phone = response[i].telephone; 
        var facebook = response[i].fblink; 
        var school = response[i].school_name; 
        var username = response[i].username; 
         

        var dataVal = setData(id);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>'; 
        col+='<td> '+ name +' </td>';
        col+='<td> '+ mobile +' </td>';
        col+='<td> '+ phone +' </td>';
        col+=(facebook!='N/A')?'<td> <a class="btn btn-outline-warning btn-sm" href="'+facebook+'" target="_blank"><i class="fas fa-link"></i> Open Link</a> </td>':'<td>N/A</td>';
        col+='<td> '+ email +' </td>';
        col+='<td> '+ username +' </td>';
        col+='<td> '+ school +' </td>'; 
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblIns tbody").append(col); 
      initDatatableNormal("#tblIns");
    }
 
    function setOption(data){
        var col="";
        
        col+='<button class="btn btn-outline-danger btn-sm" id="btnDelete" "'+data+'" ><i class="fas fa-trash"></i></button> '; 
    
        return col;
    }
    function setData(id){
      var col="";
      col+=' data-id="'+id+'" ';  
      return col;
    }
  
 
    $(document).on('click', '#btnDelete', function () {
  
        var id= $(this).data('id');
        var values = { 
        "display": "delete",
        "id": id
        }

        dialog("question",
        "Are you sure you want to delete this account?",
        "This will not undo any changes in the database",
        values,
        "delete" );

      });
     



  function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) { 
      if(type == "add_ins") addIns(values);    
      if(type == "delete") deleteIns(values);     
      

  }
  });
}
 
function addIns(values){
  $.ajax({
    type: "POST",
    url: "php_operation/admincode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error; 

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
     showAlert('success','Success','New Institution Account Added!');
        
          

      } 
    }
  });
}
  
function deleteIns(values){
  $.ajax({
    type: "POST",
    url: "php_operation/institutioncode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error; 

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
     showAlert('success','Success',' Alumni Account Deleted!');
        
          

      } 
    }
  });
}

  
$(document).on('click', '#btnAddIns', function () {
    
    $('#modalAddIns').modal('show');
    
  });
 
  $(document).on('click', '#btnSaveIns', function () {
       var school_id = $('#school_id').val(); 
       var fname = $('#txtFname_i').val(); 
       var mname = $('#txtMname_i').val();  
       var lname = $('#txtLname_i').val();  
       var extension = $('#txtExt_i').val();  
       var mobile = $('#txtMobile_i').val();  
       var telephone = $('#txtTelephone_i').val();  
       var email = $('#txtEmail_i').val();  
       var fb = $('#txtFb_i').val();  
       var username = $('#txtUsername_i').val();  
       var password = $('#txtPassword_i').val();  
       var cpassword = $('#txtCPassword_i').val();  
    
       if(fname==''){
          showAlert('error','Error','Please enter the first name.');
          return;
        }  
       if(lname==''){
          showAlert('error','Error','Please enter the lastname.');
          return;
        }  
       if(school_id==''){
          showAlert('error','Error','Please select the school.');
          return;
        }  
       if(mobile==''){
          showAlert('error','Error','Please enter the mobile.');
          return;
        }  
       if(email==''){
          showAlert('error','Error','Please enter the email address.');
          return;
        }  
       if(fb==''){
          showAlert('error','Error','Please enter the facebook link.');
          return;
        }  
       if(password==''){
          showAlert('error','Error','Please enter the password.');
          return;
        }  
       if(cpassword==''){
          showAlert('error','Error','Please enter the confirm password.');
          return;
        }  
        if(cpassword!=password){
          showAlert('error','Error','Both passwords must be the same.');
          return;
        }  
        var school_name = $('#school_id').select2('data')[0].text;
      var values = {
     "school_id": school_id,
     "school_name": school_name,
     "fname": fname,
     "mname": mname,
     "lname": lname,
     "extension": extension,
     "mobile": mobile,
     "telephone": telephone,
     "email": email,
     "fb": fb,
     "username": username,
     "password": password,
     "display": "add_ins"
   }
    dialog("question",
      "Are you sure you want to add a new institution account?",
      "This will add new entry in the database",
      values,
      "add_ins" );
    
    
  });
</script>
 </body>
</html>
