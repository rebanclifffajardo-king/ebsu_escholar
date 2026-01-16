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
  <?php include 'components/header_manage.php'; ?>
 
  <div class="content-wrapper"> 
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">List of Students Record and Schedule</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active">List of Students Record and Schedule</li>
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

                      <table id="tblStudentRecord" class="table table-bordered" cellspacing="0" width="100%">
                      
                      <thead>
                          <tr>
                            <th></th>
                            <th>#</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>School</th>
                            <th>Course</th>
                            <th>SY</th>
                            <th>Sem</th>
                            <th>Sched Fees</th>
                            <th>Grade Sub.</th>
                            <th>Ave. Grade</th>
                            <th>Ent. Balance</th> 
                            <th>Record</th>
                          </tr>
                        </thead>
                        <tbody> 
                        </tbody>
                      </table>
                      <hr/>
                  
                      <div class="row ">
                          <div class="col-12">
                         
                             <button type="button" id="btnNotify" class="btn btn-outline-info"><i class="fa fa-paper-plane mr-2"></i> Notification</button>
                            <button type="button" id="btnRequest" class="btn btn-outline-primary"><i class="fas fa-folder mr-2"></i> Request Document</button>  
                              
                       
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
            <?php include 'components/modal_manage.php'; ?>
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

$('#studRecCourseView').hide(); 
$('#studRecCourse').hide(); 
$('#btnViewTuitRec').hide();
//get applicants
checkParams();


function checkParams(){
  var data = {'display': "all"};
  let searchParams = new URLSearchParams(window.location.search);
  
  if(searchParams.has('scholarid')) Object.assign(data, {'srch_scholar': searchParams.get('scholarid')});
  if(searchParams.has('course')) Object.assign(data, {'srch_course': searchParams.get('course')});
  if(searchParams.has('school')) Object.assign(data,{'srch_school': searchParams.get('school')});
  if(searchParams.has('sy')) Object.assign(data,{'srch_sy': searchParams.get('sy')});
  if(searchParams.has('sem')) Object.assign(data,{'srch_sem': searchParams.get('sem')});
  if(searchParams.has('startDate')) Object.assign(data,{'srch_startDate': searchParams.get('startDate')});
  if(searchParams.has('endDate')) Object.assign(data,{'srch_endDate': searchParams.get('endDate')});
  if(searchParams.has('startDate1')) Object.assign(data,{'srch_startDate1': searchParams.get('startDate1')});
  if(searchParams.has('endDate1')) Object.assign(data,{'srch_endDate1': searchParams.get('endDate1')});
  if(searchParams.has('sub_grade')) Object.assign(data,{'srch_sub_grade': searchParams.get('sub_grade')}); 
  
  // console.log(data);
  // console.log(Object.keys(data).length);
  getStudentRecord(data);
 
    
}
function setAppointNames(name){
    var col="<tr>";
        col+='<td>'+ name +'</td>'; 
        col+='</tr>';
        return col;
  }

function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) { 
      if(type == "notify") sendNotifApplicant(values);
      if(type == "new_record") createStudRecord(values);
      if(type == "leave") leaveRequest(values);
      if(type == "change") changeStatus(values);
      if(type == "request") sendRequest(values);
      

  }
  });
}

function sendRequest(values){
 // alert('sending');
  $.ajax({
      url: 'php_operation/sendrequesttoinstitution.php',
      type: "POST",
      data: values,
      dataType: 'JSON',
      success: function (response) {
      //  alert(response);
        var status = response[0].status;
        var error = response[0].error;
        if(status=="success")  showAlert('success','Success','Request has been successfully sent to institution!');
        if(status=="error")  showAlert('error','Error',error);

      }
    });

}


function changeStatus(values){
  showLoading('Changing the status of the selected applicant..');
  $.ajax({
    type: "POST",
    url: "php_operation/studentrecordcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The student status has been successfully updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
 


function leaveRequest(values){
  showLoading('Filing a leave request of the selected applicant..');
  $.ajax({
    type: "POST",
    url: "php_operation/studentrecordcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The leave request has been successfully created!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
 
 


function createStudRecord(values){
  showLoading('Updating the record of the selected applicant..');
  $.ajax({
    type: "POST",
    url: "php_operation/studentrecordcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','The student record has been successfully created!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
    }
  });
}
 
 


function sendNotifApplicant(values){
  showLoading('Sending notification to the selected applicants..');
  $.ajax({
    type: "POST",
    url: "php_operation/studentrecordcode.php",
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
 
 



function setFilterText(len,scholarship){

  let searchParams = new URLSearchParams(window.location.search);
  var sch = (searchParams.has('scholarid') && searchParams.get('scholarid')!="all")?scholarship:'All Programs';

  var col  = "";

  col+= 'Filter - '+sch+' - '+len+' result/s';
  $('#titleScholarship').html(sch);
  return col;

}
function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getStudentRecord(data){
  restartDatatable("#tblStudentRecord");
  $.ajax({
       type: "POST",
       url: "php_operation/studentrecordcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){

          var len = response.length;
          var col="";

          if(len>0){
            $("#titleFilter").text(setFilterText(len,response[0].scholarship));
          

          for(var i=0; i<len; i++){

         var id = response[i].id;
         var applicant_id = response[i].applicant_id;
         var pic = response[i].pic;
         var info_id = response[i].info_id;
         var scholar_id = checkNull(response[i].scholar_id);
         var name = checkNull(response[i].name);
         var school = checkNull(response[i].school);
         var course = checkNull(response[i].course);
         var sy =  checkNull(response[i].school_year);
         var sem= checkNull(response[i].semester); 
         var sched_fees= checkNull(response[i].schedule_fee); 
         var grade_sub= checkNull(response[i].submit_grade); 
         var ave_grade= checkNull(response[i].grade); 
         var ent_bal= checkNull(response[i].entitlement); 
         var course_duration= checkNull(response[i].course_duration); 
         var school_system= checkNull(response[i].school_system); 
         var sem_status= checkNull(response[i].sem_status); 
      
      

           col+='<tr>';
           col+='<td>'+applicant_id+'</td>';
           col+='<td> '+(i+1)+' </td>';
           col+='<td> '+scholar_id+' </td>';
           col+='<td> '+name+' </td>';
           col+='<td> '+school+' </td>';
           col+='<td> '+course+' </td>';
           col+='<td> '+sy+' </td>';
           col+='<td> '+sem+' </td>';
           col+='<td> '+sched_fees+' </td>';
           col+='<td> '+grade_sub+' </td>';
           col+='<td> '+ave_grade+' </td>';
           col+='<td> '+ent_bal+' </td>';  
           col+='<td> '+setOption(id,info_id,name,scholar_id,school,course,pic,sy,sem,course_duration,school_system,sem_status)+' </td>';
           col+='</tr>';

        }
          }
         
          
            $("#table_load").hide();
          
        $("#tblStudentRecord tbody").append(col);
            initDatatable("#tblStudentRecord");
        }

        });
      }

   
      function setOption(id,info_id,name,scholar_id,school,course,pic,sy,sem,course_duration,school_system,sem_status){
        var col="";
        col+='<button class="btn btn-default btn-sm" id="btnRecord" ';
        col+=' data-id="'+id+'" ';
        col+=' data-info_id="'+info_id+'" ';
        col+=' data-name="'+name+'" ';
        col+=' data-scholar_id="'+scholar_id+'" ';
        col+=' data-school="'+school+'" ';
        col+=' data-course="'+course+'" ';
        col+=' data-pic="'+pic+'" ';
        col+=' data-sy="'+sy+'" ';
        col+=' data-sem="'+sem+'" ';
        col+=' data-course_duration="'+course_duration+'" ';
        col+=' data-school_system="'+school_system+'" ';
        col+=' data-sem_status="'+sem_status+'" ';
        col+='><i class="fa fa-folder-open"></i></button> ';
        return col;
    }

    $('#tblStudentRecord tbody').on( 'click', 'tr', function () {
        $(this).toggleClass('selected');
    } );
    $(document).on('click', '#btnRecord', function () {
    var id = $(this).data('id');
    var name = $(this).data('name');
    var scholar_id = $(this).data('scholar_id');
    var school = $(this).data('school');
    var course = $(this).data('course');
    var pic = $(this).data('pic');
    var sy = $(this).data('sy');
    var sem = $(this).data('sem');
    var info_id = $(this).data('info_id');
    var course_duration = $(this).data('course_duration');
    var school_system = $(this).data('school_system');
    var sem_status = $(this).data('sem_status');
     
    $("#infoImg").attr("src","../img/applicants_photo/"+pic);

    $('#leaveId').val(id); //for options: leave, shift, etc
    $('#school_info_id').val(info_id); //for options: leave, shift, etc

    $('#leaveId_dis').val(id); //for options: disqualified, ongoing
    $('#school_info_id_dis').val(info_id); //for options: disqualified, ongoing

    $('#infoId').html(scholar_id);
    $('#infoName').html(name);
    $('#infoCourse').html(course); 

    $('#studSchool').html(school);
    $('#studDur').html(course_duration);
    $('#studSemType').html(school_system); 
    console.log(setStatus(sem_status,'',''));
    $('#studStat').html(setStatus(sem_status,'','')); 

    (sy =='-')?setStudRecInfo(id,info_id):setRecCourseView(info_id,name);

    $('#studRecModal').modal('show'); 
    
  });

    $(document).on('click', '#btnLeave', function () {
    var sy = $('#txtSchYearLeave').val(); 
    var sem = $('#selSemLeave').val(); 
    var id = $('#leaveId').val();  
    var school_info_id = $('#school_info_id').val();  
   
    if(startDateL=="" || endDateL==""){
    showAlert('error','Error','Please select the start and end date');
    return;
      }
    if(sy==""){
    showAlert('error','Error','Please enter the school year');
    return;
      }  
    if(sem==""){
    showAlert('error','Error','Please enter the semester');
    return;
      }  

  
      var values = {
        "sem": sem,
        "sy": sy,
        "startDate": startDateL,
        "endDate": endDateL,
        "id": id,
        "school_info_id": school_info_id,
        "display": "leave"
   }

    dialog("question",
      "Are you sure you want to file a leave for the selected applicant?",
      "This will not undo any changes in the database",
      values,
      "leave" );
    
  });
 

 
  $(document).on('click', '#btnChangeStat', function () { 
      var stat = $('#selStatDis').val(); 
      var reason = $('#txtReason').val(); 
      var sy = $('#txtSchYearDis').val();  
      var sem = $('#selSemDis').val();  
      var school_info_id = $('#school_info_id_dis').val();  
      var id = $('#leaveId_dis').val();  
    
      if(stat=="" ){
      showAlert('error','Error','Please select the status');
      return;
        }
      if(reason==""){
      showAlert('error','Error','Please enter the reason');
      return;
        }  
      if(sem==""){
      showAlert('error','Error','Please enter the semester');
      return;
        }  
      if(sy==""){
      showAlert('error','Error','Please enter the school year');
      return;
        }  

    
        var values = {
          "sem": sem,
          "sy": sy,
          "stat": stat,
          "reason": reason,
          "id": id,
          "school_info_id": school_info_id,
          "display": "change"
       }

      dialog("question",
        "Are you sure you want to change the status for the selected applicant?",
        "This will not undo any changes in the database",
        values,
        "change" );
      
     
  });

 
  $(document).on('click', '#btnSaveCourse', function () { 
    var txtSchoolId = $('#txtSchoolId').val();
    var txtCourseDur = $('#txtCourseDur').val();
    var selSemType = $('#selSemType').val();
    var txtSchYear = $('#txtSchYear').val();
    var selYrLvl = $('#selYrLvl').val();
    var txtEnt = $('#txtEnt').val();
    var txtSchId = $('#txtSchId').val();
    var txtInfoId = $('#txtInfoId').val();
  
    if(txtSchoolId==''){
      showAlert('error','Error','Please enter the student school id.');
      return;
       }  
    if(txtCourseDur==''){
      showAlert('error','Error','Please enter the course duration.');
      return;
       }  
    if(selSemType==''){
      showAlert('error','Error','Please select the course type');
      return;
       }  
    if(txtSchYear==''){
      showAlert('error','Error','Please enter the school year.');
      return;
       }  
    if(selYrLvl==''){
      showAlert('error','Error','Please select the current year level.');
      return;
       }  
    if(txtEnt==''){
      showAlert('error','Error','Please enter the initial entitlement amount.');
      return;
       }  
  
       var values = {
        "info_id": txtInfoId,
        "school_id": txtSchoolId,
        "duration": txtCourseDur,
        "sem": selSemType,
        "sy": txtSchYear,
        "yrlvl": selYrLvl,
        "amount": txtEnt,
        "id": txtSchId,
        "display": "new_record"
   }

    dialog("question",
      "Are you sure you want to create a new record for the selected applicant?",
      "This will not undo any changes in the database",
      values,
      "new_record" );



  });
 function setRecCourseView(info_id,name){
  $('#studRecCourseView').show();  
  $('#studRecCourse').hide(); 
    $('#btnViewTuitRec').attr("href","payment.php?id="+info_id+"&name="+name);
    $('#btnViewTuitRec').show();
 }
 
 function setStudRecInfo(id,info_id){
  $('#studRecCourse').show(); 
  $('#studRecCourseView').hide(); 
  
  $('#txtSchId').val(id);
  $('#txtInfoId').val(info_id);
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
          }).data()[0][3]; //remove bracket to get all array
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

  var url=  'manage.php';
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
    var url="manage.php?";

    if(searchParams.has('scholarid')) url+="scholarid="+searchParams.get('scholarid')+"&";
 
    var school = $('#selschool').val(); 
    var course = $('#selcourse').val(); 
    var sy = $('#selyear').val(); 
    var sem = $('#selsem').val(); 
    var sub_grade = $('#selsubgrade').val(); 
   
    url+= "school="+school+"&course="+course+"&sy="+sy+"&sem="+sem+"&sub_grade="+sub_grade+"&startDate="+startDate+"&endDate="+endDate+"&startDate1="+startDate1+"&endDate1="+endDate1;  
    return url;
  }
  
  
$(document).on('click', '#btnRequest', function () {
   $('#requestmodal').modal('show');
   displayselstud();
});
function displayselstud(){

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
          }).data()[0][3]; //remove bracket to get all array
          arr.push(names);
        });


       arr.forEach(function(name) {
        console.log(name);
       col+= setAppointNames(name);
      });

    $("#tblAppNameR tbody").html(col); 
  
    
 }
 
 
 
function fetchselstudscholar_id(){
  var rows_selected = table.column(0).checkboxes.selected();
  var arr = [];
  $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][2]; //remove bracket to get all array
          arr.push(names);
        });

 return arr;
}

function fetchselstudscholarsy(){
  var rows_selected = table.column(0).checkboxes.selected();
  var arr = [];
  $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][6]; //remove bracket to get all array
          arr.push(names);
        });

 return arr;
}

function fetchselstudscholarsem(){
  var rows_selected = table.column(0).checkboxes.selected();
  var arr = [];
  $.each(rows_selected, function(index, rowId){
          var names = table.rows(function (idx, data) {
              if(data[0]===rowId)  return idx+1;
          }).data()[0][7]; //remove bracket to get all array
          arr.push(names);
        });

 return arr;
}

$(document).on('click', '#sendrequestbtn', function () {
    

  var rows_selected = table.column(0).checkboxes.selected();
    var studlist = [];
    var studsem = []; 
    var studsy = [];
		var studscholarids = [];
      $.each(rows_selected, function(index, rowId){
  
        studlist.push(rowId);
       });
       console.log("selected students: "+studlist);
   
       studsem = fetchselstudscholarsem();
       studsy = fetchselstudscholarsy();
       studscholarids = fetchselstudscholar_id();
       console.log(studsem);
       console.log(studsy);
       console.log(studscholarids);
       var docs = $("#doclist").val();
       var deadline = $("#deadline").val();
       var message = $("#message").val();
       if(docs==""){
        showAlert('error','Empty Fields','Please select documents! ');
        return;
        }
        if(deadline==""){
        showAlert('error','Empty Fields','Please set the deadline! ');
        return;
        }
        if(message==""){
        showAlert('error','Empty Fields','Please enter your message to institution! ');
        return;
        }
        if(studlist.length==0){
        showAlert('error','Empty Fields','Please select students! ');
        return;
        }
    
            var values = {
            "studlist": studlist,
            "studsem": studsem,
            "studsy": studsy,
            "studscholarids": studscholarids,
            "docs": docs,
            "deadline": deadline,
            "message": message
                }


            dialog("question",
            "Are you sure you want to send this request?",
            "This will not undo any changes",
            values,
            "request" );
 
});

</script>
 </body>
</html>
