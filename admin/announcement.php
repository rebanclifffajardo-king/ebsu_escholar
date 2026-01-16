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
            <h1 class="m-0 text-dark">Announcement and News Information</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="announcement.php">Announcement and News Information</a></li> 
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
                <h2 class="card-title" id="titleName"> Dashboard Information</h2>
                
              </div>
              <div class="card-body">
              <ul class="nav nav-pills">
                <li class="nav-item"><a  id="nav-announcement" class="nav-link active" href="announcement.php"   >Announcement </a></li>
                <li class="nav-item"><a  id="nav-news" class="nav-link"   href="news.php"  >News and Updates</a></li> 

                </ul>
              <hr/>
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblAnnouncement" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Date Posted</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Message</th>
                        <th>Action</th> 
                      </tr>
                    </thead>
                    <tbody> 
                    
                    </tbody>
                  </table>
                  </div>
                
                  
                </div>
                <div class="row ">
                          <div class="col-12">
                         
                            <button type="button" id="btnAddAnn" class="btn btn-outline-success"><i class="fas fa-plus-circle mr-2"></i> Add Announcement</button>
                           
                       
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
            <?php include 'components/modal_announcement.php'; ?>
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
  // Summernote
  $('#txtAnnMsg').summernote()
  $('#txtAnnMsg_a').summernote()
//get notif
checkParams();

bsCustomFileInput.init();

function checkParams(){
  var data = {'display': "announcement"};
  
  getNewsData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getNewsData(data){ 

  restartDatatable("#tblAnnouncement");
  $.ajax({
       type: "POST",
       url: "php_operation/announcementcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setAnnouncementData(response);
        else{
          $("#tblAnnouncement tbody").append('<tr class="text-center" ><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setAnnouncementData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id; 
        var title = response[i].title;
        var message = response[i].message;
        var image = response[i].image;
        var dateposted = response[i].dateposted; 

   
        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ dateposted +' </td>';
        col+='<td> '+title+' </td>';
        col+='<td> <img src="../'+image+'" width="50" height="50" /> </td>';
        col+='<td>  '+setMsgButton(message)+' </td>';
        col+='<td> '+setOption(id,dateposted,image,message,title)+' </td>';   
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblAnnouncement tbody").append(col); 
      initDatatableNormal("#tblAnnouncement");
    }
    function setOption(id,dateposted,image,message,title){
        var col="";
         col+='<button class="btn btn-outline-warning btn-sm" id="btnEditAnn" ';
         col+='data-id="'+id+'" ';
         col+='data-dateposted="'+dateposted+'" ';
         col+='data-image="'+image+'" ';
         col+='data-message="'+message+'" ';
         col+='data-title="'+title+'" ';
         col+='><i class="fas fa-pencil-alt"></i></button> ';
         col+='<button class="btn btn-outline-danger btn-sm" id="btnDelAnn" ';
         col+='data-id="'+id+'" '; 
         col+='><i class="fas fa-trash-alt"></i></button> ';
         return col;
    }
 
  function setMsgButton(message){
        var col="";
         col+='<button class="btn btn-default btn-sm" id="btnViewMsg" ';
         col+='data-message="'+message+'" ';
         col+='><i class="fas fa-eye mr-2"></i> VIEW MESSAGE</button> ';
         return col;
    }
 
 
 
    $(document).on('click', '#btnViewMsg', function () {
    var message = $(this).data('message');
    $('#AnnMsg').html(message); 
    $('#modalViewMessage').modal('show');
    
  });
    $(document).on('click', '#btnEditAnn', function () {
    var id = $(this).data('id');
    var message = $(this).data('message');
    var title = $(this).data('title');
    var image = $(this).data('image');
    $('#txtAnnId').val(id); 
    $('#txtAnnTitle').val(title); 
    //$('#txtAnnMsg').val(message); 
    $('#txtAnnMsg').summernote('code','');
    $('#txtAnnMsg').summernote('pasteHTML',message); 
   
    $('#a_output').attr('src','../'+image);  
    $('#modalEditAnn').modal('show');
    
  }); 
    $(document).on('click', '#btnAddAnn', function () {
    var id = $(this).data('id'); 
    $('#modalAddAnn').modal('show');
    
  });
  
    $(document).on('click', '#btnDelAnn', function () {
    var id = $(this).data('id'); 
      
    //set as object
    var values = {
          "id": id,
          "display": 'delete'
        }
      dialog("question",
          "Are you sure you want to delete this announcement?",
          "This will not undo in the database",
          values,
          "delete" );
        
  });

    $(document).on('click', '#btnSaveAnn', function () {
    var id = $('#txtAnnId').val(); 
    var title = $('#txtAnnTitle').val(); 
    var msg = $('#txtAnnMsg').val(); 
    console.log(msg);
      /*
    var file_len = $('#a_file').get(0).files.length;
  
    if (file_len === 0) {
        showAlert('error','No Image Selected','Please upload a picture ');
        $('#a_file').css('border-color', 'red');
        return; 
      }
      */
    if(title==''){
    showAlert('error','Error','Please enter the title.');
    return;
      }  
    if(msg==''){
    showAlert('error','Error','Please enter the message.');
    return;
      }  
   var values = {
     "id": id,
     "title": title,
     "message": msg,
     "display": "update"
   }

    dialog("question",
      "Are you sure you want to update the announcement?",
      "This will update any changes in the database",
      values,
      "update" );
    
  });

    $(document).on('click', '#btnSaveAnn_a', function () {
  
    var title = $('#txtAnnTitle_a').val(); 
    var msg = $('#txtAnnMsg_a').val(); 

    if(title==''){
    showAlert('error','Error','Please enter the title.');
    return;
      }  
    if(msg==''){
    showAlert('error','Error','Please enter the message.');
    return;
      }  
   var values = { 
     "title": title,
     "message": msg,
     "display": "add"
   }

    dialog("question",
      "Are you sure you want to add new announcement?",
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
      if(type == "add") addAnnouncement(values); 
      if(type == "update") updateAnnouncement(values); 
      if(type == "delete") deleteAnnouncement(values); 
      

  }
  });
}

function deleteAnnouncement(values){
  showLoading('deleting the selected announcement...');
  $.ajax({
    type: "POST",
    url: "php_operation/announcementcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      var status = response[0].status;
      var error = response[0].error;
      if(status=="success")  showAlert('success','Success','Announcement Deleted!');
      if(status=="error")  showAlert('error','Error',error);

    }


  });
}

function addAnnouncement(values){
  $.ajax({
    type: "POST",
    url: "php_operation/announcementcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      var id = response[0].id;

     // if(status=="success")  showAlert('success','Success','Announcement updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
      //  showAlert('success','Success','New Entry Added!');
          var file_len = $('#a_file_a').get(0).files.length;
          if (file_len>0) {
            uploadPics(id,'#a_file_a');
          }else{
            showAlert('success','Success','New Announcement Added!');
          }

      } 
    }
  });
}

function updateAnnouncement(values){
  $.ajax({
    type: "POST",
    url: "php_operation/announcementcode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
      var id = response[0].id;

     // if(status=="success")  showAlert('success','Success','Announcement updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
      //  showAlert('success','Success','New Entry Added!');
          var file_len = $('#a_file').get(0).files.length;
          if (file_len>0) {
            uploadPics(id,'#a_file');
          }else{
            showAlert('success','Success','Announcement updated!');
          }

      } 
    }
  });
}

  

function validateimage(input,id) {;
		 var fileName = input.files[0].name;
    $(id).attr('src',window.URL.createObjectURL(input.files[0]));
    console.log(window.URL.createObjectURL(input.files[0]));
    }


    function uploadPics(id,fileId){

    var file = $(fileId)[0].files[0]; 
    var fdata = new FormData();
    fdata.append('file',file);
    fdata.append('id',id);
    fdata.append('display','add_image');
    uploadImage(fdata,'add');

}


var uploadImage = function (data,type) {
var xhr = new XMLHttpRequest();
xhr.open("POST", "php_operation/announcementcode.php", true);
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
showAlert('success','Success','New Data Added!');

}else{
showAlert('error','Error',error);
}

} 
function completeHandler(event) {
var response = event.target.responseText;
var responseArray = JSON.parse(response); 
console.log(JSON.stringify(response));

var status = responseArray[0].status;
var error = responseArray[0].error;


if(status=="success"){ 
showAlert('success','Success','New Image Added!'); 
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
