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
  <?php include 'components/header_archived.php'; ?>
 
  <div class="content-wrapper"> 
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Archived Accounts</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">Archived Accounts</li>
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
              
                  <p><b id="titleFilter" class="text-primary"></b></p>
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                      <table id="tblApplicant" class="table table-bordered" cellspacing="0" width="100%">
                        <thead>
                          <tr>
                            <th></th>
                            <th>#</th>
                            <th>Name</th>
                            <th>School</th>
                            <th>Course</th>
                            <th>Scholarship</th>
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
                         
                            <button type="button" id="btnRecover" class="btn btn-outline-success"><i class="fas fa-sync mr-2"></i> Recover</button> 
                              
                       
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
            <?php include 'components/modal_archive.php'; ?>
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
  var data = {'display': "all"};
  let searchParams = new URLSearchParams(window.location.search);
  
  if(searchParams.has('scholarid')) Object.assign(data, {'srch_scholar': searchParams.get('scholarid')});
  if(searchParams.has('course')) Object.assign(data, {'srch_course': searchParams.get('course')});
  if(searchParams.has('school')) Object.assign(data,{'srch_school': searchParams.get('school')});
  if(searchParams.has('selstatus')) Object.assign(data,{'srch_status': searchParams.get('selstatus')}); 
  
  // console.log(data);
  // console.log(Object.keys(data).length);
  getArchivedData(data);
 
    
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
      if(type == "qualify") qualifyApplicant(values);
      if(type == "appoint") setAppointmentApplicant(values);
      if(type == "approve") approveApplicant(values);
      if(type == "disapprove") disapproveApplicant(values);
      if(type == "notify") sendNotifApplicant(values);
      if(type == "recover") recoverApplicant(values);
      

  }
  });
}
   

function recoverApplicant(values){
  showLoading('Recorerving the selected applicants data..');
  $.ajax({
    type: "POST",
    url: "php_operation/archivecode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The following applicants data has been successfully recovered!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}

function setFilterText(len,scholarship){

  let searchParams = new URLSearchParams(window.location.search);
  var sch = (searchParams.has('scholarid') && searchParams.get('scholarid')!="all")?scholarship:'All Programs';
  
  var col  = "";
   
  col+= 'Filter - '+sch+' - '+len+' result/s';
  $('#titleScholarship').html(sch);
  return col;

}
function getArchivedData(data){

  restartDatatable("#tblApplicant");
  $.ajax({
       type: "POST",
       url: "php_operation/archivecode.php",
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
         var school= response[i].school; 
         var course= response[i].course; 
     

           col+='<tr>';
           col+='<td>'+id+'</td>';
           col+='<td> '+(i+1)+' </td>';
           col+='<td> '+name+' </td>';
           col+='<td> '+school+' </td>';
           col+='<td> '+course+' </td>';
           col+='<td> '+scholarship+' </td>'; 
         //  col+='<td> '+qualification+' </td>';
           col+='<td> '+setStatus(qualification,approve,qual_type)+' </td>';
           col+='<td> '+setOption(scholarship_id,name,id,date_submit_time)+' </td>';
           col+='</tr>';


        }
          }
         
            

            $("#table_load").hide();

        $("#tblApplicant tbody").append(col);
            initDatatable("#tblApplicant");
        }

        });
      }

   
      function setOption(scholarship_id,applicant_name,applicant_id,date_submit_time,files){
        var col="";
        col+='<button class="btn btn-default btn-sm" id="btnInfo" data-applicant_id="'+applicant_id+'"><i class="fas fa-info-circle"></i></button> ';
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
       url: "php_operation/archivecode.php",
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
 

$(document).on('click', '#btnFilterReset', function () { 

  var url=  'archived.php';
  console.log("url: " + url); 
  window.location = url;

  });
 

  function setParams(){
    let searchParams = new URLSearchParams(window.location.search);
    var url="archived.php?";

    if(searchParams.has('scholarid')) url+="scholarid="+searchParams.get('scholarid')+"&";
 
    var course = $('#selcourse').val(); 
    var selschool = $('#selschool').val(); 
    var selstatus = $('#selstatus').val(); 
   
    url+= "course="+course+"&school="+selschool+"&selstatus="+selstatus;  
    return url;
  }
  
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
       url: "php_operation/archivecode.php",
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
      $('#btnRecover').on('click', function(){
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
    $('#modalRecover').modal('show');
 
 });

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

  $('#btnSendRecover').on('click', function(e){
    
  

    var rows_selected = table.column(0).checkboxes.selected();
    var arrApp = [];
      
      $.each(rows_selected, function(index, rowId){
     
       arrApp.push(rowId);
       });
       
       console.log("selected app: "+arrApp);

   
   var values = { 
     "arrApp": arrApp, 
     "display": "recover"
   }

    dialog("question",
      "Are you sure you want to recover to the selected applicants?",
      "This will not undo any changes in the database",
      values,
      "recover" );
  

    }); 
</script>
 </body>
</html>
