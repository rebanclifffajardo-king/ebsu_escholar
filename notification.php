<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">


<?php require_once 'db/databaseConnection.php'; ?>
<?php include 'main_components/links.php'; ?> 

<?php


 include 'admin/php_operation/sessioncheck_user.php';

 deleteNotif();
 
 if(!isset($_SESSION['logged'])){
  header("location: index.php");
} 
 ?>

<?php include 'admin/php_operation/sessioncheck_ins.php'; ?>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>

    <!-- Main content -->
    <div class="content">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
  
            <div class="card">
            <div class="card-header bg-custom text-white text-center">
                <h2>Notification</h2>
              </div>
              <div class="card-body" id="divScholarships">
              <img id="table_load" src="admin/dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                    <table class="table border" id="tblNotif" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Date/Time</th>
                        <th>Subject</th>
                        <th>Description</th>
                         
                      </tr>
                    </thead>
                    <tbody> 
                    
                    </tbody>
                    </table>
           
                 
              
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
 
 
//get notif
checkParams();


function checkParams(){
  var data = {'display': "user"};
  
  getNotifData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getNotifData(data){ 

  restartDatatable("#tblNotif");
  $.ajax({
       type: "POST",
       url: "admin/php_operation/notificationcode.php",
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
        
      for(var i=0; i<(len-1); i++){  
        var id = response[i].id;
        var subject = response[i].subject;
        var message_orig = response[i].message_orig;
        var date = response[i].date;
        var time = response[i].time;
        var time_diff = response[i].time_diff;
        var type = response[i].type;  
        var notif_unseen = notif_unseen;
        var notif_click = notif_click;
        
       
        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ date + ' ' + time +' </td>';
        col+='<td> '+subject+' </td>';
        col+='<td > <p class="addReadMore">'+message_orig+' </p> </td>'; 
        
        col+='</tr>'; 
    
      }      
      //console.log(col); 
      $("#tblNotif tbody").append(col); 
      initDatatableNormal("#tblNotif");

      setReadMore('.addReadMore'); 
    }
 
    function setReadMore(class_){
  $readMoreJS.init({
        target: class_,
        numOfWords: 25,
        toggle: true,
        moreLink: 'Read more...',
        lessLink: 'Read less'
      });
 }
 

</script>
</body>
</html>
