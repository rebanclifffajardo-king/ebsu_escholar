<?php 
session_start();
include 'main_components/links.php';
require_once 'db/databaseConnection.php';
include 'admin/php_operation/sessioncheck_ins.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php
function setBadgeStat($status){
  if($status=="pending" || $status=="") return 'badge-warning';
  if($status=="submitted") return 'badge-success';
  if($status=="no_submission") return 'badge-danger';
  
}
  ?>

<body class="hold-transition layout-top-nav">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
         
          <!-- /.col-md-6 -->
          <div class="col-lg-12">
          <div class="card">
              <div class="card-header bg-custom text-white text-center">
                <h2 id="titleName"> List of Students for Requirements Submission</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-verified" class="nav-link " href="institution_account.php"   >Pending </a></li>
                <li class="nav-item"><a  id="nav-unverified" class="nav-link active"   href="institution_account_submitted.php"  >Submitted</a></li> 

                </ul>
              <hr/>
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
                WHERE institution_id='$institution->id' AND (r.status IN('submitted','approved'))   ";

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
                 <?php echo $filename; ?> <br/>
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
          <!-- /.col-md-9 -->
        </div>
        <!-- /.row -->
        <?php include 'main_components/modal_ins.php'; ?>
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
    
 $("#requirementstbl").DataTable({
      "responsive": true,
      "autoWidth": false,
	    "scrollX": true,
      initComplete: function() {
                $(this.api().table().container()).find('input').parent().wrap('<form>').parent().attr('autocomplete', 'off');
            }
    });


 /* for pdf preview soon to be used */

  // Loaded via <script> tag, create shortcut to access PDF.js exports.
  var pdfjsLib = window['pdfjs-dist/build/pdf'];
// The workerSrc property shall be specified.
pdfjsLib.GlobalWorkerOptions.workerSrc = 'js/pdf.worker.min.js';

 $(document).on('click', '#submitreqbtn', function () {
  //reqtbl
   $('#submitmodal').modal('show'); 
   var col='';
   var req_id= $(this).data('id');
   var studname= $(this).data('studname');
   var arr_req= $(this).data('req');
   var requirements = arr_req.split(","); 
   $("#studname").text(studname);
   $("#req_id").val(req_id);

   requirements.forEach(function (item, index) {
  //  console.log(item, index);
    col+='<tr>';
    col+='<td> '+item+'</td>';
    col+='<td><input type="file" name="docs[]" data-item="'+item+'"  class="border border-secondary rounded shadow"   placeholder="Attached photo" >';
    col+='<a type="button" class="btn btn-light btn-sm float-right" id="prevfilebtn"> Preview </a>';          
    col+='</tr>';
    });


  $("#reqtbl tbody").html(col);
});

  $(document).on('click', '#prevfilebtn', function () {
  //  var file = $(this).prev('input[name="docs[]"]').val();
    var file = $(this).prev('input[name="docs[]"]');
    var filedoc = $(file)[0].files[0];
   //var file1= e.target.files[0];
	if(filedoc.type == "application/pdf"){
    console.log("displaying a pdf");
    showPdf(filedoc);
    $('#imagepreview').hide();
    $('#pdfViewer').show();

  }
  var validImageTypes = ["image/gif", "image/jpeg", "image/png"];
  if($.inArray(filedoc.type, validImageTypes) > 0){
    console.log("displaying an image");
    var source = window.URL.createObjectURL(filedoc);
    $('#imagepreview').attr('src', source);
    $('#previewmodal').modal('show'); 
    $('#imagepreview').show();
    $('#pdfViewer').hide();

  }
  
    
  });

  function showPdf(filedoc){
    var file = filedoc;
    console.log(file);
		var fileReader = new FileReader();  
		fileReader.onload = function() {
			var pdfData = new Uint8Array(this.result);
      console.log("result:"+this.result);
			// Using DocumentInitParameters object to load binary data.
			var loadingTask = pdfjsLib.getDocument({data: pdfData});
			loadingTask.promise.then(function(pdf) {
			  console.log('PDF loaded');
			  
			  // Fetch the first page
			  var pageNumber = 1;
			  pdf.getPage(pageNumber).then(function(page) {
				console.log('Page loaded');
    
				var scale = 1.5;
				var viewport = page.getViewport({scale: scale});

  
				var canvas = $("#pdfViewer")[0];
				var context = canvas.getContext('2d');
		    canvas.height = viewport.height;
				canvas.width = viewport.width;
 

				var renderContext = {
				  canvasContext: context,
				  viewport: viewport
				};
				var renderTask = page.render(renderContext);
				renderTask.promise.then(function () {
				  console.log('Page rendered');
				});
			  });
			}, function (reason) {
			  // PDF loading error
			  console.error(reason);
			});
		};
		fileReader.readAsArrayBuffer(file);
	

  
  $('#previewmodal').modal('show'); 
  
  }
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
 
 
   $("#studnameV").text(studname);
   $("#req_id_v").val(req_id);
   $("#reqcommentV").val(comments);

   getsreqdetails(req_id);

  });
  
  $(document).on('click', '#btnsave', function () {
 
      var docfiles = [];
      var docnames = [];
      var fdata = new FormData();
      $("input[name='docs[]']").each(function() {
        var docfile = ($(this).val());
        var item = ($(this).data('item'));
        var file = $(this)[0].files[0];
        console.log(file);
        console.log('item:' + item);

          if(docfile==""){
                $('#error_req').html(alertDisplay('danger','Error!','Please upload all files!'));
            return false;
          }
          fdata.append('docfile[]',file);
          fdata.append('docnames[]',item);
         
          docfiles.push($(this).val());
          docnames.push(item);
      });


      var req_id = $('#req_id').val();
      var comments = $('#reqcomment').val();

      fdata.append('req_id',req_id);
      fdata.append('comments',comments);
      saveData(fdata);



});

function getsreqdetails(req_id){
  
  var data = {
         'req_id': req_id
         };
  
    $.ajax({
         type: "POST",
         url: "admin/php_operation/getreqdetails.php",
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

function saveData(fdata){
  $.ajax({
      url: 'admin/php_operation/uploadinstitutionreq.php',
      type: 'POST',
      data: fdata,
      contentType: false,
      cache: false,
      processData: false,
      dataType: 'JSON',
      success: function (response) {
      //  alert(response);
        var status = response[0].status;
        var error = response[0].error;
        if(status=="success")  showAlert('success','Success','Requirements has been successfully submitted!');
        if(status=="error")  showAlert('error','Error',error);

      }
    });

}
  
  
function alertDisplay(type,title,msg){
    var err= '<div class="alert alert-'+type+' al ert-dismissible">';
                err+='<button type="button" class="close" data-dismiss="alert">&times;</button>';
                err+='<strong>'+title+'</strong> '+msg;
                err+='</div>';
    return err; 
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
       url: "admin/php_operation/getstudentdetails.php",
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
