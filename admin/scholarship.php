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
            <h1 class="m-0 text-dark">Manage Scholarship</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="scholarship.php">Manage Scholarship</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Scholarship</h2>
                
              </div>
              <div class="card-body">
           
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblScholar" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Grade</th>
                        <th>Image</th>
                        <th>Options</th>
                      </tr>
                    </thead>
                    <tbody> 
                    
                    </tbody>
                  </table>
                  </div>
                
                </div>
            
                <div class="row ">
                          <div class="col-12">
                         
                            <button type="button" id="btnAddScholarship" class="btn btn-outline-success"><i class="fas fa-plus-circle mr-2"></i> Add Scholarship</button>
                           
                       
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
            <?php include 'components/modal_scholarship.php'; ?>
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
  
  getScholarData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getScholarData(data){ 

  restartDatatable("#tblScholar");
  $.ajax({
       type: "POST",
       url: "php_operation/scholarcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setNotifData(response);
        else{
          $("#tblScholar tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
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
        var title = response[i].title;
        var description = response[i].description;
        var apply_status = response[i].apply_status;
        var min_grade = response[i].min_grade;
        var bg_image = response[i].bg_image;  
        var activate = response[i].activate;  
        var date_until = response[i].date_until;  
        var date_until_orig = response[i].date_until_orig;  

        var dataVal = setData(id,title,description,date_until,date_until_orig,apply_status,min_grade,bg_image,activate);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ title +' </td>';
        col+='<td> '+ description + ' <br/> <small>' + date_until + ' </small> </td>';
        col+='<td> '+setScholarStatus(apply_status) +' </td>';
        col+='<td> '+ min_grade +' </td>';    
        col+='<td> <img src="https://ebsublob.blob.core.windows.net/ebsu/scholar_bg-image/'+bg_image+'" width="50" height="50" class="img-thumbnail" /> </td>';
        col+='<td> '+ setOption(dataVal,activate) + ' </td>';  
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblScholar tbody").append(col); 
      initDatatableNormal("#tblScholar");
    }
 
    function setOption(data,activate){
        var col="";
        col+='<button class="btn btn-outline-warning btn-sm" id="btnEdit" "'+data+'" ><i class="fas fa-pencil-alt"></i></button> ';
        col+='<button class="btn btn-outline-danger btn-sm" id="btnReq"  "'+data+'" ><i class="fas fa-folder-open"></i></button> ';
        col+='<button class="btn btn-outline-success btn-sm" id="btnDisplay" "'+data+'" ><i class="fas fa-'+((activate=='0')?'eye-slash':'eye') + '"></i></button> ';
       
        return col;
    }
    function setData(id,title,description,date_until,date_until_orig,apply_status,min_grade,bg_image,activate){
      var col="";
      col+=' data-id="'+id+'" '; 
      col+=' data-title="'+title+'" '; 
      col+=' data-description="'+description+'" '; 
      col+=' data-date_until="'+date_until+'" '; 
      col+=' data-date_until_orig="'+date_until_orig+'" '; 
      col+=' data-apply_status="'+apply_status+'" '; 
      col+=' data-min_grade="'+min_grade+'" '; 
      col+=' data-bg_image="'+bg_image+'" '; 
      col+=' data-activate="'+activate+'" '; 

      return col;
    }
 
 

 
    $(document).on('click', '#btnReq', function () {
    var id = $(this).data('id');  
    var title = $(this).data('title');  

    getRequirements(id);

    $('#txtIdReq').val(id);   
    $('#modaltitleReq').text(title);   
    $('#modalReqScholarship').modal('show');
    
  });
 
  function getRequirements(scholarship_id){
  
  var data = {
         'display': "requirements",
         'scholarship_id': scholarship_id
         };
  
    $.ajax({
         type: "POST",
         url: "php_operation/scholarcode.php",
         data: data,
         dataType: 'JSON',
         success:  function(response){
  
   
            var len = response.length;
            var col="";
          
            col+='<tr>';   
         
            col+='<td>';
            col+='<div class="form-check">';
            col+='<input type="checkbox" class="form-check-input" id="chkReqAll">';
            col+='<label class="form-check-label" for="chkReqAll">(Check All)</label>';
            col+=' </td>';
            col+='</tr>';
           
          
            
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
  

              col+= setListReq('certofresidency',certofresidency,certofresidency_stat); 
              col+= setListReq('certofindigency',certofindigency,certofindigency_stat); 
              col+= setListReq('certofmoral',certofmoral,certofmoral_stat); 
              col+= setListReq('certoftaxparents',certoftaxparents,certoftaxparents_stat);
              col+= setListReq('certofaccreditation',certofaccreditation,certofaccreditation_stat);
              col+= setListReq('salnofparents',salnofparents,salnofparents_stat); 
              col+= setListReq('familydatasheet',familydatasheet,familydatasheet_stat); 
              col+= setListReq('medcert',medcert,medcert_stat);
              col+= setListReq('certoflawschool',certoflawschool,certoflawschool_stat);
              col+= setListReq('swornstatement',swornstatement,swornstatement_stat);
              col+= setListReq('certofgwa',certofgwa,certofgwa_stat); 
              col+= setListReq('philsatresult',philsatresult,philsatresult_stat); 
              col+= setListReq('birthcert',birthcert,birthcert_stat); 
              col+= setListReq('recommendation',recommendation,recommendation_stat); 
              col+= setListReq('certofconfirmation',certofconfirmation,certofconfirmation_stat); 
              col+= setListReq('proofofenrollment',proofofenrollment,proofofenrollment_stat);
              col+= setListReq('certofadmission',certofadmission,certofadmission_stat); 
             
             
    
                
               }

              //console.log(col);
             $("#reqList").html(col);
          
   
          // console.log(col);
             
          }
  
          });
        }
  function setListReq(id,title,status){
    const isChecked = (status)?"checked":"";
    var col='';
    col+='<tr>';
    col+='<td>';
    col+='<div class="form-check">';
    col+='<input type="checkbox" name="chkReq" class="form-check-input" id="'+id+'" '+isChecked+' >';
    col+='<label class="form-check-label" for="'+id+'">'+ title +'</label>';
    col+='</div>';
    col+='</td>';
    col+='</tr>';
    return col;     
  }    
  
  
$(document).on('click', '#btnUpdateReq', function () {
      var scholarship_id = $('#txtIdReq').val();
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
     
    console.log(scholarship_id);
     console.log(arrChecked);
     console.log(arrUnchecked);

   
   var values = {
     "scholarship_id": scholarship_id,
     "reqlist_checked": arrChecked,
     "reqlist_unchecked": arrUnchecked,
     "display": "update_requirements"
   }

    dialog("question",
      "Are you sure you want to update the requirements?",
      "This will update any changes in the database",
      values,
      "update_requirements" );
   
  
  });
  

    $(document).on('click', '#btnEdit', function () {
    var id = $(this).data('id'); 
    var title = $(this).data('title'); 
    var description = $(this).data('description'); 
    var date_until = $(this).data('date_until'); 
    var date_until_orig = $(this).data('date_until_orig'); 
    var apply_status = $(this).data('apply_status'); 
    var min_grade = $(this).data('min_grade'); 
    var bg_image = $(this).data('bg_image');  

    $('#txtId').val(id);  
    $('#txtTitle').val(title);  
    $('#txtDescription').val(description);  
    $('#selStatus').val(apply_status).trigger('change');
    $('#txtGrade').val(min_grade);  
    $('#txtDateUntil').val(date_until_orig);
  //  alert(date_until_orig); 
    
    $('#a_output').attr('src','../img/scholar_bg-image/'+bg_image);  
    $('#modalEditScholarship').modal('show');
    
  });
 
 
    $(document).on('click', '#btnDisplay', function () {
    var id = $(this).data('id'); 
    var activate = $(this).data('activate');  

    var statusLabel =(activate==0)?'Show':'Hide';  

    var values = {
     "id": id,
     "activate": activate, 
     "display": "activate"
   }

    dialog("question",
      "Are you sure you want to "+statusLabel+" the scholarship?",
      "This will "+statusLabel+" the scholarship in the applicant dashboard",
      values,
      "activate" );
    
  });
 
    $(document).on('click', '#btnAddScholarship', function () {
    
    $('#modalAddScholarship').modal('show');
    
  });


function validateimage(input,id) {;
		 var fileName = input.files[0].name;
    $(id).attr('src',window.URL.createObjectURL(input.files[0]));
    console.log(window.URL.createObjectURL(input.files[0]));
    }


    $(document).on('click', '#btnUpdate', function () {
    var id = $('#txtId').val(); 
    var title = $('#txtTitle').val(); 
    var description = $('#txtDescription').val(); 
    var sel_status = $('#selStatus').val(); 
    var min_grade = $('#txtGrade').val(); 
    var date_until = $('#txtDateUntil').val(); 
     
    if(title==''){
    showAlert('error','Error','Please enter the title.');
    return;
      }  
    if(min_grade==''){
    showAlert('error','Error','Please enter minimum grade.');
    return;
      }
    if(sel_status==''){
    showAlert('error','Error','Please select status.');
    return;
      }
    if(date_until==''){
    showAlert('error','Error','Please enter the date until.');
    return;
      }
      
      
   var values = {
     "id": id,
     "title": title,
     "description": description,
     "min_grade": min_grade,
     "sel_status": sel_status,
     "date_until": date_until,
     "display": "update"
   }

    dialog("question",
      "Are you sure you want to update the scholarship?",
      "This will update any changes in the database",
      values,
      "update" );
    
  });

    $(document).on('click', '#btnSave', function () {
    var title = $('#txtTitle_a').val(); 
    var description = $('#txtDescription_a').val(); 
    var sel_status = $('#selStatus_a').val(); 
    var min_grade = $('#txtGrade_a').val(); 
    var date_until = $('#txtDateUntil_a').val(); 
     
    var file_len = $('#a_file_a').get(0).files.length;
    if (file_len==0) {
    showAlert('error','Error','Please choose a background image.');
    return;
    }

    if(title==''){
    showAlert('error','Error','Please enter the title.');
    return;
      }  
    if(min_grade==''){
    showAlert('error','Error','Please enter minimum grade.');
    return;
      }
    if(sel_status==''){
    showAlert('error','Error','Please select status.');
    return;
      }
    if(date_until==''){
    showAlert('error','Error','Please enter the date until.');
    return;
      }
   
      
      
   var values = { 
     "title": title,
     "description": description,
     "min_grade": min_grade,
     "sel_status": sel_status,
     "date_until": date_until,
     "display": "add"
   }

    dialog("question",
      "Are you sure you want to add a new scholarship?",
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
      if(type == "add") addScholarship(values); 
      if(type == "update") updateScholarship(values);  
      if(type == "activate") activateScholarship(values);  
      if(type == "update_requirements") updateRequirements(values);  
      

  }
  });
}

function updateRequirements(values){
  $.ajax({
    type: "POST",
    url: "php_operation/scholarcode.php",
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


function addScholarship(values){
  $.ajax({
    type: "POST",
    url: "php_operation/scholarcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      var id = response[0].id;

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
     //   showAlert('success','Success','New Entry Added!');
       console.log("id: "+ id);
    
          var file_len = $('#a_file_a').get(0).files.length;
          if (file_len>0) {
            uploadPics(id,'#a_file_a');
          }else{
            showAlert('success','Success','New Scholarship Added!');
          }
        
          

      } 
    }
  });
}


function activateScholarship(values){
  $.ajax({
    type: "POST",
    url: "php_operation/scholarcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      var id = response[0].id;

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
        showAlert('success','Success','Scholarship Updated!');
       
          

      } 
    }
  });
}

function updateScholarship(values){
  $.ajax({
    type: "POST",
    url: "php_operation/scholarcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      var id = response[0].id;

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
       // showAlert('success','Success','New Entry Added!');
       console.log("id: "+ id);
       
          var file_len = $('#a_file').get(0).files.length;
          if (file_len>0) {
            uploadPics(id,'#a_file');
          }else{
            showAlert('success','Success','Scholarship updated!');
          }
          

      } 
    }
  });
}


function uploadPics(id,fileId){

var file = $(fileId)[0].files[0]; 
var fdata = new FormData();
fdata.append('file',file);
fdata.append('id',id);
fdata.append('display','add_image');
uploadImage(fdata,'edit');

}


var uploadImage = function (data,type) {
var xhr = new XMLHttpRequest();
xhr.open("POST", "php_operation/scholarcode.php", true);
xhr.upload.addEventListener("progress", progressHandler, false);

if(type=="edit") xhr.addEventListener("load", completeHandler, false);
if(type=="add") xhr.addEventListener("load", completeHandler_add, false);
xhr.addEventListener("error", errorHandler, false);
xhr.addEventListener("abort", abortHandler, false);
xhr.send(data);
};	
function progressHandler(event) {

$('#upload_status').text( "Uploading... please wait"); 
showLoading('Uploading images to server . Please wait...');

}

function completeHandler_add(event) {
var response = event.target.responseText;
var responseArray = JSON.parse(response); 
console.log(JSON.stringify(response));

var status = responseArray[0].status;
var error = responseArray[0].error;

if(status=="success"){ 
showAlert('success','Success','New Scholarship Added!');

}else{
showAlert('error','Error',error);
}

} 
function completeHandler(event) {
var response = event.target.responseText;
var responseArray = JSON.parse(response); 
console.log(JSON.stringify(response));
console.log((response));

var status = responseArray[0].status;
var error = responseArray[0].error;


if(status=="success"){ 
showAlert('success','Success','Scholarship Updated!'); 
}else{
showAlert('error','Error',error);
}

} 

function errorHandler(event) {
$('#upload_status').text("Upload Failed.Please check your internet connection or select another image. "); 

}

function abortHandler(event) {
$('#upload_status').text("Upload Aborted.Please try again."); 

}

</script>
 </body>
</html>
