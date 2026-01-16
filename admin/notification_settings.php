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
            <h1 class="m-0 text-dark">Notification Record</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="notification.php">Notification Record</a></li> 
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
                <h2 class="card-title" id="titleName"> Notification Settings</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-notif" class="nav-link " href="notification.php"   >User Notification </a></li>
                <li class="nav-item"><a  id="nav-setting" class="nav-link active"   href="notification_settings.php"  >Settings</a></li> 

                </ul>
              <hr/>
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblNotifSetting" > 
                    <thead>
                      <tr>
                        <th>#</th> 
                        <th>Type</th>
                        <th>Status</th>
                        <th>Subject</th>
                        <th>Message</th> 
                        <th>Action</th> 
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
            <?php include 'components/modal_notif.php'; ?>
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
  var data = {'display': "settings"};

  getNotifData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getNotifData(data){ 
 
  restartDatatable("#tblNotifSetting");
  $.ajax({
       type: "POST",
       url: "php_operation/notifcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        console.log(len); 
        if(len>0) setNotifData(response);
        else{
          $("#tblNotifSetting tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setNotifData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var type = response[i].type;
        var status = response[i].status;
        var subject = response[i].subject;
        var message = response[i].message; 
        

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>'; 
        col+='<td> '+setStatusType(type)+' </td>';
        col+='<td> '+setStatusNotif(status)+' </td>';
        col+='<td> '+subject+' </td>';
        col+='<td> '+message+' </td>';   
        col+='<td> '+setOption(id,type,status,subject,message)+' </td>'; 
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblNotifSetting tbody").append(col); 
      initDatatableNormal("#tblNotifSetting");


    }
    function setOption(id,type,status,subject,message){
        var col="";
         col+='<button class="btn btn-default btn-sm" id="btnEditNotif" ';
         col+='data-id="'+id+'" ';
         col+='data-type="'+type+'" ';
         col+='data-status="'+status+'" ';
         col+='data-subject="'+subject+'" ';
         col+='data-message="'+message+'" ';
         col+='><i class="fas fa-pencil-alt"></i></button> ';
         return col;
    }
 
 
    $(document).on('click', '#btnEditNotif', function () {
    var id = $(this).data('id');
    var type = $(this).data('type');
    var status = $(this).data('status');
    var subject = $(this).data('subject');
    var message = $(this).data('message');

    
    $('#notif_id').val(id);
    $('#notifType').html(setStatusType(type));
    $('#notifStat').html(setStatusNotif(status));
    $('#notifSubj').text(subject);
    $('#txtNotifMsg').text(message);
    
    $('#modalNotif').modal('show');
    
  });


  $(document).on('click', '#btnSaveNotif', function () {
    var message = $('#txtNotifMsg').val(); 
    var id = $('#notif_id').val();  
   
  
    if(message==""){
    showAlert('error','Error','Please enter the message');
    return;
      }  
      var values = {
        "message": message, 
        "id": id, 
        "display": "update"
   }

    dialog("question",
      "Are you sure you want to update the notification message?",
      "This will not undo any changes in the database",
      values,
      "update" );
    
  });
  

function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) { 
      if(type == "update") updateNotifMsg(values); 
      

  }
  });
}


function updateNotifMsg(values){
  showLoading('Updating the notification message.');
  $.ajax({
    type: "POST",
    url: "php_operation/notifcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
     // console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The notification has been successfully updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
 
 


</script>
 </body>
</html>
