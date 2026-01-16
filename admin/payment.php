<?php
session_start();
require_once("../db/databaseConnection.php");
include("php_operation/sessioncheck.php");


//if(!isset($_GET['id'])) header('location: manage.php');
$id = $_GET['id']; 
$name = $_GET['name']; 
 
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
            <h1 class="m-0 text-dark">Payments</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="manage.php">List of Students Record and Schedule</a></li>
              <li class="breadcrumb-item active">Payments</li>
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
                <h2 class="card-title text-bold" id="titleName"> <?php echo $name; ?></h2>
                <div class="card-tools"> 
                <button type="button" id="btnAddYr" class="btn btn-outline-info btn-sm"><i class="fa fa-plus-circle mr-2"></i> Add New School Year</button>
                 
                </div>
              </div>
              <div class="card-body">
                <div class="row">
             
                  <div class="col-sm-12"> 
                  <button type="button" class="btn btn-default mb-2" id="btnPrintApp"><i class="fas fa-print mr-2"></i> Print</button>
           
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblPayRec1" > 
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

//get applicants
checkParams();


function checkParams(){
  var data = {'display': "all"};
  let searchParams = new URLSearchParams(window.location.search);
  
  if(searchParams.has('id')) Object.assign(data, {'id': searchParams.get('id')}); 
  
  // console.log(data);
  // console.log(Object.keys(data).length);
  getSchedData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getSchedData(data){ 
  $.ajax({
       type: "POST",
       url: "php_operation/studentpaymentcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setSyData(response);
        else{
          $("#tblPayRec1 tbody").append('<tr class="text-center"><th>No records found. Please add new school year. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }

    function setSemDisqualified(school_year,semester,grade){

      var semLabel = (semester=='Summer')?'':'Semester';
      var col = '';
      col+='<tr class="text-center table-primary">';
      col+='<th colspan="6">'+school_year+'</th>';
      col+='</tr>';
      col+='<tr class="text-center">';
      col+='<th colspan="6" class="table-secondary">'+semester+' '+semLabel+'</th>'; 
      col+='</tr>'; 
      col+='<tr class="text-center">'; 
      col+='<th colspan="5"></th>';
      col+='<th>Reason</th>';  
      col+='</tr>';
      col+='<tr class="text-center table-danger">';
      col+='<th colspan="5">---DISQUALIFIED---</th>';
      col+='<th>'+grade+'</th>';  
      col+='</tr>';
   
      return col;
      

    }

    function setSemLeave(school_year,semester,leaveDateArr){

      var len = leaveDateArr.length;
      var date_from ='';
      var date_to ='';
      for(var i=0; i<len; i++){ 
         date_from = leaveDateArr[i].date_from;
         date_to = leaveDateArr[i].date_to;
      }

      var semLabel = (semester=='Summer')?'':'Semester';
      var col = '';
      col+='<tr class="text-center table-primary">';
      col+='<th colspan="6">'+school_year+'</th>';
      col+='</tr>';
      col+='<tr class="text-center">';
      col+='<th colspan="6" class="table-secondary">'+semester+' '+semLabel+'</th>'; 
      col+='</tr>'; 
      col+='<tr class="text-center">'; 
      col+='<th colspan="4"></th>';
      col+='<th>From</th>'; 
      col+='<th>To</th>';  
      col+='</tr>';
      col+='<tr class="text-center table-danger">';
      col+='<th colspan="4">---LEAVE---</th>';
      col+='<th>'+date_from+'</th>'; 
      col+='<th>'+date_to+'</th>';  
      col+='</tr>';
   
      return col;
      

    }

    function setSem(id,school_id,school_year,semester,tuition,allowance,submit_grade,schedule_fee,entitlement,schedule_fee_orig,submit_grade_orig,tuition_orig,allowance_orig,entitlement_orig){
      var semLabel = (semester=='Summer')?'':'Semester';
      var col = '';
      col+='<tr class="text-center table-primary">';
      col+='<th colspan="6">'+school_year+'</th>';
      col+='</tr>';
      col+='<tr class="text-center">';
      col+='<th colspan="6" class="table-secondary">'+semester+' '+semLabel+'</th>'; 
      col+='</tr>';
      col+='<tr>';
      col+='<th>Entitlement</th>';
      col+='<th>Tuition</th>'; 
      col+='<th>Allowance</th>'; 
      col+='<th>Grade Submission Date</th>'; 
      col+='<th>Schedule of Fees</th>'; 
      col+='<th></th>'; 
      col+='</tr>';
      col+='<tr>'; 
      col+='<td>'+entitlement+'</td>';
      col+='<td>'+tuition+'</td>';
      col+='<td>'+allowance+'</td>';
      col+='<td>'+submit_grade+'</td>';
      col+='<td>'+schedule_fee+'</td>';
      col+='<td> ' +setOption(id,school_id,school_year,semester,tuition_orig,allowance_orig,entitlement_orig,submit_grade_orig,schedule_fee_orig)+' </td>';
      col+='</tr>';

      return col;
      

    }
    function setOption(id,school_id,school_year,semester,tuition,allowance,entitlement,submit_grade,schedule_fee){
        var col="";
        col+='<button class="btn btn-default btn-sm editBtn" id="btnEdit" ';
        col+=' data-school_info_id="'+school_id+'" ';
        col+=' data-id="'+id+'" ';
        col+=' data-school_year="'+school_year+'" ';
        col+=' data-semester="'+semester+'" ';
        col+=' data-tuition="'+tuition+'" ';
        col+=' data-allowance="'+allowance+'" ';
        col+=' data-entitlement="'+entitlement+'" ';
        col+=' data-submit_grade="'+submit_grade+'" ';
        col+=' data-schedule_fee="'+schedule_fee+'" '; 
        col+='><i class="fa fa-pen mr-2"></i></button> ';
        return col;
    }
    function setSyData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){ 
        var school_year = response[i].school_year;
        var id = response[i].id;
        var semester = response[i].semester;
        var entitlement = response[i].entitlement;
        var entitlement_orig = response[i].entitlement_orig;
        var sem_status = response[i].sem_status;
        var school_year = response[i].school_year;
        var schedule_fee = response[i].schedule_fee;
        var schedule_fee_orig = response[i].schedule_fee_orig;
        var submit_grade = response[i].submit_grade;
        var submit_grade_orig = response[i].submit_grade_orig;
        var tuition = response[i].tuition;
        var tuition_orig = response[i].tuition_orig;
        var allowance = response[i].allowance;
        var allowance_orig = response[i].allowance_orig;
        var school_year_id = response[i].school_year_id;
        var school_info_id = response[i].school_info_id; 
        var grade = response[i].grade;
        var leaveDateArr = response[i].leaveDate;
        console.log(leaveDateArr);

        if(sem_status=='ongoing') col+=setSem(id,school_info_id,school_year,semester,tuition,allowance,submit_grade,schedule_fee,entitlement,schedule_fee_orig,submit_grade_orig,tuition_orig,allowance_orig,entitlement_orig);
        if(sem_status=='leave') col+=setSemLeave(school_year,semester,leaveDateArr);
        if(sem_status=='disqualified') col+=setSemDisqualified(school_year,semester,grade);
     

      }      
     // console.log(col); 
      $("#tblPayRec1 tbody").append(col); 

    }

    $(document).on('click', '#btnEdit', function () { 
      var id = $(this).data('id');
      var school_year = $(this).data('school_year');
      var semester = $(this).data('semester');
      var tuition = $(this).data('tuition');
      var allowance = $(this).data('allowance');
      var entitlement = $(this).data('entitlement');
      var submit_grade = $(this).data('submit_grade');
      var schedule_fee = $(this).data('schedule_fee');
      var school_info_id = $(this).data('school_info_id');

      $('#txtId_e').val(id);
      $('#txtSy_e').val(school_year);
      $('#txtSem_e').val(semester);
      $('#txtTuition_e').val(tuition);
      $('#txtAllowance_e').val(allowance);
      $('#txtEnt_e').val(entitlement);
      $('#txtDatePay_e').val(schedule_fee);
      $('#txtDateGrade_e').val(submit_grade); 
      $('#txtSchId_e').val(school_info_id); 

      $('#modalPay').modal('show');
 
      });
      

    $(document).on('click', '#btnAddYr', function () { 
      let searchParams = new URLSearchParams(window.location.search);
      var school_info_id =  (searchParams.has('id'))?searchParams.get('id'):''; 
       $('#txtSchId').val(school_info_id); 

      $('#modalAdd').modal('show');
 
      });

    $(document).on('click', '#btnUpdatePay', function () { 
      var id = $('#txtId_e').val();
      var school_info_id = $('#txtSchId_e').val();
      var school_year = $('#txtSy_e').val();
      var semester = $('#txtSem_e').val();
      var tuition = $('#txtTuition_e').val();
      var allowance = $('#txtAllowance_e').val();
      var entitlement = $('#txtEnt_e').val();
      var schedule_fee = $('#txtDatePay_e').val();
      var submit_grade = $('#txtDateGrade_e').val(); 

      if(tuition=="" || tuition=="0"){
      showAlert('error','Error','Please enter the tuition amount!');
      return;
       }  
      if(allowance=="" || allowance=="0"){
      showAlert('error','Error','Please enter the allowance amount!');
      return;
       }  
      if(entitlement=="" || entitlement=="0"){
      showAlert('error','Error','Please enter the entitlement amount!');
      return;
       }  
      if(schedule_fee==""){
      showAlert('error','Error','Please enter the Payment Date!');
      return;
       }  
      if(submit_grade==""){
      showAlert('error','Error','Please enter the Grade Submission Date!');
      return;
       }
       
       var values = {
      "id": id,
      "tuition": tuition,
      "allowance": allowance,
      "entitlement": entitlement,
      "schedule_fee": schedule_fee,
      "submit_grade": submit_grade,
      "school_info_id": school_info_id,
      "school_year": school_year,
      "display": "update"
    }

    dialog("question",
      "Are you sure you want to update the payment entry?",
      "This will update any changes in the database",
      values,
      "update" );
    
 
      });

    $(document).on('click', '#btnSavePay', function () { 
      var school_year = $('#txtSy').val();
      var semester = $('#selSem').val();
      var tuition = $('#txtTuition').val();
      var allowance = $('#txtAllowance').val();
      var entitlement = $('#txtEnt').val();
      var schedule_fee = $('#txtDatePay').val();
      var submit_grade = $('#txtDateGrade').val(); 
      var school_info_id = $('#txtSchId').val(); 
      var standing = $('#selStanding').val(); 

      if(tuition=="" || tuition=="0"){
      showAlert('error','Error','Please enter the tuition amount!');
      return;
       }  
      if(allowance=="" || allowance=="0"){
      showAlert('error','Error','Please enter the allowance amount!');
      return;
       }  
      if(entitlement=="" || entitlement=="0"){
      showAlert('error','Error','Please enter the entitlement amount!');
      return;
       }  
      if(schedule_fee==""){
      showAlert('error','Error','Please enter the Payment Date!');
      return;
       }  
      if(submit_grade==""){
      showAlert('error','Error','Please enter the Grade Submission Date!');
      return;
       }
       if(standing==""){
      showAlert('error','Error','Please select the year level.');
      return;
    }  
   
       
       var values = {
      "tuition": tuition,
      "allowance": allowance,
      "entitlement": entitlement,
      "schedule_fee": schedule_fee,
      "submit_grade": submit_grade,
      "school_info_id": school_info_id,
      "standing": standing,
      "school_year": school_year,
      "semester": semester,
      "display": "add"
    }

    dialog("question",
      "Are you sure you want to add new school year entry?",
      "This will not undo any changes in the database",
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
      if(type == "add") addPaymentEntry(values); 
      if(type == "update") updatePaymentEntry(values); 
      

  }
  });
}


function updatePaymentEntry(values){
  $.ajax({
    type: "POST",
    url: "php_operation/studentpaymentcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;

      if(status=="success")  showAlert('success','Success','Payment Entry updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}


function addPaymentEntry(values){
  $.ajax({
    type: "POST",
    url: "php_operation/studentpaymentcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;

      if(status=="success")  showAlert('success','Success','New Payment Entry added!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}

$(document).on('click', '#btnPrintApp', function () { 
  $('.editBtn').hide();
 $('#tblPayRec1').printElement({
  css:'extend',
  title:'Payment Report',
    });
 
    $('.editBtn').show();
    
  });

</script>
 </body>
</html>
