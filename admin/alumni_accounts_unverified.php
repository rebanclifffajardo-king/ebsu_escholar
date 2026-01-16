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
            <h1 class="m-0 text-dark">Alumni Accounts</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="alumni_accounts.php">Alumni Accounts</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Alumni Accounts</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-verified" class="nav-link " href="alumni_accounts.php"   >Verified Accounts </a></li>
                <li class="nav-item"><a  id="nav-unverified" class="nav-link active"   href="alumni_accounts_unverified.php"  >Unverified Accounts</a></li> 

                </ul>
              <hr/>
                <div class="row">
             
                  <div class="col-sm-12"> 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblGraduate" > 
                    <thead>
                      <tr>               
                      <th>#</th> 
                      <th>Name</th>
                      <th>Address</th>
                      <th>Mobile</th>
                      <th>Phone</th>
                      <th>Facebook</th>
                      <th>Email</th>
                      <th>Username</th>
                      <th>School</th>
                      <th>Course</th>
                      <th>Batch</th>
                      <th>Scholarship</th>
                      <th>Employment</th>
                      <th>Position</th>
                      <th>Years Exp.</th>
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
  var data = {'display': "unverified"};
  
  getGraduateData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getGraduateData(data){ 

  restartDatatable("#tblGraduate");
  $.ajax({
       type: "POST",
       url: "php_operation/graduatecode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setGraduateData(response);
        else{
          $("#tblGraduate tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setGraduateData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var name = response[i].name; 
        var address = response[i].address; 
        var email = response[i].email; 
        var mobile = response[i].mobile; 
        var phone = response[i].telephone; 
        var facebook = response[i].fblink; 
        var scholarship = response[i].scholarship_name; 
        var school = response[i].school_name; 
        var course = response[i].course_name; 
        var username = response[i].username; 
        var employer = response[i].employer; 
        var position = response[i].position; 
        var no_of_years = response[i].no_of_years; 
        var year_started = response[i].year_started; 
        var year_graduated = response[i].year_graduated; 

        var dataVal = setData(id);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>'; 
        col+='<td> '+ name +' </td>';
        col+='<td> '+ address +' </td>';
        col+='<td> '+ mobile +' </td>';
        col+='<td> '+ phone +' </td>';
        col+='<td> <a class="btn btn-outline-warning btn-sm" href="'+facebook+'" target="_blank"><i class="fas fa-link"></i> Open Link</a> </td>';
        col+='<td> '+ email +' </td>';
        col+='<td> '+ username +' </td>';
        col+='<td> '+ school +' </td>';
        col+='<td> '+ course +' </td>';
        col+='<td> '+ (year_started + '-' + year_graduated) +' </td>';
        col+='<td> '+ scholarship +' </td>';
        col+='<td> '+ employer +' </td>';
        col+='<td> '+ position +' </td>';
        col+='<td> '+ no_of_years +' </td>';
        col+='<td> '+ setOption(dataVal) + ' </td>';  
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblGraduate tbody").append(col); 
      initDatatableNormal("#tblGraduate");
    }
 
    function setOption(data){
        var col="";
        
        col+='<button class="btn btn-outline-danger btn-sm" id="btnDelete" "'+data+'" ><i class="fas fa-trash"></i></button> '; 
        col+='<button class="btn btn-outline-info btn-sm" id="btnVerify" "'+data+'" ><i class="fas fa-search"></i></button> '; 
    
        return col;
    }
    function setData(id){
      var col="";
      col+=' data-id="'+id+'" ';  
      return col;
    }
  
 
    $(document).on('click', '#btnVerify', function () {
        var pathname = window.location.origin;
        //console.log(pathname);
       
        var id= $(this).data('id'); 
          return Swal.fire({
            title: 'Verify Account',
            text: 'Are you sure you want to manually verify this account?',
            icon: 'question',
            showCancelButton: true,
            }).then((result) => {
          
            if (result.isConfirmed) {
              window.open(pathname+"/verifyemail/verify_grad.php?userid="+id);
            
            }else{
            
            }
            });

        
        
      });

    $(document).on('click', '#btnDelete', function () {
  
        var id= $(this).data('id');
        var values = { 
        "display": "delete_reg",
        "id": id
        }

        dialog("question",
        "Are you sure you want to delete this account?",
        "This will not undo any changes in the database",
        values,
        "delete_reg" );

      });
     



  function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) {
      if(type == "delete") deleteAlumni(values);     
      if(type == "delete_reg") deleteRegAlumni(values);     
      

  }
  });
}
  
function deleteAlumni(values){
  $.ajax({
    type: "POST",
    url: "php_operation/graduatecode.php",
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
function deleteRegAlumni(values){
  $.ajax({
    type: "POST",
    url: "php_operation/graduatecode.php",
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
     showAlert('success','Success',' Unverified Alumni Account Deleted!');
        
          

      } 
    }
  });
}

  
 

</script>
 </body>
</html>
