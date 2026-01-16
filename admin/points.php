<?php
session_start();
require_once("../db/databaseConnection.php");
include("php_operation/sessioncheck.php");

 
?>
<!DOCTYPE html>
<html lang="en">
  
<?php include 'components/links.php'; ?>


<body class="hold-transition sidebar-collapse layout-fixed"  >
<div class="wrapper">
   <?php include 'components/navbar.php'; ?>
  <?php include 'components/header.php'; ?>
 
  <div class="content-wrapper"> 
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">List of Applicants (By Points)</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">List of Applicants (By Points)</li>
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
                <h3 class="card-title" id="titleScholarship">All Programs</h3>
            
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-pending" class="nav-link active" href="points.php"   >Pending </a></li>
                <li class="nav-item"><a  id="nav-approved" class="nav-link"   href="approved.php"  >Approved</a></li>
                 <li class="nav-item"><a  id="nav-disapproved" class="nav-link"  href="disapproved.php" >Disapproved</a></li>

                </ul>
              <hr/>
                  <p><b id="titleFilter" class="text-primary"></b></p>
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                      <table id="tblApplicant" class="table table-bordered" cellspacing="0" width="100%">
                        <thead>
                          <tr>
                            <th></th>
                            <th>#</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Tribe</th>
                            <th>Average</th>
                            <th>Date Submitted</th>
                            <th>Scholarship</th>
                            <th>Points</th>
                            <th>Status</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody> 
                        </tbody>
                      </table>
                      <hr/>
                  
                      <div class="row ">
                          <div class="col-12">
                         
                            <button type="button" id="btnQualify" class="btn btn-outline-success"><i class="fas fa-user-check mr-2"></i> Qualify</button>
                            <button type="button" id="btnAppoint" class="btn btn-outline-warning"><i class="fa fa-clock mr-2"></i> Appointment</button> 
                            <button type="button" id="btnApprove" class="btn btn-outline-primary"><i class="fas fa-check mr-2"></i> Approve</button>
                            <button type="button" id="btnDisapprove" class="btn btn-outline-danger"><i class="fa fa-times mr-2"></i> Disapprove</button>
                            <button type="button" id="btnNotify" class="btn btn-outline-info"><i class="fa fa-paper-plane mr-2"></i> Notification</button>
                            <button type="button" id="btnArchive" class="btn btn-outline-danger"><i class="fa fa-folder-open mr-2"></i> Archive</button>
                              
                       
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
            <?php include 'components/modal.php'; ?>
          </div>
           <!-- content-->
        </div>
      </div>
    </div>
  
  <?php include 'components/footer.php'; ?>
  <?php include 'components/aside.php'; ?>

</div>
<!-- ./wrapper -->
<?php include 'components/scripts.php'; ?>

<script> 

//get applicants
//console.log("getting values");
checkParams();


function checkParams(){
  var data = {'display': "points"};
  let searchParams = new URLSearchParams(window.location.search);
  
  if(searchParams.has('scholarid')) Object.assign(data, {'srch_scholar': searchParams.get('scholarid')});
  if(searchParams.has('course')) Object.assign(data, {'srch_course': searchParams.get('course')});
  if(searchParams.has('gender')) Object.assign(data,{'srch_gender': searchParams.get('gender')});
  if(searchParams.has('qualification')) Object.assign(data,{'srch_qualification': searchParams.get('qualification')});
  if(searchParams.has('tribe')) Object.assign(data,{'srch_tribe': searchParams.get('tribe')});
  if(searchParams.has('barangay')) Object.assign(data,{'srch_barangay': searchParams.get('barangay')});
  if(searchParams.has('district')) Object.assign(data,{'srch_district': searchParams.get('district')});
  if(searchParams.has('startDate')) Object.assign(data,{'srch_startDate': searchParams.get('startDate')});
  if(searchParams.has('endDate')) Object.assign(data,{'srch_endDate': searchParams.get('endDate')});
  if(searchParams.has('min')) Object.assign(data,{'srch_min': searchParams.get('min')});
  if(searchParams.has('max')) Object.assign(data,{'srch_max': searchParams.get('max')});
  if(searchParams.has('numApp')) Object.assign(data,{'srch_numApp': searchParams.get('numApp')});
  
  // console.log(data);
  // console.log(Object.keys(data).length);
  getApplicants(data);
 
    
}

function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) {
      if(type == "update") updateRequirements(values);
      if(type == "update_points") updatePoints(values);
      if(type == "qualify") qualifyApplicant(values);
      if(type == "appoint") setAppointmentApplicant(values);
      if(type == "approve") approveApplicant(values);
      if(type == "disapprove") disapproveApplicant(values);
      if(type == "notify") sendNotifApplicant(values);
      if(type == "archive") archiveApplicant(values);
      

  }
  });
}

$('#btnSendArchive').on('click', function(e){
    var selReason = $("#selReason").val(); 
   
    if(selReason==""){
      showAlert('error','Error','Please select the reason.');
      return;
       }  
  

    var rows_selected = table.column(0).checkboxes.selected();
    var arrApp = [];
      
      $.each(rows_selected, function(index, rowId){
     
       arrApp.push(rowId);
       });
       
       console.log("selected app: "+arrApp);

   
   var values = { 
     "arrApp": arrApp,
     "reason": selReason,
     "display": "archive"
   }

    dialog("question",
      "Are you sure you want to send to archive to the selected applicants?",
      "This will not undo any changes in the database",
      values,
      "archive" );
  

    }); 
    $('#btnArchive').on('click', function(){
  var col = "";
  const arr = [];
  var rows_selected = table.column(0).checkboxes.selected();
  if(rows_selected.length<=0){
      showAlert('error','Error','Please select an applicant.');
      return;
    }  
    $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });
 
       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

     $("#tblAppNameAr tbody").html(col); 
    $('#modalArchive').modal('show');
 
 });
function sendNotifApplicant(values){
  showLoading('Sending notification to the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The notification has been successfully sent to the selected applicants!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}

function setAppointmentApplicant(values){
  showLoading('Sending appointment to the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The following applicants has been successfully set for appointment!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
function disapproveApplicant(values){
  showLoading('Disapproving the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The following applicants has been disapproved!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
function approveApplicant(values){
  showLoading('Approving the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The following applicants has been successfully approved!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}

function qualifyApplicant(values){
  showLoading('Qualifying the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The following applicants has been successfully qualified!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}

function updateRequirements(values){
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;

      if(status=="success")  showAlert('success','Success','Requirements updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
function updatePoints(values){
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;

      if(status=="success")  showAlert('success','Success','Points/Scores updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}


$(document).on('click', '#btnReqSave', function () {
      var applicant_id = $('#req_applicant_id').val();
      var arrChecked = [];
      var arrUnchecked = [];
      $("input[name=chkReq]").each(function () {
        var self = $(this);
        if (self.is(':checked')) {
          arrChecked.push(self.attr("id"));
        }
        else {
          arrUnchecked.push(self.attr("id"));
        }
      });
      /*
      if(arrChecked.length==0) {
        showAlert('error','No Selection','Please check any requirements!');
       return;
      }
      */
    console.log(applicant_id);
     console.log(arrChecked);
     console.log(arrUnchecked);

   
   var values = {
     "applicant_id": applicant_id,
     "reqlist_checked": arrChecked,
     "reqlist_unchecked": arrUnchecked,
     "display": "update"
   }

    dialog("question",
      "Are you sure you want to update the requirements?",
      "This will update any changes in the database",
      values,
      "update" );
   
  
  });
  
$(document).on('click', '#btnView', function () {
    var scholarship_id = $(this).data('scholarship_id');
    var applicant_name = $(this).data('applicant_name');
    var applicant_id = $(this).data('applicant_id');
    var submit_date = $(this).data('submit_date');
    var files = $(this).data('files');
    setViewFiles(applicant_id);

 //  
   // var docs = $(this).data('docs');
  //  var docs =($(this).data('docs'));
  //  console.log(docs);
    $('#btnFileDownload').hide();
    $('#btnFileDownload').attr('href', files);
    $('#btnFileDownload').show();
    
    
    $("#appName").text(applicant_name);
    $("#req_applicant_id").val(applicant_id);
    $("#req_sub").text(submit_date);

    
    $('#modalReq').modal('show');

    getRequirements(scholarship_id,applicant_id);
    
  });
 
  $('#btnPointSave').on('click', function(e){
    var applicant_id = $('#point_applicant_id').val();
    var point_grade = parseInt(removeLabel($('#point_grade').text()));
    var point_eco_stat = parseInt(removeLabel($('#point_eco_stat').text()));
    var points_emp_stat = parseInt(removeLabel($('#points_emp_stat').text()));
    var points_siblings = parseInt(removeLabel($('#points_siblings').text()));
    var points_scholar = parseInt(removeLabel($('#points_scholar').text()));
    var points_total = parseInt(removeLabel($('#points_total').text())); 
  
   var values = {
     "applicant_id": applicant_id,
     "point_grade": point_grade,
     "point_eco_stat": point_eco_stat,
     "points_emp_stat": points_emp_stat,
     "points_siblings": points_siblings,
     "points_scholar": points_scholar, 
     "display": "update_points"
   }

    dialog("question",
      "Are you sure you want to update points of the selected applicant?",
      "This will update any changes in the database",
      values,
      "update_points" );
   

    });  
    
  
$(document).on('click', '#btnPoint', function () {
    var scholarship_id = $(this).data('scholarship_id');
    var applicant_name = $(this).data('applicant_name');
    var applicant_id = $(this).data('applicant_id');
 
    var point_grade = $(this).data('point_grade');
    var point_eco_stat = $(this).data('point_eco_stat');
    var points_emp_stat = $(this).data('points_emp_stat');
    var points_siblings = $(this).data('points_siblings');
    var points_scholar = $(this).data('points_scholar');
    var points_total = $(this).data('points_total');
   
    
    $("#pointAppName").text(applicant_name);
    $("#point_applicant_id").val(applicant_id); 

    /*
    console.log("point: "+ point_grade);
    console.log("point_eco_stat: "+ point_eco_stat);
    console.log("points_emp_stat: "+ points_emp_stat);
    console.log("points_siblings: "+ points_siblings);
    console.log("points_scholar: "+ points_scholar);
    console.log("points_total: "+ points_total);
*/
    $("#point_grade").text(point_grade+"pts");
    $("#point_eco_stat").text(point_eco_stat+"pts");
    $("#point_eco_stat").text(point_eco_stat+"pts");
    $("#points_emp_stat").text(points_emp_stat+"pts");
    $("#points_siblings").text(points_siblings+"pts");
    $("#points_scholar").text(points_scholar+"pts");
    $("#points_total").text(points_total+"pts");


    $('#modalPoint').modal('show');
    
  });

  function setViewFiles(applicant_id){
    var col = "";
    col+='<a id="btnFilePreview" data-id="'+applicant_id+'" href="#" class="btn btn-outline-primary btn-xs"><i class="fas fa-info-circle mr-2"></i> Preview</a> ';
    col+='<a id="btnFileDownload" href="#" download target="_blank" class="btn btn-outline-primary  btn-xs"><i class="fas fa-download mr-2"></i> Download</a> ';
    $('#btnViewFiles').html(col);
  }
  $(document).on('click', '#btnFilePreview', function () {
    var applicant_id =($(this).data('id'));
    console.log(applicant_id);
    getDocFiles(applicant_id);
    
  });

function getDocFiles(applicant_id){
  
  var data = {
         'display': "docs",
         'id': applicant_id
         };
  
    $.ajax({
         type: "POST",
         url: "php_operation/applicantcode.php",
         data: data,
         dataType: 'JSON',
         success:  function(response){
           
            var col="";
            setCarouselDocs(response);
           
              
          $('#modalPreview').modal('show');
          }
  
          });
        }
  function setCarouselDocs(response){
    var col='<table class="table"><tbody> ';
    var num="";
    var images="";
    var len = response.length;
  //  num+='<li data-target="#carouselExampleIndicators" data-slide-to="'+0+'" class="active" ></li>'; //+ (i==0)?'class="active"':' '+'
      
    for(var i=0; i<len; i++){
      var img = response[i].img;
      var name = response[i].name;
      img = img.replace('../', '');
      //console.log(img + ", name: "+ name);
      col+='<tr>';
      col+='<td><a href="'+img+'" target="_blank">'+name+'</a></td>';
      col+='</tr>';
      //  col+='<img class="d-block w-100" src="'+img+'" alt="Image '+ (i+1) +'" />';
    
    /*
    num+='<li data-target="#carouselExampleIndicators" data-slide-to="'+i+'" ></li>'; //+ (i==0)?'class="active"':' '+' 
      images+='<div class="carousel-item active">'; //+(i==0)?'active':''
      images+='<img class="d-block w-100" src="'+img+'" alt="Image '+ (i+1) +'">';
      images+='</div>';    
     */
     
    }
   
    /*
    col+='<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">';
    col+='<ol class="carousel-indicators">';
    col+=num;
    col+=' </ol>';
    col+='<div class="carousel-inner">';
    col+=images;
    col+='</div>';
    col+='<a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">';
    col+='<span class="carousel-control-custom-icon" aria-hidden="true">';
    col+='<i class="fas fa-chevron-left"></i>';
    col+='</span>';
    col+='<span class="sr-only">Previous</span>';
    col+='</a>';
    col+='<a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">';
    col+='<span class="carousel-control-custom-icon" aria-hidden="true">';
    col+='<i class="fas fa-chevron-right"></i>';
    col+='</span>';
    col+='<span class="sr-only">Next</span>';
    col+='</a>';
    col+='</div>';
    */

    //console.log(num);
    //console.log(images);
    $('#prevFile').html(col);
  }       
function getRequirements(scholarship_id,applicant_id){
  
var data = {
       'display': "requirements",
       'scholarship_id': scholarship_id,
       'applicant_id': applicant_id
       };

  $.ajax({
       type: "POST",
       url: "php_operation/applicantcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){

        var totalReqItem = 0;
        var totalReqAttained = 0;

          var len = response.length;
          var col="";
          col+=' <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">';  
          col+=' <li class="nav-item">';
          col+=' <a href="#" class="nav-link">'; 
          col+='Show Documents';
          col+='<i class="right fas fa-angle-left"></i>';
          col+='</a>';
          col+='<ul class="nav nav-treeview  ml-3">';   
          col+='<li class="nav-item">';
          col+='<div class="form-check">';
          col+='<input type="checkbox" class="form-check-input" id="chkReqAll">';
          col+='<label class="form-check-label" for="chkReqAll">(Check All)</label>';
          col+=' </div>';
          col+='</li>';
        
             for(var i=0; i<len; i++){

            var certofresidency = response[i].certofresidency;
            var certofindigency = response[i].certofindigency;
            var certofmoral = response[i].certofmoral;
            var certoftaxparents = response[i].certoftaxparents;
            var certofaccreditation = response[i].certofaccreditation;
            var salnofparents = response[i].salnofparents;
            var familydatasheet= response[i].familydatasheet; 
            var medcert= response[i].medcert; 
            var certoflawschool= response[i].certoflawschool; 
            var swornstatement= response[i].swornstatement; 
            var philsatresult= response[i].philsatresult; 
            var birthcert= response[i].birthcert; 
            var certofconfirmation= response[i].certofconfirmation; 
            var recommendation= response[i].recommendation; 
            var proofofenrollment= response[i].proofofenrollment; 
            var certofadmission= response[i].certofadmission; 
            var certofgwa= response[i].certofgwa; 

            var certofresidency_stat = response[i].certofresidency_stat;
            var certofindigency_stat = response[i].certofindigency_stat;
            var certofmoral_stat = response[i].certofmoral_stat;
            var certoftaxparents_stat = response[i].certoftaxparents_stat;
            var certofaccreditation_stat = response[i].certofaccreditation_stat;
            var salnofparents_stat = response[i].salnofparents_stat;
            var familydatasheet_stat= response[i].familydatasheet_stat; 
            var medcert_stat= response[i].medcert_stat; 
            var certoflawschool_stat= response[i].certoflawschool_stat; 
            var swornstatement_stat= response[i].swornstatement_stat; 
            var philsatresult_stat= response[i].philsatresult_stat; 
            var birthcert_stat= response[i].birthcert_stat; 
            var certofconfirmation_stat= response[i].certofconfirmation_stat; 
            var recommendation_stat= response[i].recommendation_stat; 
            var proofofenrollment_stat= response[i].proofofenrollment_stat; 
            var certofadmission_stat= response[i].certofadmission_stat; 
            var certofgwa_stat= response[i].certofgwa_stat; 

            if(certofresidency!="") {
              totalReqItem++;
              col+= setListReq('certofresidency',certofresidency,certofresidency_stat); 
              totalReqAttained = (certofresidency_stat)?(totalReqAttained+1):totalReqAttained;
            } 
            if(certofindigency!=""){
              totalReqItem++;
              col+= setListReq('certofindigency',certofindigency,certofindigency_stat); 
              totalReqAttained = (certofindigency_stat)?(totalReqAttained+1):totalReqAttained;
            } 
            if(certofmoral!=""){
              totalReqItem++;
              col+= setListReq('certofmoral',certofmoral,certofmoral_stat); 
              totalReqAttained = (certofmoral_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(certoftaxparents!=""){
              totalReqItem++;
              col+= setListReq('certoftaxparents',certoftaxparents,certoftaxparents_stat); 
              totalReqAttained = (certoftaxparents_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(certofaccreditation!=""){
              totalReqItem++;
              col+= setListReq('certofaccreditation',certofaccreditation,certofaccreditation_stat); 
              totalReqAttained = (certofaccreditation_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(salnofparents!="") {
              totalReqItem++;
              col+= setListReq('salnofparents',salnofparents,salnofparents_stat); 
              totalReqAttained = (salnofparents_stat)?(totalReqAttained+1):totalReqAttained;
            }
            if(familydatasheet!=""){
              totalReqItem++;
              col+= setListReq('familydatasheet',familydatasheet,familydatasheet_stat); 
              totalReqAttained = (familydatasheet_stat)?(totalReqAttained+1):totalReqAttained;
            } 
            if(medcert!=""){
              totalReqItem++;
              col+= setListReq('medcert',medcert,medcert_stat);
              totalReqAttained = (medcert_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(certoflawschool!=""){
              totalReqItem++;
              col+= setListReq('certoflawschool',certoflawschool,certoflawschool_stat);
              totalReqAttained = (certoflawschool_stat)?(totalReqAttained+1):totalReqAttained;
            }   
            if(swornstatement!=""){
              totalReqItem++;
              col+= setListReq('swornstatement',swornstatement,swornstatement_stat);
              totalReqAttained = (swornstatement_stat)?(totalReqAttained+1):totalReqAttained;
            }   
            if(philsatresult!=""){
              totalReqItem++;
              col+= setListReq('philsatresult',philsatresult,philsatresult_stat); 
              totalReqAttained = (philsatresult_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(birthcert!=""){
              totalReqItem++;
              col+= setListReq('birthcert',birthcert,birthcert_stat); 
              totalReqAttained = (birthcert_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(certofconfirmation!=""){
              totalReqItem++;
              col+= setListReq('certofconfirmation',certofconfirmation,certofconfirmation_stat); 
              totalReqAttained = (certofconfirmation_stat)?(totalReqAttained+1):totalReqAttained;
            } 
            if(recommendation!=""){
              totalReqItem++;
              col+= setListReq('recommendation',recommendation,recommendation_stat); 
              totalReqAttained = (recommendation_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(proofofenrollment!=""){
              totalReqItem++;
              col+= setListReq('proofofenrollment',proofofenrollment,proofofenrollment_stat);
              totalReqAttained = (proofofenrollment_stat)?(totalReqAttained+1):totalReqAttained;
            }   
            if(certofadmission!=""){
              totalReqItem++;
              col+= setListReq('certofadmission',certofadmission,certofadmission_stat); 
              totalReqAttained = (certofadmission_stat)?(totalReqAttained+1):totalReqAttained;
            }  
            if(certofgwa!=""){
              totalReqItem++;
              col+= setListReq('certofgwa',certofgwa,certofgwa_stat); 
              totalReqAttained = (certofgwa_stat)?(totalReqAttained+1):totalReqAttained;
            }  

           }

           setValStat(totalReqItem,totalReqAttained);
           $("#reqList").html(col);
        

          col+='</li>';
          col+='</ul>';

        // console.log(col);
           
        }

        });
      }

  function setValStat(totalReqItem,totalReqAttained){
    var col = "";
    if(totalReqAttained==totalReqItem && totalReqItem>0) col+= totalReqAttained+'/'+totalReqItem+ ' <span id="reqStat" class="text-success"> COMPLETE</span>';
    else if(totalReqAttained<totalReqItem && totalReqAttained>0) col+= totalReqAttained+'/'+totalReqItem+ '  <span id="reqStat" class="text-warning"> INCOMPLETE</span>';
    else col+= totalReqAttained+'/'+totalReqItem+ ' <span id="reqStat" class="text-danger"> NO SUBMISSION</span>';
    
    $("#req_val_stat").html(col);
  }
      
  function setListReq(id,title,status){
    const isChecked = (status)?"checked":"";
    var col='';
        col+='<li class="nav-item">';
        col+='<div class="form-check">';
        col+='<input type="checkbox" name="chkReq" class="form-check-input" id="'+id+'" '+isChecked+' >';
        col+='<label class="form-check-label" for="'+id+'">'+ title +'</label>';
        col+='</div>';
        col+='</li>';
   return col;     
  }    



function setFilterText(len,scholarship){

  let searchParams = new URLSearchParams(window.location.search);
  var sch = (searchParams.has('scholarid') && searchParams.get('scholarid')!="all")?scholarship:'All Programs';
  
  var col  = "";
  /*
 
  var add  = "";
  
  if(searchParams.has('scholarid')) add+= " ";
  if(searchParams.has('course')) add+= "course ";
  if(searchParams.has('gender')) Object.assign(data,{'srch_gender': searchParams.get('gender')});
  if(searchParams.has('qualification')) Object.assign(data,{'srch_qualification': searchParams.get('qualification')});
  if(searchParams.has('tribe')) Object.assign(data,{'srch_tribe': searchParams.get('tribe')});
  if(searchParams.has('barangay')) Object.assign(data,{'srch_barangay': searchParams.get('barangay')});
  if(searchParams.has('district')) Object.assign(data,{'srch_district': searchParams.get('district')});
  if(searchParams.has('startDate')) Object.assign(data,{'srch_startDate': searchParams.get('startDate')});
  if(searchParams.has('endDate')) Object.assign(data,{'srch_endDate': searchParams.get('endDate')});
  if(searchParams.has('min')) Object.assign(data,{'srch_min': searchParams.get('min')});
  if(searchParams.has('max')) Object.assign(data,{'srch_max': searchParams.get('max')});
  if(searchParams.has('numApp')) Object.assign(data,{'srch_numApp': searchParams.get('numApp')});

*/
  col+= 'Filter - '+sch+' - '+len+' result/s';
  $('#titleScholarship').html(sch);
  return col;

}
function getApplicants(data){

  restartDatatable("#tblApplicant");
  $.ajax({
       type: "POST",
       url: "php_operation/applicantcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){

          var len = response.length;
          var col="";
          if(len>0){
            $("#titleFilter").text(setFilterText(len,response[0].scholarship));
          

          for(var i=0; i<len; i++){

         var id = response[i].id;
         var name = response[i].name;
         var gender = response[i].gender;
         var tribe = response[i].tribe;
         var average = response[i].average;
         var date_submit= response[i].date_submit; 
         var date_submit_time= response[i].date_submit_time; 
         var qualification= response[i].qualification; 
         var scholarship= response[i].scholarship; 
         var scholarship_id= response[i].scholarship_id; 
         var approve= response[i].approve; 
         var qual_type= response[i].qual_type; 
         var points= response[i].points;  
         var files= response[i].files;  
            
       

           col+='<tr>';
           col+='<td>'+id+'</td>';
           col+='<td> '+(i+1)+' </td>';
           col+='<td> '+name+' </td>';
           col+='<td> '+gender+' </td>';
           col+='<td> '+tribe+' </td>';
           col+='<td> '+average+' </td>';
           col+='<td> '+date_submit+' </td>';
           col+='<td> '+scholarship+' </td>';
           col+='<td> '+fetchPoints(points)+' pts </td>';
           col+='<td> '+setStatus(qualification,approve,qual_type)+' </td>';
           col+='<td> '+setOption(scholarship_id,name,id,date_submit_time,files,points)+' </td>';
           col+='</tr>';


        }
          }
         
            

            $("#table_load").hide();

        $("#tblApplicant tbody").append(col);
            initDatatable("#tblApplicant");
        }

        });
      }

      function fetchPoints(points){
      var points_total =0;
      jQuery.each(points, function(index, value){
        points_total = value.points_total;
      //   console.log(value.points_total+', '+value.point_eco_stat);
      });
      return points_total;

    }
      function fetchAllPoints(points){
      var col ="";
      jQuery.each(points, function(index, value){
    //    console.log("point_grade: " + value.point_grade);
        col+= 'data-point_grade="' + value.point_grade + '" ';
        col+= 'data-point_eco_stat="' + value.point_eco_stat + '" ';
        col+= 'data-points_emp_stat="' + value.points_emp_stat + '" ';
        col+= 'data-points_siblings="' + value.points_siblings + '" ';
        col+= 'data-points_scholar="' + value.points_scholar + '" ';
        col+= 'data-points_total="' + value.points_total + '" ';
        
      });
  //    console.log("col: " + col);
      return col;

    }
   
      function setOption(scholarship_id,applicant_name,applicant_id,date_submit_time,files,points){
        var col="";
        col+='<button class="btn btn-default btn-sm" id="btnPoint" '+fetchAllPoints(points)+'   data-applicant_id="'+applicant_id+'"   data-applicant_name="'+applicant_name+'"   ><i class="fas fa-tasks"></i></button> ';
        col+='<button class="btn btn-default btn-sm" id="btnInfo" data-applicant_id="'+applicant_id+'"><i class="fas fa-info-circle"></i></button> ';
      //  col+='<button class="btn btn-default btn-sm"><i class="fas fa-pencil-alt"></i></button> ';
        col+='<button class="btn btn-default btn-sm" id="btnView"   data-applicant_id="'+applicant_id+'" data-scholarship_id="'+scholarship_id+'" data-applicant_name="'+applicant_name+'"  data-submit_date="'+date_submit_time+'" data-files="'+files+'"><i class="fas fa-edit"></i></button> ';
        return col;
    }

    $('#tblApplicant tbody').on( 'click', 'tr', function () {
        $(this).toggleClass('selected');
    } );

$('#btnAppoint').on('click', function(){
  var col = "";
  const arr = [];
  var rows_selected = table.column(0).checkboxes.selected();
  if(rows_selected.length<=0){
      showAlert('error','Error','Please select an applicant.');
      return;
    }  
    $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });
 
       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

     $("#tblAppNameA tbody").html(col); 
    $('#modalAppoint').modal('show');
 
 });
  function setAppointNames(name){
    var col="<tr>";
        col+='<td>'+ name +'</td>'; 
        col+='</tr>';
        return col;
  }
  function setAppointSched(){
    var col="<tr>";
        col+='<td><textarea id="txtDescription" class="form-control"></textarea></td>';
        col+='<td><input type="date" class="form-control" /></td>';
        col+='<td><input type="time" class="form-control"/></td>';
        col+='</tr>';
        return col;
  }


$('#btnNotify').on('click', function(e){
  var col = "";
  const arr = [];
    var rows_selected = table.column(0).checkboxes.selected();
    if(rows_selected.length<=0){
      showAlert('error','Error','Please select an applicant.');
      return;
    }  
   
    $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });


       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

    $("#tblAppNameN tbody").html(col); 
    $('#modalNotif').modal('show');
 
 });

 $("img").on("error", function () {
   // code to change the URL of a broken image
   $(this).attr("src","../img/profile_imgs/avatar.png"
   );
});
 
 $(document).on('click', '#btnInfo', function () {
    var applicant_id = $(this).data('applicant_id');
    getApplicantInfo(applicant_id);
    $('#modalInfo').modal('show');
    
  });
  
 // $('#modalInfo').modal('show');
 function getApplicantInfo(id){

var data = {
       'id': id,
       'display': "specific"
       };

  $.ajax({
       type: "POST",
       url: "php_operation/applicantcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){

          var len = response.length;
          var col="";
         

             for(var i=0; i<len; i++){
                    
                   
                   $("#infoImg").attr("src","../img/applicants_photo/"+response[i].applicant_photo);
                   $("#btnInfoViewGrade").attr("href","../img/cardphotos/"+response[i].card_photo);
                   
                  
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

$('#btnQualify').on('click', function(e){
  var col = "";
  const arr = [];
    var rows_selected = table.column(0).checkboxes.selected();
    if(rows_selected.length<=0){
      showAlert('error','Error','Please select an applicant.');
      return;
    }  
   
    $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });


       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

    $("#tblAppNameQ tbody").html(col); 
    $('#modalQualify').modal('show');
 
 });

$('#btnDisapprove').on('click', function(e){
  var col = "";
  const arr = [];
    var rows_selected = table.column(0).checkboxes.selected();
    if(rows_selected.length<=0){
      showAlert('error','Error','Please select an applicant.');
      return;
    }  
   
    $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });


       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

    $("#tblAppNameD tbody").html(col); 
    $('#modalDisapprove').modal('show');
 
 });


$('#btnApprove').on('click', function(e){
  var col = "";
  const arr = [];
    var rows_selected = table.column(0).checkboxes.selected();
    if(rows_selected.length<=0){
      showAlert('error','Error','Please select an applicant.');
      return;
    }  
   
    $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });


       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

    $("#tblAppNameA tbody").html(col); 
    $('#modalApprove').modal('show');
 
 });

   $('#btnDisapproveApplicant').on('click', function(e){
    var reason = $("#selDisapprove").val();

    var rows_selected = table.column(0).checkboxes.selected();
    var arrNotif = [];
    var arrApp = [];
      
    //check notif
      $("input[name=chknotifDis]").each(function () {
      var self = $(this);
      if (self.is(':checked')) {
        arrNotif.push(self.attr("id"));
      }
      });
      if(reason==""){
      showAlert('error','Error','Please select a reason of disapproval.');
      return;
       }  

      if(arrNotif.length<=0){
      showAlert('error','Error','Please select atleast one notification type.');
      return;
       }  

      $.each(rows_selected, function(index, rowId){
      // console.log("selected: "+index + "-"+rowId);
       arrApp.push(rowId);
       });
       console.log("selected notif: "+arrNotif);
       console.log("selected app: "+arrApp);

    
   var values = {
     "arrNotif": arrNotif,
     "arrApp": arrApp,
     "reason": reason,
     "display": "disapprove"
   }

    dialog("question",
      "Are you sure you want to disapprove the selected applicants?",
      "This will update any changes in the database",
      values,
      "disapprove" );
   

    });  

   $('#btnApproveApplicant').on('click', function(e){

    var rows_selected = table.column(0).checkboxes.selected();
    var arrNotif = [];
    var arrApp = [];
      
    //check notif
      $("input[name=chknotifApprove]").each(function () {
      var self = $(this);
      if (self.is(':checked')) {
        arrNotif.push(self.attr("id"));
      }
      });
     
      if(arrNotif.length<=0){
      showAlert('error','Error','Please select atleast one notification type.');
      return;
       }  

      $.each(rows_selected, function(index, rowId){
      // console.log("selected: "+index + "-"+rowId);
       arrApp.push(rowId);
       });
       console.log("selected notif: "+arrNotif);
       console.log("selected app: "+arrApp);

    
   var values = {
     "arrNotif": arrNotif,
     "arrApp": arrApp,
     "display": "approve"
   }

    dialog("question",
      "Are you sure you want to approve the selected applicants?",
      "This will update any changes in the database",
      values,
      "approve" );
   

    });  

   $('#btnQualifyApp').on('click', function(e){
    var rows_selected = table.column(0).checkboxes.selected();
    var arrNotif = [];
    var arrApp = [];
      
    //check notif
      $("input[name=chknotif]").each(function () {
      var self = $(this);
      if (self.is(':checked')) {
        arrNotif.push(self.attr("id"));
      }
      });
     
      if(arrNotif.length<=0){
      showAlert('error','Error','Please select atleast one notification type.');
      return;
       }  

      $.each(rows_selected, function(index, rowId){
      // console.log("selected: "+index + "-"+rowId);
       arrApp.push(rowId);
       });
       console.log("selected notif: "+arrNotif);
       console.log("selected app: "+arrApp);

    
   var values = {
     "arrNotif": arrNotif,
     "arrApp": arrApp,
     "display": "qualify"
   }

    dialog("question",
      "Are you sure you want to qualify the selected applicants?",
      "This will update any changes in the database",
      values,
      "qualify" );
   

    });  

    
   $('#btnSendAppoint').on('click', function(e){
 

    var txtDescription = $("#txtDescription").val();
    var txtDate = $("#txtDate").val();
    var txtTime = $("#txtTime").val();
    var txtNotificationAppoint = $("#txtNotificationAppoint").val();

    if(txtNotificationAppoint==""){
      showAlert('error','Error','Please enter the Notification Content');
      return;
       }  
    if(txtDescription==""){
      showAlert('error','Error','Please enter the Appointment Description');
      return;
       }  
    if(txtDate==""){
      showAlert('error','Error','Please enter the Appointment Date');
      return;
       }  
    if(txtTime==""){
      showAlert('error','Error','Please enter the Appointment time');
      return;
       }  


    var rows_selected = table.column(0).checkboxes.selected();
    var arrNotif = [];
    var arrApp = [];
      
    //check notif
      $("input[name=chknotifAppoint]").each(function () {
      var self = $(this);
      if (self.is(':checked')) {
        arrNotif.push(self.attr("id"));
      }
      });
     
      if(arrNotif.length<=0){
      showAlert('error','Error','Please select atleast one notification type.');
      return;
       }  

      $.each(rows_selected, function(index, rowId){
     
       arrApp.push(rowId);
       });
       console.log("selected notif: "+arrNotif);
       console.log("selected app: "+arrApp);

   
   var values = {
     "arrNotif": arrNotif,
     "arrApp": arrApp,
     "txtDescription": txtDescription,
     "txtDate": txtDate,
     "txtTime": txtTime,
     "txtNotificationAppoint": txtNotificationAppoint,
     "display": "appoint"
   }

    dialog("question",
      "Are you sure you want to set an appointment to the selected applicants?",
      "This will update any changes in the database",
      values,
      "appoint" );
  

    });  

    
   $('#btnSendNotif').on('click', function(e){
 

    var txtNotificationN = $("#txtNotificationN").val();
    var txtSubject = $("#txtSubject").val();
   
    if(txtNotificationN==""){
      showAlert('error','Error','Please enter the Notification Content');
      return;
       }  
    if(txtSubject==""){
      showAlert('error','Error','Please enter the Notification Subject');
      return;
       }  
  

    var rows_selected = table.column(0).checkboxes.selected();
    var arrNotif = [];
    var arrApp = [];
      
    //check notif
      $("input[name=chknotifN]").each(function () {
      var self = $(this);
      if (self.is(':checked')) {
        arrNotif.push(self.attr("id"));
      }
      });
     
      if(arrNotif.length<=0){
      showAlert('error','Error','Please select atleast one notification type.');
      return;
       }  

      $.each(rows_selected, function(index, rowId){
     
       arrApp.push(rowId);
       });
       console.log("selected notif: "+arrNotif);
       console.log("selected app: "+arrApp);

   
   var values = {
     "arrNotif": arrNotif,
     "arrApp": arrApp,
     "notif_content": txtNotificationN,
     "subject": txtSubject,
     "display": "notify"
   }

    dialog("question",
      "Are you sure you want to send notification to the selected applicants?",
      "This will update any changes in the database",
      values,
      "notify" );
  

    }); 
 
 
$(document).on('click', '#btnPrintApp', function () { 
  $('#btnInfoViewGrade').hide();

 $('#printViewInfo').printElement({
  css:'extend',
  title:'Applicant Form',
    });

    $('#btnInfoViewGrade').show();
    
    
  });


$(document).on('click', '#loadbtn1', function () { 
   
  window.location = setParams();
    
  });

$(document).on('click', '#loadbtn2', function () { 
  //var daterange = $('#daterange').val();  
  console.log("startDate: " + startDate);
  console.log("endDate: " + endDate);
  if(startDate=="" || endDate==""){
    showAlert('error','Error','Please select the start and end date');
    return;
  }

  //var url= window.location.href; 
  var url= setParams(); 
  console.log("url: " + url); 
  url = url+"&startDate="+startDate+"&endDate="+endDate;
  window.location = url;

  });

$(document).on('click', '#btnFilterReset', function () { 

  var url=  'index.php';
  console.log("url: " + url); 
  window.location = url;

  });

$(document).on('click', '#loadbtn3', function () { 
  var txtMinGrade = $('#txtMinGrade').val();  
  var txtMaxGrade = $('#txtMaxGrade').val();  
  var txtNumApplicant = $('#txtNumApplicant').val();  
   
  if(txtMinGrade=="" ){
    showAlert('error','Error','Please enter the minimum grade');
    return;
  }
  if(txtMaxGrade=="" ){
    showAlert('error','Error','Please enter the maximum grade');
    return;
  }
  if(txtNumApplicant=="" ){
    showAlert('error','Error','Please enter the number of applicants');
    return;
  }

  var url= setParams(); 
  console.log("url: " + url); 
  url+="&min="+txtMinGrade+"&max="+txtMaxGrade+"&numApp="+txtNumApplicant;
  window.location = url;

 });

  function setParams(){
    let searchParams = new URLSearchParams(window.location.search);
    var url="index.php?";

    if(searchParams.has('scholarid')) url+="scholarid="+searchParams.get('scholarid')+"&";
 
    var course = $('#selcourse').val(); 
    var qualification = $('#selqualification').val(); 
    var gender = $('#selgender').val(); 
    var tribe = $('#seltribe').val(); 
    var barangay = $('#selbarangay').val(); 
    var district = $('#seldistrict').val(); 
    url+= "course="+course+"&qualification="+qualification+"&gender="+gender+"&tribe="+tribe+"&barangay="+barangay+"&district="+district;  
    return url;
  }
  
  function archiveApplicant(values){
  showLoading('Archiving the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/applicantcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The following applicants has been successfully archived!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
function addPlaceholderPoints(){
  return '<br/><small><i>Press enter to change score</i></small>';
}
function addTotalPoints(){
  var point_grade = parseInt(removeLabel($('#point_grade').text()));
  var point_eco_stat = parseInt(removeLabel($('#point_eco_stat').text()));
  var points_emp_stat = parseInt(removeLabel($('#points_emp_stat').text()));
  var points_siblings = parseInt(removeLabel($('#points_siblings').text()));
  var points_scholar = parseInt(removeLabel($('#points_scholar').text()));
  var total = point_grade + point_eco_stat + points_emp_stat + points_siblings + points_scholar;
  $('#points_total').html(total+'pts');

  
}
function removeLabel(val){
  return val.replace("pts", "");
}
$(document).on('click', '#btnEditPointGrade', function () {
	   var inputtxtval = $('#point_grade').text();
	    inputtxtval =  inputtxtval.replace("pts", "");
      var inputtxt ='<input type="number" id="ptsGrade"  maxlength="3"  size="2" value="'+inputtxtval+'" />'+addPlaceholderPoints();
       $('#disPointGrade').html(inputtxt);
	   var txt = $(this).find('input');
	    $(txt).focus();
       });

  $(document).on('keypress', '#ptsGrade', function (event) {
  if (event.keyCode == 13) { 
  var inputtxtval = $(this).val();
  if(inputtxtval>20){
    showAlert('error','Error','Points must be from (0-20) only!');
    return;
  }

  $('#point_grade').html(inputtxtval+'pts');
  $('#disPointGrade').html('<button class="btn btn-outline-warning btn-sm" id="btnEditPointGrade"><small>EDIT</small></button>');
  addTotalPoints();
  }
  });

  $(document).on('click', '#btnEditPointES', function () {
	   var inputtxtval = $('#point_eco_stat').text();
	    inputtxtval =  inputtxtval.replace("pts", "");
      var inputtxt ='<input type="number" id="ptsES"  maxlength="3"  size="2" value="'+inputtxtval+'" />'+addPlaceholderPoints();
       $('#disPointES').html(inputtxt);
	   var txt = $(this).find('input');
	    $(txt).focus();
       });

  $(document).on('keypress', '#ptsES', function (event) {
  if (event.keyCode == 13) { 
  var inputtxtval = $(this).val();
  if(inputtxtval>20){
    showAlert('error','Error','Points must be from (0-20) only!');
    return;
  }
  $('#point_eco_stat').html(inputtxtval+'pts');
  $('#disPointES').html('<button class="btn btn-outline-warning btn-sm" id="btnEditPointES"><small>EDIT</small></button>');
  addTotalPoints();
  }
  });

  $(document).on('click', '#btnEditPointPES', function () {
	   var inputtxtval = $('#points_emp_stat').text();
	    inputtxtval =  inputtxtval.replace("pts", "");
      var inputtxt ='<input type="number" id="ptsPES"  maxlength="3"  size="2" value="'+inputtxtval+'" />'+addPlaceholderPoints();
       $('#disPointPES').html(inputtxt);
	   var txt = $(this).find('input');
	    $(txt).focus();
       });

  $(document).on('keypress', '#ptsPES', function (event) {
  if (event.keyCode == 13) { 
  var inputtxtval = $(this).val();
  if(inputtxtval>20){
    showAlert('error','Error','Points must be from (0-20) only!');
    return;
  }
  $('#points_emp_stat').html(inputtxtval+'pts');
  $('#disPointPES').html('<button class="btn btn-outline-warning btn-sm" id="btnEditPointPES"><small>EDIT</small></button>');
  addTotalPoints();
  }
  });
  $(document).on('click', '#btnEditPointSib', function () {
	   var inputtxtval = $('#points_siblings').text();
	    inputtxtval =  inputtxtval.replace("pts", "");
      var inputtxt ='<input type="number" id="ptsSib"  maxlength="3"  size="2" value="'+inputtxtval+'" />'+addPlaceholderPoints();
       $('#disPointSib').html(inputtxt);
	   var txt = $(this).find('input');
	    $(txt).focus();
       });

  $(document).on('keypress', '#ptsSib', function (event) {
  if (event.keyCode == 13) { 
  var inputtxtval = $(this).val();
  if(inputtxtval>20){
    showAlert('error','Error','Points must be from (0-20) only!');
    return;
  }
  $('#points_siblings').html(inputtxtval+'pts');
  $('#disPointSib').html('<button class="btn btn-outline-warning btn-sm" id="btnEditPointSib"><small>EDIT</small></button>');
  addTotalPoints();
  }
  });
  $(document).on('click', '#btnEditPointSch', function () {
	   var inputtxtval = $('#points_scholar').text();
	    inputtxtval =  inputtxtval.replace("pts", "");
      var inputtxt ='<input type="number" id="ptsSch"  maxlength="3"  size="2" value="'+inputtxtval+'" />'+addPlaceholderPoints();
       $('#disPointSch').html(inputtxt);
	   var txt = $(this).find('input');
	    $(txt).focus();
       });

  $(document).on('keypress', '#ptsSch', function (event) {
  if (event.keyCode == 13) { 
  var inputtxtval = $(this).val();
  if(inputtxtval>20){
    showAlert('error','Error','Points must be from (0-20) only!');
    return;
  }
  $('#points_scholar').html(inputtxtval+'pts');
  $('#disPointSch').html('<button class="btn btn-outline-warning btn-sm" id="btnEditPointSch"><small>EDIT</small></button>');
  addTotalPoints();
  }
  });


</script>
 </body>
</html>
