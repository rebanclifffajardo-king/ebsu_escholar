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
            <h1 class="m-0 text-dark">Courses</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="courses.php">List of Courses</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Courses</h2>
                
              </div>
              <div class="card-body">
           
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblCourse" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Course Name</th> 
                        <th>Type</th> 
                        <th></th> 
                      </tr>
                    </thead>
                    <tbody> 
                    
                    </tbody>
                  </table>
                  </div>
                
                </div>
            
                <div class="row ">
                          <div class="col-12">
                         
                            <button type="button" id="btnAddCourse" class="btn btn-outline-success"><i class="fas fa-plus-circle mr-2"></i> Add New Course</button>
                           
                       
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
            <?php include 'components/modal_course.php'; ?>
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
  
  getCourseData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getCourseData(data){ 

  restartDatatable("#tblCourse");
  $.ajax({
       type: "POST",
       url: "php_operation/coursecode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setCourseData(response);
        else{
          $("#tblCourse tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setCourseData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var college = response[i].college; 
        var system = response[i].system; 

        var dataVal = setData(id,college,system);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ college +' </td>';
        col+='<td> '+ system +' </td>';
        col+='<td> '+ setOption(dataVal) + ' </td>';  
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblCourse tbody").append(col); 
      initDatatableNormal("#tblCourse");
    }
 
    function setOption(data){
        var col="";
        col+='<button class="btn btn-outline-warning btn-sm" id="btnEdit" "'+data+'" ><i class="fas fa-pencil-alt"></i></button> '; 
       
        return col;
    }
    function setData(id,college,system){
      var col="";
      col+=' data-id="'+id+'" '; 
      col+=' data-college="'+college+'" ';
      col+=' data-system="'+system+'" ';
      return col;
    }
  

    $(document).on('click', '#btnEdit', function () {
    var id = $(this).data('id'); 
    var college = $(this).data('college'); 
    var system = $(this).data('system'); 

    $('#txtId').val(id);  
    $('#txtCollege').val(college);  
    $('#selType').val(system); 
    $('#modalEditCourse').modal('show');
    
  });
 
  
    $(document).on('click', '#btnAddCourse', function () {
    
    $('#modalAddCourse').modal('show');
    
  });
 

    $(document).on('click', '#btnUpdate', function () {
    var id = $('#txtId').val(); 
    var college = $('#txtCollege').val();  
    var system = $('#selType').val();  
    if(college==''){
    showAlert('error','Error','Please enter the course name.');
    return;
      }  
    if(system==''){
    showAlert('error','Error','Please select the course type.');
    return;
      }  
   
    
   var values = {
     "id": id,
     "college": college,
     "system": system,
     "display": "update"
   }

    dialog("question",
      "Are you sure you want to update the course?",
      "This will update any changes in the database",
      values,
      "update" );
    
  });

    $(document).on('click', '#btnSave', function () {
       var college = $('#txtCollege_a').val(); 
       var system = $('#selType_a').val(); 
       if(college==''){
        showAlert('error','Error','Please enter the course name.');
        return;
        }  
        if(system==''){
        showAlert('error','Error','Please select the course type.');
        return;
        }  

      var values = { 
      "college": college,
      "system": system,
      "display": "add"
    }

    dialog("question",
      "Are you sure you want to add a new course?",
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
      if(type == "add") addCourse(values); 
      if(type == "update") updateCourse(values);   
      

  }
  });
}
 
function addCourse(values){
  $.ajax({
    type: "POST",
    url: "php_operation/coursecode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error; 

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
     showAlert('success','Success','New Course Added!');
        
          

      } 
    }
  });
}

 

function updateCourse(values){
  $.ajax({
    type: "POST",
    url: "php_operation/coursecode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){
      //console.log(JSON.stringify(response));
      var status = response[0].status;
      var error = response[0].error;
    

     // if(status=="success")  showAlert('success','Success','News updated!');
      if(status=="exist")  showAlert('error','Error',error);
      if(status=="error")  showAlert('error','Error',error);
      if(status=="success"){
        showAlert('success','Success','Course Updated!');
       

      } 
    }
  });
}

 

</script>
 </body>
</html>
