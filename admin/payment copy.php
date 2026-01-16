<?php

require_once("../db/databaseConnection.php");

//if(!isset($_GET['id'])) header('location: manage.php');
$id = $_GET['id']; 
$name = $_GET['name']; 
 
?>
<!DOCTYPE html>
<html lang="en">
  
<?php include 'components/links.php'; ?>


<body class="hold-transition sidebar-collapse layout-fixed"  >
<div class="wrapper">
   <?php include 'components/navbar.php'; ?> 
 
  <div class="content-wrapper"> 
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
                <button type="button" id="btnAddYr" class="btn btn-outline-info btn-sm"><i class="fa fa-plus-circle"></i> Add New School Year</button>
                 
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                   <!--
                  <div class="col-sm-3 border p-2">
                    
                  <div class="form-group" >
                  <label for="">Select School Year:</label>
               
                     <select  id="selSy" class="custom-select select2" >
                        <option value="2023-2024">2023-2024</option>
                        <option value="all"> 2024-2025</option> 
                    </select>      
                </div> 
                <div class="form-group" >
                  <label for="">Select Semester:</label>
                     <select  id="selSen" class="custom-select select2" >
                        <option value="2023-2024">1st Semester</option>
                        <option value="all">2nd Semester</option> 
                        <option value="all">Summer</option> 
                    </select>      
                </div> 
            
                  <div class="form-group">
                    <label for="">Enter Tuition Amount</label>
                  <input type="text" class="form-control" id="txtTuition" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Allowance Amount</label>
                  <input type="text" class="form-control" id="txtAllowance" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Payment Date</label>
                  <input type="date" class="form-control" id="txtDatePay">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Grade Submission Date</label>
                  <input type="date" class="form-control" id="txtDateGrade">
                  </div>
                  <button type="button" id="btnAddEntry" class="btn btn-info float-right"><i class="fa fa-save"></i> Save Changes</button>
                          

                  </div>
                  -->
                  <div class="col-sm-6"> 
                   <table class="table table-bordered" id="tblPayRec" > 
                    <tbody> 
                      <!--
                      <?php 
                        $sql = "SELECT * FROM applicant_payments WHERE school_info_id='$id' ";
                        $query = mysqli_query($conn, $sql);
                        $numrow = mysqli_num_rows($query);
                        if($numrow==0){

                       ?>
                       <tr>
                        <th class="text-center"><i>No data entry yet...</i> </th> 
                      </tr>

                      <?php    
                        }else{

                      ?>  

              <tr class="text-center bg-blue">
                        <th colspan="4">2023-2024</th>
                        
                      </tr>
                      <tr class="text-center">
                        <th colspan="2" class="bg-secondary">1st Semester</th>
                        <th colspan="2" class="bg-secondary">2nd Semester</th>
                      </tr>
                      <tr>
                        <th>Payment For</th>
                        <th>Amount</th>
                        <th>Payment For</th>
                        <th>Amount</th>
                        
                      </tr>
                      <tr>
                        <td>Tuition</td>
                        <td>-</td>
                        <td>Tuition</td>
                        <td>-</td>
                        </tr>
                      <tr>
                        <td>Allowance</td>
                        <td>-</td>
                        <td>Allowance</td>
                        <td>-</td>
                       </tr>
                      <tr>
                        <td>Grade Submission Date: <b>-</b> </td> 
                        <td>Grade Submission Date: <b>-</b> </td> 
                        <td>Payment Date: <b>-</b> </td> 
                        <td>Payment Date: <b>-</b> </td> 
                      </tr>
                      <tr>
                        <td colspan="2" class="text-center">Entitlement: <b>5000.00</b> </td>  
                        <td colspan="2" class="text-center">Entitlement: <b>5000.00</b> </td>  
                       
                      </tr>
                      <?php    
                        }
                      ?>
                        -->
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
checkParams();


function checkParams(){
  var data = {'display': "all"};
  let searchParams = new URLSearchParams(window.location.search);
  
  if(searchParams.has('id')) Object.assign(data, {'id': searchParams.get('id')}); 
  
   console.log(data);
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

          
          var col="";
          col+=setSyData(response);
       
             console.log(col);

            $("#tblPayRec tbody").append(col);
        
        }

        });
      }

    function checkSem(sem){
      var col = '';
      if(sem=='1st')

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
        var sem_status = response[i].sem_status;
        var school_year = response[i].school_year;
        var schedule_fee = response[i].schedule_fee;
        var submit_grade = response[i].submit_grade;
        var tuition = response[i].tuition;
        var allowance = response[i].allowance;
        var school_year_id = response[i].school_year_id;
        var school_info_id = response[i].school_info_id;

      col+='<tr class="text-center bg-blue">';
      col+='<th colspan="2">'+school_year+'</th>';
      col+='</tr>';
      col+='<tr class="text-center">';
      col+='<th colspan="2" class="bg-secondary">'+semester+' Semester</th>'; 
      col+='</tr>';
      col+='<tr>';
      col+='<th>Payment For</th>';
      col+='<th>Amount</th>'; 
      col+='</tr>';
      col+='<tr>';
      col+='<td>Tuition</td>';
      col+='<td>'+tuition+'</td>';
      col+='</tr>';
      col+='<tr>';
      col+='<td>Allowance</td>';
      col+='<td>'+allowance+'</td>';
      col+='</tr>'; 
      col+='<tr>';
      col+='<td>Grade Submission Date: <b>'+submit_grade+'</b> </td>';  
      col+='<td>Payment Date: <b>'+schedule_fee+'</b> </td>';  
      col+='</tr>';
      col+='<tr>';
      col+='<td colspan="2" class="text-center">Entitlement: <b>'+entitlement+'</b> </td>';  
      col+='</tr>';

            

      }

     return col;
    }

 
</script>
 </body>
</html>
