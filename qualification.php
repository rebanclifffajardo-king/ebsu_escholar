<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">


<?php require_once 'db/databaseConnection.php'; ?>
<?php include 'main_components/links.php'; ?>
<?php include 'admin/php_operation/sessioncheck_user.php'; ?> 
<?php include 'steps/initial.php'; ?> 


<body class="hold-transition layout-top-nav">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>

    <!-- Main content -->
    <div class="content">
      <div class="container" >
        <div class="row">
       
          
          <div class="col-sm-12"> <!-- offset-1 -->
            <div class="card">
              <div class="card-body" id="divAccount"   >
              <center><div class="container border shadow p-3 bg-white rounded col-sm-12 cstm_formtitle" style="background-color: #eee"><h4><b>CHECK QUALIFICATION</b></h4></div></center><br>
              <div id="stepper" class="bs-stepper"  style="overflow-x: scroll;">
                  <div class="bs-stepper-header" role="tablist">
                        <!-- your steps here -->
                        <div class="step" data-target="#basic-part">
                        <button type="button" class="step-trigger" role="tab" aria-controls="basic-part" id="basic-part-trigger">
                        <span class="bs-stepper-circle">1</span>
                        <span class="bs-stepper-label">Initial Information</span>
                        </button>
                        </div>
                        <div class="line"></div>
                        <div class="step" data-target="#scholarship-part">
                        <button type="button" class="step-trigger" role="tab" aria-controls="scholarship-part" id="scholarship-part-trigger">
                        <span class="bs-stepper-circle">2</span>
                        <span class="bs-stepper-label">Recommended Scholarship</span>
                        </button>
                        </div> 
                    </div>
                    <div class="bs-stepper-content"> 
                    <div id="basic-part" class="content" role="tabpanel" aria-labelledby="basic-part-trigger">
                    <div class="container p-1 mb-3 rounded" style="background-color: #4267b2;"><center><div style="color: white;"><h4>Initial Information</h4></div></center></div>
                    <div class="row justify-content-sm-center border">
                        <div class="col-sm-8 p-3 ">
                      <?php
                      if(!isset($_SESSION['logged'])){
                        ?>
                      <div class="alert alert-warning alert-dismissible">
                          <button type="button" class="close" data-dismiss="alert">&times;</button>
                          <strong>Reminders!</strong> You must be first logged in to continue this application. <u><a href="#" class="text-dark" data-toggle="modal" data-target="#modalLogin">Login Here</a></u>
                        </div>
                        <?php
                       }
                       ?>

                       
                        <div class="form-group">
                        <label for="addressid">* Address:</label>
                        <input type="text" class="form-control"  title="Enter your complete Address"  placeholder="* Address" id="addressid" name="address" maxlength="50">
                        </div>      
                        <div class="form-group">
                        <select  class="select2" style="width: 100%" id="district"  name="district" onchange="barangaylist();">
                        <option value="" disabled selected>* Select a Cong. District (Required)</option>
                        <option>District 1</option>
                        <option>District 2</option>
                        <option>District 3</option>
                        </select> 
                        </div>

                        <div class="form-group">
                        <select  class="select2" style="width: 100%" id="barangay"  name="barangay">
                        <option value="" disabled selected>* Select Barangay (Select district first)</option>
                        </select>
                        </div>
                        <div class="form-group">
                        <label for=""> * School intended to enroll in:</label>        
                        <select class="select2"  style="width: 100%" id="schoolnames" name="schoolenroll">
                        <option value="" disabled selected>* Select a School</option>
                        <?php
                        $query="SELECT * FROM tbl_school ORDER BY School_name ASC";
                        $schoolresult=$conn->query($query);
                        while ($schoolrow=$schoolresult->fetch_array(MYSQLI_NUM)) {?>
                          <option value="<?php echo $schoolrow[0]; ?>"><?php echo $schoolrow[1]; ?></option>
                          <?php
                        }
                        ?>
                        </select>               
                        </div>
                        <div class="form-group">
                        <label for=""> * Course intended to enroll in:</label>        
                        <select class="select2" style="width: 100%" id="course" name="course">
                        <option value="" disabled selected>* Select course</option>
                        <?php
                        $courselist=$conn->query("SELECT * FROM tbl_course");
                        if(mysqli_num_rows($courselist)>0){
                        while($courserow=$courselist->fetch_array(MYSQLI_NUM)){?>
                        <option value="<?php echo $courserow[0]; ?>"><?php echo $courserow[2]; ?></option>
                        <?php
                        }
                        }else{?>
                        <option value="" disabled>(No data found)</option>
                        <?php
                        }
                        ?>
                        </select>               
                        </div>

                        <div class="form-group">
                          <label for="indiradio"> * Indigenous Culture:</label> 

                        <div class="radio">
                        <input type="radio" name="indiradio"  value="Yes" onclick="document.getElementById('tribu').disabled = false; "> Yes&emsp;
                        <input type="radio" name="indiradio"  value="No" onclick="document.getElementById('tribu').disabled = true; document.getElementById('tribu').value = ''; $('#tribu').css('border-color', 'gray');"> No
                        </div>

                        </div>
                        <div class="form-group">
                          <label for="tribu">* Tribe:</label> 

                        <select  class="select2" style="width: 100%" name="tribe" id="tribu" disabled>
                        <option value="" disabled selected>* Select a Tribe</option>
                        <option>Ata</option><option>Bagobo</option><option>Bagobo-Klata</option><option>Bagobo-Tagabawa</option><option>Mandaya</option><option>Matigsalug</option><option>Obu-Manobo</option><option>Tagabawa</option>
                        </select>
                        <select hidden class="form-control form-control-sm" name="tribe" id="tribu">
                        <option value=""></option>
                        </select>

                        </div>
                                
                        <div class="form-group">

                        <label for="diffabledradio"> * Differently-Abled:</label> 
                       
                        <div class="radio">
                        <input type="radio" name="diffabledradio"  value="Yes" onclick="document.getElementById('pungkol').readOnly = false;document.getElementById('pungkol').value = '';"> Yes&emsp;
                        <input type="radio" name="diffabledradio"  value="No" onclick="document.getElementById('pungkol').readOnly = true; document.getElementById('pungkol').value = 'N/A';$('#pungkol').css('border-color', 'gray');"> No
                        </div>
                        </div>
                        <div class="form-group"> 
                        <label for="pungkol"> Type of Disability:</label> 
                        
                         <input type="text"  title="Enter a complete Type of Disability" id="pungkol" class="form-control" name="disability" maxlength="30" readonly required></div>
                        <div class="social-auth-links text-center mb-3"> 
                          <button id="btnProcess"   class="btn btn-block btn-lg bg-custom text-white">
                          SUBMIT
                          </button>

                        </div>
                        </div>
 
                        </div>
                    
                     </div>
                    <div id="scholarship-part" class="content" role="tabpanel" aria-labelledby="scholarship-part-trigger">
                    <div class="container p-1 mb-3 rounded" style="background-color: #4267b2;"><center><div style="color: white;"><h4>Recommended Scholarship by Rank</h4></div></center></div>
                    <div class="row justify-content-sm-center border">
                        <div class="col-sm-12 p-3 "> 
                        <img id="table_load" src="admin/dist/img/ajax-loader-big.gif" style="  display: block;margin-left: auto;margin-right: auto;">

                          <table class="table table-bordered" id="tblScholarship">
                            <thead>
                              <tr>
                                <th>Rank</th>
                                <th>Scholarship</th>
                                <th>Status</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              
                            </tbody>

                          </table>


                         <div class="social-auth-links text-center mb-3"> 
                          <button href="#" onclick="stepper.previous()" class="btn btn-block btn-lg btn-danger">
                          <i class="fas fa-backward mr-1"></i>  GO BACK
                          </button>

                        </div>
                        </div>
                    </div>
                    
                     </div>
                        
              </div>
                 
                </div>

            
              

               
              </div><!-- /.card -->
          </div>
          
        </div>
        <!-- /.row -->
        <?php include 'main_components/modal.php'; ?> 

        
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

$('.select2').select2();

var stepper = new Stepper(document.querySelector('#stepper'));
	$(document).ready(function () {
	var stepper = new Stepper($('.bs-stepper')[0]);
	stepper.to(1);
	});

function barangaylist(){
 		var district=$('#district option:selected').val();
 		if(district=='District 1'){
 			$('#barangay').html('<?php echo $d1; ?>');
 		}else if(district=='District 2'){
 			$('#barangay').html('<?php echo $d2; ?>');
 		}else if(district=='District 3'){
 			$('#barangay').html('<?php echo $d3; ?>');
 		}
  	}


    $(document).on('click', '#btnProcess', function () {
      var addressid = $("#addressid").val();
      var district = $("#district").val();
      var barangay = $("#barangay").val();
      var indiradio = $("input[type='radio'][name='indiradio']:checked").val();
      var tribu = $("#tribu").val();
      var diffabledradio = $("input[type='radio'][name='diffabledradio']:checked").val();
      var pungkol = $("#pungkol").val();
      var schoolnames = $("#schoolnames").val();
      var course = $("#course").val();
      if (addressid=="" || addressid=='') {
      showAlert('error','Empty Fields','Please enter a valid address');
      $('#addressid').css('border-color', 'red');
      return;
      }
      if(district==null || district==''){
        showAlert('error','Empty Fields','Please select district');
        $('#district').css('border-color', 'red');
        return;
      }
      if(barangay==null || barangay==''){
        showAlert('error','Empty Fields','Please select barangay');
        $('#barangay').css('border-color', 'red');
        return;
      }
      if(diffabledradio==null || diffabledradio==''){
        showAlert('error','Empty Fields','Please choose if Differently-Abled');
        $('#barangay').css('border-color', 'red');
        return;
      }
      if(indiradio==null || indiradio==''){
        showAlert('error','Empty Fields','Please choose if an Indigent');
        $('#barangay').css('border-color', 'red');
        return;
      }
      var schoolname_text =  $('#schoolnames').select2('data')[0].text;
      var course_text = $("#course").select2('data')[0].text;

      var values = {
      "addressid": addressid,
      "district": district,
      "barangay": barangay,
      "indiradio": indiradio,
      "tribu": tribu,
      "diffabledradio": diffabledradio,
      "pungkol": pungkol,
      "schoolnames": schoolnames,
      "schoolname_text": schoolname_text,
      "course": course,
      "course_text": course_text,
      "display": 'predict',
      }
      console.log(values);
	  
      getScholarship(values);
		 
    
  });

function getScholarship(values){

    $.ajax({
         type: "POST",
         url: "admin/php_operation/getrecscholarship.php",
         data: values,
         dataType: 'JSON',
         success:  function(response){
  
            var len = response.length;
            var col="";
            console.log(response);
  
               for(var i=0; i<len; i++){
  
              var id = response[i].id;
              var scholarship = response[i].scholarship;
              var status = response[i].status;       
              col+='<tr>';
              col+='<td>'+(i+1)+'</td>';
              col+='<td>'+scholarship+'</td>';
              col+='<td>'+setScholarStatus(status)+'</td>';
              col+=(status=='On-going')?'<td><a href="form.php?id='+id+'" class="btn btn-success ">SELECT APPLICATION</a></td>':'<td>Not available this time.</td>';
              col+='</tr>';
              
             }
           
  
          $("#tblScholarship tbody").html(col);
          $("#table_load").hide();
          stepper.next();
          
          }
  
          });
        }

        function setScholarStatus(status){ 
      if(status=="Ongoing")
      return '<span class="badge bg-info">ON-GOING</span>';
       if(status=="Cut off")
      return '<span class="badge bg-danger">CUT-OFF</span>'; 
      else return '';
      }

  
  
</script>
</body>
</html>
