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
            <h1 class="m-0 text-dark">Administrator Accounts</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="admin_accounts.php">Administrator Accounts</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Administrator Accounts</h2>
                
              </div>
              <div class="card-body">
           
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblAdmin" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Full Name</th> 
                        <th>Username</th> 
                        <th>Status</th> 
                        <th>Type</th> 
                        <th>Option</th> 
                      </tr>
                    </thead>
                    <tbody> 
                    
                    </tbody>
                  </table>
                  </div>
                
                </div>
            
                <div class="row ">
                          <div class="col-12">
                         
                            <button type="button" id="btnAddAdmin" class="btn btn-outline-success"><i class="fas fa-plus-circle mr-2"></i> Add New Account</button>
                           
                       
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
  
  getAdminData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getAdminData(data){ 

  restartDatatable("#tblAdmin");
  $.ajax({
       type: "POST",
       url: "php_operation/admincode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setAdminData(response);
        else{
          $("#tblAdmin tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setAdminData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var fullname = response[i].name; 
        var username = response[i].username; 
        var status = response[i].status; 
        var type = response[i].admin_type; 

        var dataVal = setData(id,fullname,username,status,type);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ fullname +' </td>';
        col+='<td> '+ username +' </td>';
        col+='<td> '+ status +' </td>';
        col+='<td> '+ type +' </td>';
        col+='<td> '+ setOption(dataVal,status) + ' </td>';  
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblAdmin tbody").append(col); 
      initDatatableNormal("#tblAdmin");
    }
 
    function setOption(data,status){
        var col="";
        var class_ = "success";
        var icon = "fas fa-check";
        var label = "Activate";
        
        if(status=='Activated'){
          class_ = "danger";
          icon = "fas fa-user-alt-slash";
          label = "Deactivate";
        }

        col+='<button class="btn btn-outline-warning btn-sm" id="btnEdit" "'+data+'" ><i class="fas fa-pencil-alt"></i> Update</button> '; 
        col+='<button class="btn btn-outline-'+class_ +' btn-sm" id="btnDeact" "'+data+'" ><i class="'+icon +'"></i> '+label +'</button> '; 
     
        return col;
    }
    function setData(id,fullname,username,status,type){
      var col="";
      col+=' data-id="'+id+'" '; 
      col+=' data-fullname="'+fullname+'" ';
      col+=' data-username="'+username+'" ';
      col+=' data-status="'+status+'" ';
      col+=' data-type="'+type+'" '; 
      return col;
    }
  
 
   
   

    $(document).on('click', '#btnEdit', function () {
    var id = $(this).data('id'); 
    var fullname = $(this).data('fullname'); 
    var username = $(this).data('username'); 

    $('#txtId').val(id);  
    $('#txtFullName').val(fullname); 
    $('#txtUsername').val(username);  
    $('#modalEditAdmin').modal('show');
    
  });
 

    $(document).on('click', '#btnDeact', function () {
    var id = $(this).data('id'); 
    var username = $(this).data('username'); 
    var selstatus = $(this).data('status'); 
        selstatus = (selstatus=='Activated')?'Deactivated':'Activated';
    
    var selLabel  = (selstatus=='Activated')?'Activate':'Deactivate';

    var values = {
     "id": id, 
     "selstatus": selstatus, 
     "display": "deactivate"
   }

    dialog("question",
      "Are you sure you want to "+selLabel+" this account?",
      "username : " + username + " ",
      values,
      "deactivate" );
    
  });
 
  
    $(document).on('click', '#btnAddAdmin', function () {
    
    $('#modalAddAdmin').modal('show');
    
  });
 

    $(document).on('click', '#btnUpdate', function () {
    var id = $('#txtId').val(); 
    var fullname = $('#txtFullName').val(); 
    var username = $('#txtUsername').val(); 
    var password = $('#txtPassword').val();  

    if(fullname==''){
    showAlert('error','Error','Please enter the full name.');
    return;
    }  
    if(username==''){
    showAlert('error','Error','Please enter the username.');
    return;
    }  
    if(password==''){
    showAlert('error','Error','Please enter the password.');
    return;
    }  
   
    var values = {
     "id": id,
     "fullname": fullname,
     "username": username,
     "password": password,
     "display": "update"
   }

    dialog("question",
      "Are you sure you want to update existing  admin account?",
      "This will not undo any changes in the database",
      values,
      "update" );
    
    
  });

    $(document).on('click', '#btnSave', function () {
       var fullname = $('#txtFullName_a').val(); 
       var username = $('#txtUsername_a').val(); 
       var password = $('#txtPassword_a').val();  
    
       if(fullname==''){
          showAlert('error','Error','Please enter the full name.');
          return;
        }  
       if(username==''){
          showAlert('error','Error','Please enter the username.');
          return;
        }  
       if(password==''){
          showAlert('error','Error','Please enter the password.');
          return;
        }  
      
      var values = {
     "fullname": fullname,
     "username": username,
     "password": password,
     "display": "add"
   }

    dialog("question",
      "Are you sure you want to add a new admin account?",
      "This will add new entry in the database",
      values,
      "add" );
    
  });


  function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) {
      if(type == "add") addAdmin(values); 
      if(type == "update") updateAdmin(values);   
      if(type == "deactivate") deactivateAdmin(values);   
      

  }
  });
}
 
function addAdmin(values){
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
     showAlert('success','Success','New Admin Account Added!');
        
          

      } 
    }
  });
}

 

function updateAdmin(values){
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
        showAlert('success','Success','Admin Account Updated!');
       

      } 
    }
  });
}
function deactivateAdmin(values){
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
        showAlert('success','Success','Admin Account Updated!');
       

      } 
    }
  });
}

 

</script>
 </body>
</html>
