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
                <h2 class="card-title" id="titleName"> List of Notification</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-notif" class="nav-link active" href="notification.php"   >User Notification </a></li>
                <li class="nav-item"><a  id="nav-setting" class="nav-link"   href="notification_settings.php"  >Settings</a></li> 

                </ul>
              <hr/>
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblNotif" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Date/Time</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Recipient</th>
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
            <?php include 'components/modal_payment.php'; ?>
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
  
  getNotifData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getNotifData(data){ 

  restartDatatable("#tblNotif");
  $.ajax({
       type: "POST",
       url: "php_operation/notifcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setNotifData(response);
        else{
          $("#tblNotif tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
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
        var subject = response[i].subject;
        var message = response[i].message;
        var date = response[i].date;
        var time = response[i].time;
        var type = response[i].type;
        var name = response[i].name;

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ date + ' ' + time +' </td>';
        col+='<td> '+type+' </td>';
        col+='<td> '+subject+' </td>';
        col+='<td> '+message+' </td>';
        col+='<td> '+name+' </td>';   
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblNotif tbody").append(col); 
      initDatatableNormal("#tblNotif");
    }
 
 
 

</script>
 </body>
</html>
