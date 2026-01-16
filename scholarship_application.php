<?php
session_start();
require_once 'db/databaseConnection.php';
require_once 'main_components/links.php';
require_once 'admin/php_operation/sessioncheck_user.php';
?>

<!DOCTYPE html>
<html lang="en">
<body class="hold-transition layout-top-nav">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>

    <!-- Main content -->
    <div class="content">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
  
            <div class="card">
            <div class="card-header bg-custom text-white text-center">
                <h2>Scholarship Programs</h2>
              </div>
              <div class="card-body" id="divScholarships">
                
                <div class="row">   
                  <?php
                  $sql = "SELECT * FROM tbl_scholarship WHERE activate=1";
   
                  $query = mysqli_query($conn, $sql);
                  while($row = mysqli_fetch_assoc($query)){
               
                   $id =  $row["id"];
                   $title =  $row["title"]; 
                   $description =  $row["description"]; 
                   $apply_status =  $row["apply_status"];
                   $min_grade =  $row["min_grade"];
                   $bg_image =  $row["bg_image"];
                   $activate =  $row["activate"];

                   ?>
                    <div class="col-md-12 col-lg-6 col-xl-4">
                    <div class="card mb-2">
                      <img class="card-img-top" src="https://ebsublob.blob.core.windows.net/ebsu/scholar_bg-image/<?php echo $bg_image; ?>" alt="Photo <?php echo $bg_image; ?>" height="290px">
                      <div class="card-img-overlay d-flex flex-column justify-content-center" 
                      style=" 
                        padding: 0;
                        border-radius: 0;
                      ">
                        <h5 class="overlay p-4 text-center "><b><?php echo $title; ?></b></h5>
                       
                        <?php if($apply_status<>'Cut off') { ?>
                        <a href="form.php?id=<?php echo $id; ?>" class="btn  btn-outline-primary m-3">APPLY NOW</a>
                        <?php } ?>
                      </div>
                      <div class="card-footer bg-white">
                      <small class="card-text">
                        Status: <?php echo $apply_status; ?>
                        </small>
                      </div>
                    </div>
                  </div>
                   <?php 
                  }
                   ?>

                
                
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
 
 
    
checkParams();
 
function checkParams(){
  var data = {'display': "all"};
 //getScholarData(data); 
    
}
 

    function getScholarData(data){ 
      $.ajax({
     type: "POST",
     url: "admin/php_operation/scholarcode.php",
     data: data,
     dataType: 'JSON',
     success:  function(response){
      var len = response.length;
      if(len>0){
         setDisplay(response); 
      }
      else{
        $("#divScholarships").html('<p>No available scholarship program yet.</p>'); 
      }
      
      },
      
      });
    }
    function setDisplay(response){
      var col='<div class="row" '; 
      var len = response.length;
        
      for(var i=0; i<2; i++){  
        var id = response[i].id; 
        var title = response[i].title;
        var description = response[i].description;
        var apply_status = response[i].apply_status;
        var min_grade = response[i].min_grade; 
        var bg_image = response[i].bg_image; 
        var activate = response[i].activate; 
        var date_until = response[i].date_until; 

        col+='<div class="col-md-12 col-lg-6 col-xl-4">';
        col+='<div class="card mb-2">';
        col+='<img class="card-img-top" src="img/scholar_bg-image/'+bg_image+'" alt="'+bg_image+i+'" height="290px">';
        col+='<div class="card-img-overlay d-flex flex-column justify-content-center">';
        col+='<h4 class="overlay p-4 text-center text-grey">'+title+'</h4>';
        col+='<p class="card-text pb-2 pt-1 text-white">';
        col+='Status: '+apply_status;
        col+='</p>';
        col+='<a href="#" class="btn btn-outline-primary">APPLY NOW</a>';
        col+='</div>';
        col+='</div>';
        col+='</div>';
        
    
      }      
      console.log(col); 
      col+='</div>';
      $("#divScholarships").html(col); 
      
     
    } 
    
    setTimeout(function() {
  //    $('#modalQualify').modal();
  confirmdialog("question",
      "Do you want to check the best scholarship for you?",
      "We will ask for few initial information about you to make sure you are choosing the best scholarship application.",
      "submit" );
  }, 2000);
  


  function confirmdialog(icon, title, text, type ){
    Swal.fire({
    title: title,
    html: '<i class="fa fa-info-circle text-primary mr-1"></i>'+text,
    icon: icon,
    showCancelButton: true,
    confirmButtonText: '<i class="fa fa-thumbs-up" mr-1"></i> Yes, Proceed',
    cancelButtonText:'<i class="fa fa-thumbs-down"></i> Not Now',
    }).then((result) => {
    if (result.isConfirmed) {
      window.location="qualification.php";
      
    }
    });
  }
</script>
</body>
</html>
