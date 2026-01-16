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
            <h1 class="m-0 text-dark">Student Accounts</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="student_accounts.php">Student Accounts</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Student Accounts</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-verified" class="nav-link active" href="student_accounts.php"   >Verified Accounts </a></li>
                <li class="nav-item"><a  id="nav-unverified" class="nav-link"   href="student_accounts_unverified.php"  >Unverified Accounts</a></li> 

                </ul>
              <hr/>
                <div class="row">
             
                  <div class="col-sm-12"> 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblStudent" > 
                    <thead>
                      <tr>               
                      <th>#</th>
                      <th>Status</th>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Mobile</th>
                      <th>Phone</th>
                      <th>Facebook</th>
                      <th>Username</th>
                      <th>Option</th>
                      </tr>
                    </thead>
                    <tbody> 
                    </tbody>
                  </table>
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
  
  getStudentData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getStudentData(data){ 

  restartDatatable("#tblStudent");
  $.ajax({
       type: "POST",
       url: "php_operation/studentcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setStudentData(response);
        else{
          $("#tblStudent tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setStudentData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var name = response[i].name; 
        var email = response[i].email; 
        var mobile = response[i].mobile_number; 
        var phone = response[i].tel_number; 
        var facebook = response[i].fb_link; 
        var username = response[i].username; 
        var numofscholar = response[i].numofscholar; 
        var status = response[i].status; 

        var dataVal = setData(id,name,email,mobile,phone,facebook,username);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ setBadgeStatScholar(status)  +' </td>';
        col+='<td> '+ name +' </td>';
        col+='<td> '+ email +' </td>';
        col+='<td> '+ mobile +' </td>';
        col+='<td> '+ phone +' </td>';
        col+='<td> <a class="btn btn-outline-warning btn-sm" href="//'+facebook+'" target="_blank"><i class="fas fa-link"></i> Open Link</a> </td>';
        col+='<td> '+ username +' </td>';
        col+='<td> '+ setOption(dataVal) + ' </td>';  
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblStudent tbody").append(col); 
      initDatatableNormal("#tblStudent");
    }
 
    function setOption(data){
        var col="";
        
        col+='<button class="btn btn-outline-danger btn-sm" id="btnDelete" "'+data+'" ><i class="fas fa-trash"></i></button> '; 
        col+='<button class="btn btn-outline-warning btn-sm" id="btnReset" "'+data+'" ><i class="fas fa-unlock"></i></button> '; 
      
        return col;
    }
    function setData(id,name,email,mobile,phone,facebook,username){
      var col="";
      col+=' data-id="'+id+'" '; 
      col+=' data-name="'+name+'" ';
      col+=' data-email="'+email+'" ';
      col+=' data-mobile="'+mobile+'" ';
      col+=' data-phone="'+phone+'" '; 
      col+=' data-facebook="'+facebook+'" '; 
      col+=' data-username="'+username+'" '; 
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
      $(document).on('click', '#btnReset', function () {
        
        var id= $(this).data('id');
        var values = { 
        "display": "reset",
        "id": id
        }

      
        dialog("question",
      "Are you sure you want to reset the password of this account?",
      "This will change to default password: 12345",
      values,
      "reset" );

        
      });



  function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) {
      if(type == "delete") deleteStudent(values);   
      if(type == "reset") resetStudentPass(values);   
      

  }
  });
}
 
function resetStudentPass(values){
  $.ajax({
    type: "POST",
    url: "php_operation/studentcode.php",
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
     showAlert('success','Success',' The Password has been Reset to default!');
        
          

      } 
    }
  });
}
function deleteStudent(values){
  $.ajax({
    type: "POST",
    url: "php_operation/studentcode.php",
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
     showAlert('success','Success',' Student Account Deleted!');
        
          

      } 
    }
  });
}

  
 

</script>
 </body>
</html>
