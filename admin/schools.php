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
            <h1 class="m-0 text-dark">Schools</h1>
          </div> 
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item"><a href="schools.php">List of Schools</a></li> 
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
                <h2 class="card-title" id="titleName"> List of Schools</h2>
                
              </div>
              <div class="card-body">
           
                <div class="row">
             
                  <div class="col-sm-12"> 
                 
                  <img id="table_load" src="dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                   <table class="table border" id="tblSchool" > 
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>School Name</th> 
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
                         
                            <button type="button" id="btnAddSchool" class="btn btn-outline-success"><i class="fas fa-plus-circle mr-2"></i> Add New School</button>
                           
                       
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
            <?php include 'components/modal_school.php'; ?>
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
  
  getSchoolData(data);
 
    
}

function checkNull(value){
return(value=='' || value==null)?"-":value;
}
function getSchoolData(data){ 

  restartDatatable("#tblSchool");
  $.ajax({
       type: "POST",
       url: "php_operation/schoolcode.php",
       data: data,
       dataType: 'JSON',
       success:  function(response){
        var len = response.length;
        if(len>0) setSchoolData(response);
        else{
          $("#tblSchool tbody").append('<tr class="text-center"><th colspan="6">No records found. </th></tr>'); 
        }
          
        $("#table_load").hide();
        }

        });
      }
 
    
    function setSchoolData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id;
        var school = response[i].school; 

        var dataVal = setData(id,school);

        col+='<tr>'; 
        col+='<td> '+(i+1)+' </td>';
        col+='<td> '+ school +' </td>';
        col+='<td> '+ setOption(dataVal) + ' </td>';  
        col+='</tr>'; 
    
      }      
     // console.log(col); 
      $("#tblSchool tbody").append(col); 
      initDatatableNormal("#tblSchool");
    }
 
    function setOption(data){
        var col="";
        col+='<button class="btn btn-outline-warning btn-sm" id="btnEdit" "'+data+'" ><i class="fas fa-pencil-alt"></i></button> '; 
       
        return col;
    }
    function setData(id,school){
      var col="";
      col+=' data-id="'+id+'" '; 
      col+=' data-school="'+school+'" ';
      return col;
    }
  
 
   
   

    $(document).on('click', '#btnEdit', function () {
    var id = $(this).data('id'); 
    var school = $(this).data('school'); 

    $('#txtId').val(id);  
    $('#txtSchool').val(school); 
    $('#modalEditSchool').modal('show');
    
  });
 
  
    $(document).on('click', '#btnAddSchool', function () {
    
    $('#modalAddSchool').modal('show');
    
  });
 

    $(document).on('click', '#btnUpdate', function () {
    var id = $('#txtId').val(); 
    var school = $('#txtSchool').val();  
    if(school==''){
    showAlert('error','Error','Please enter the school name.');
    return;
      }  
   
    
   var values = {
     "id": id,
     "school": school,
     "display": "update"
   }

    dialog("question",
      "Are you sure you want to update the school?",
      "This will update any changes in the database",
      values,
      "update" );
    
  });

    $(document).on('click', '#btnSave', function () {
       var school = $('#txtSchool_a').val(); 
    
       if(school==''){
    showAlert('error','Error','Please enter the school name.');
    return;
      }  
      
      var values = {
     "school": school,
     "display": "add"
   }

    dialog("question",
      "Are you sure you want to add a new school?",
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
      if(type == "add") addSchool(values); 
      if(type == "update") updateSchool(values);   
      

  }
  });
}
 
function addSchool(values){
  $.ajax({
    type: "POST",
    url: "php_operation/schoolcode.php",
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
     showAlert('success','Success','New School Added!');
        
          

      } 
    }
  });
}

 

function updateSchool(values){
  $.ajax({
    type: "POST",
    url: "php_operation/schoolcode.php",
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
        showAlert('success','Success','School Updated!');
       

      } 
    }
  });
}

 

</script>
 </body>
</html>
