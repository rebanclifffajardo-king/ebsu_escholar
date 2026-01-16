<?php
session_start();
require_once("../db/databaseConnection.php");
include("php_operation/sessioncheck.php");


function setBadgeStat($status){
  if($status=="pending" || $status=="") return 'badge-warning';
  if($status=="submitted") return 'badge-success';
  if($status=="no_submission") return 'badge-danger';
  
}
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
            <h1 class="m-0 text-dark">Submitted Documents of Institution</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="manage_institution.php">Submitted Documents of Institution</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Submitted Documents</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-verified" class="nav-link " href="manage_institution.php"   >Pending </a></li>
                <li class="nav-item"><a  id="nav-unverified" class="nav-link active"   href="manage_institution_submitted.php"  >Submitted</a></li> 

                </ul>
              <hr/>
                <div class="row">
             
                  <div class="col-sm-12"> 
                      <div style="overflow: auto"> 
      <table class="table table-bordered" style="font-size: 14px" id="requirementstbl">
        <thead>
          <tr>
            <th>#</th>
            <th>ID</th>
            <th>Name</th>
            <th>School Year</th>
            <th>Semester</th>
            <th>Requested Documents</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Action</th>

          </tr>

        </thead>
        <tbody>
          <?php



          $no=1;
          $sql="SELECT 
            r.*, CONCAT(a.lastname,', ', a.firstname) AS 'applicant_name'
            FROM tbl_inst_req r 
            INNER JOIN tbl_applicant_personal_info a ON a.id=r.applicant_id 
            WHERE r.status IN('submitted','approved') ORDER BY r.id DESC  ";

          $query=$conn->query($sql);
          while($row=$query->fetch_assoc()){
            $id = $row['id'];
            $applicant_id = $row['applicant_id'];
            $docname =  $row['docname'];
            $docnameArr = explode (",", $docname);
            $deadline = $row['deadline'];
            $submit_date = $row['submit_date'];
            $status = $row['status'];
            $institution_id = $row['institution_id'];
            $comments = $row['comments'];
            $scholar_id = $row['scholar_id'];
            $sem = $row['sem'];
            $sy = $row['sy'];
            $applicant_name = $row['applicant_name'];

          ?>
          <tr>
      <td><?php   echo $no++;  ?> </td> 
      <td><?php   echo $scholar_id;  ?> </td> 
      <td><u><a href="#" id="showstudet" data-id="<?php echo $applicant_id;?>" ><?php   echo $applicant_name;  ?></a></u></td> 
      <td><?php   echo $sy;  ?> </td> 
      <td><?php   echo $sem;  ?> </td> 
      <td>
        <?php foreach ($docnameArr as $filename) { ?>
        <?php echo $filename; ?><br/>
        <?php } ?>
      <td><?php   echo $deadline;  ?></td> 
      <td ><div class="badge badge-pill <?php echo setBadgeStat($status); ?> mt-1 pl-3 pr-3 pt-1 pb-1"><?php   echo strtoupper($status);  ?></div></td> 
      <td>
      
      <button id="btnshowdet" type="button" class="btn btn-primary btn-sm"  data-id="<?php echo $id;?>" 
                                 data-req="<?php echo $docname;?>" 
                                 data-comments="<?php echo $comments;?>" 
                                 data-studname="<?php echo $applicant_name;?>" >
        <i class="fa fa-eye"> </i> View Records
        </button>
        
      </td> 

    </tr>

          <?php }  ?>
          </tbody>





          </table>
          </div>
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
            <?php include 'components/modal_institution.php'; ?>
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
 $("#requirementstbl").DataTable({
      "responsive": true,
      "autoWidth": false,
	    "scrollX": true
    });

    
    $(document).on('click', '#showstudet', function () {
    var student_id = $(this).data('id');
    console.log('student_id:' + student_id);

    $('#detailsmodal').modal('show');

     getstudentdetails(student_id);

  });

 $(document).on('click', '#btnshowdet', function () {
  //reqtbl
   $('#viewmodal').modal('show'); 
   var col='';
   var req_id= $(this).data('id');
   var studname= $(this).data('studname');
   var comments= $(this).data('comments');
   var arr_req= $(this).data('req');
   var requirements = arr_req.split(","); 
   $("#studname").text(studname);
   $("#req_id").val(req_id);
   $("#reqcomment").val(comments);

   getsreqdetails(req_id);
   
});
    
 $(document).on('click', '#btnreturn', function () {
  var req_id=  $("#req_id").val();
  addRemarks(req_id);
   
});
    
 $(document).on('click', '#btnapprove', function () {
  var req_id=  $("#req_id").val();
  var data = {
				'req_id': req_id,
				};

  dialog("question",
  "Are you sure you want to approve this submission?",
  "This will not undo any changes in the database",
  data,
  "approve" );

   
});

function addRemarks(req_id){
			
		Swal.fire({
title: "Request Resubmission",
text: "Please add your message for returning the submission:",
input: 'textarea',
confirmButtonText: 'Confirm',
showCancelButton: true,
confirmButtonColor: 'green'
}).then((result) => {

if (result.value) {
 
  console.log(result.value);
  var data = {
				'req_id': req_id,
				'message': result.value
				};


        dialog("question",
  "Are you sure you want to reject this submission?",
  "This will not undo any changes in the database",
  data,
  "reject" );

 
}});
	}



function approverequest(values){
	$.ajax({
        type: "POST",
        url: "php_operation/approverequest.php",
        data: values,
        dataType: 'JSON',
        success:  function(response){
        
          var status = response[0].status;
          var error = response[0].error;

          if(status=="success")  showAlert('success','Success','Submission Approved');
          if(status=="error")  showAlert('error','Error',error);

		  }
		});


}

function rejectrequest(values){
	$.ajax({
        type: "POST",
        url: "php_operation/rejectrequest.php",
        data: values,
        dataType: 'JSON',
        success:  function(response){
        
          var status = response[0].status;
          var error = response[0].error;

          if(status=="success")  showAlert('success','Success','Submission Updated');
           
          if(status=="error")  showAlert('error','Error',error);

		  }
		});


}
function getsreqdetails(req_id){
  
  var data = {
         'req_id': req_id
         };
  
    $.ajax({
         type: "POST",
         url: "php_operation/getreqdetails.php",
         data: data,
         dataType: 'JSON',
         success:  function(response){
  
            var len = response.length;
            var col="";
  
               for(var i=0; i<len; i++){
  
              var id = response[i].id;
              var req_id = response[i].req_id;
              var docname = response[i].docname;
              var filename = response[i].filename;
              var submit_date = response[i].submit_date; 
  
              col+='<tr>';
              col+='<td>'+docname+'</td>';
              col+='<td><a href="https://ebsublob.blob.core.windows.net/ebsu/institution_submission/'+filename+'" target="blank"><u>Download</u></a></td>';
              col+='</tr>';
           
  
             }
           
           
  
          $("#reqtbl tbody").html(col);
  
  
          }
  
          });
        }


        
function dialog(icon, title, text, values, type ){
  Swal.fire({
  title: title,
  text: text,
  icon: icon,
  showCancelButton: true,
  }).then((result) => {
  if (result.isConfirmed) {
      if(type == "reject") rejectrequest(values);
      if(type == "approve") approverequest(values);
       
  }
  });
}



function showAlert(icon, title, content){
  Swal.fire({
  icon: icon,
  title: title,
  text: content,
  confirmButtonText: 'CONTINUE',
  allowEscapeKey: false,
  allowOutsideClick: false,
}).then((result) => {

  if (result.isConfirmed) {
    if(icon=='success')
      location.reload(true);


  }
})



}


function getstudentdetails(student_id){
  
  var data = {
         'student_id': student_id
         };
  
    $.ajax({
         type: "POST",
         url: "php_operation/getstudentdetails.php",
         data: data,
         dataType: 'JSON',
         success:  function(response){
  
            var len = response.length;
            var col="";
  
               for(var i=0; i<len; i++){
  
              var name = response[i].name;
              var applicant_photo = response[i].applicant_photo;
              var course = response[i].course;
              var school = response[i].school;
              var address = response[i].address;
              var contactnumber = response[i].contactnumber;
              var tel_number = response[i].tel_number;
              var email = response[i].email;
              var fb_link = response[i].fb_link;
              var scholar_id = response[i].scholar_id;
              var school_id = response[i].school_id;
              var school_year = response[i].school_year;
              var year_level = response[i].year_level;
              var entitlement = response[i].entitlement;
  
  
              col+=setPicVal(applicant_photo,name);
              col+=setRowVal('Name', name);
              col+=setRowVal('Course', course);
              col+=setRowVal('Year Level', setOrdinal(year_level));
              col+=setRowVal('School', school);
              col+=setRowVal('School Year', school_year);
              col+=setRowVal('Entitlement', entitlement);
              col+=setRowVal('Address', address);
              col+=setRowVal('Contact Number', '0'+contactnumber);
              col+=setRowVal('Telephone Number', tel_number);
              col+=setRowVal('Email Address', email);
              col+=setRowVal('FBLink', '<a href="#" >'+fb_link+'</a>');
           
               
               
  
  
             }
           
  
          $("#tblstudentdet tbody").html(col);
  
  
          }
  
          });
        }

function setOrdinal(i){
  if(i==null) return 'N/A';
  var j = i % 10,
        k = i % 100;
    if (j == 1 && k != 11) {
        return i + "st Year";
    }
    if (j == 2 && k != 12) {
        return i + "nd Year";
    }
    if (j == 3 && k != 13) {
        return i + "rd Year";
    }
    return i + "th Year";
 }
function setRowVal(title, value){
  value = (value==null || value=="")?'N/A':value;
  var col ='';
  col+='<tr>';
  col+='<td> '+title+':</td>';
  col+='<td><strong> '+value+' </strong></td>';
  col+='</tr>';

  return col;
 }
 function setPicVal(img,name){
   
  var col ='';
  col+='<tr>';
  col+='<td rowspan="12"  >';
  col+='<div class="container border border-primary p-3">';
  col+='<br>';
  col+='<center><img src="https://ebsublob.blob.core.windows.net/ebsu/applicants_photo/'+img+'" width="170" height="160" style="border-radius: 50%;">';
  col+='<div style="height: 10px;"></div>';
  col+='<center><h5><b>'+name+'</b></h5></center></center>';
  col+='</div>';
  col+='</td>';
  col+='</tr>';

  return col;
 }

</script>
 </body>
</html>
