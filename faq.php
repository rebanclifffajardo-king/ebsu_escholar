<?php 
session_start();
require_once 'db/databaseConnection.php'; 
include 'main_components/links.php'; 
include 'admin/php_operation/sessioncheck_user.php';
include 'admin/php_operation/sessioncheck_ins.php';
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
                <h2>Frequently Asked Questions</h2>
              </div>
              <div class="card-body" id="divScholarships">
              <div id="accordion">
  <div class="card">
    <div class="card-header" id="headingOne">
      <h5 class="mb-0">
        <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
       <h4> I can't login my Account. How do I retrieve it? </h4>
        </button>
      </h5>
    </div>

    <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
      <div class="card-body">
      If you can't login in to your eScholar Account using your username and password, ollow the instructions for help getting back in to your account.
      <ol>
        <li>Open the escholar website and go to <strong><a href="http://ebsu-escholar.davaocity.gov.ph/index.php?page=1" target="_blank">LOGIN </a></strong>.</li>
        <li>Below the login modal, Click <strong><a href="http://ebsu-escholar.davaocity.gov.ph/forgotpassword.php" target="_blank">Forgot Password </a></strong>.</li>
        <li>Input the email associated to your account. <i>Note: An error will display incase you entered an invalid email address.</i></li>
        <li>After clicking Send, check your email. You should have received an email for changing the password. A reset password code will be sent to your email and a link. Click on the link in the email to reset your password. </li>
        <li>You will be asked to enter your new password. You will also be asked to enter the reset password code that was sent in your email. </li>
        <li>Once you successfully changed your account, repeat <strong><a href="http://ebsu-escholar.davaocity.gov.ph/index.php?page=1" target="_blank">STEP 1</a></strong> to finally access your account. </li>
        <li>There are some cases where you are not aware that you are typing an incorrect username, and the steps above will not solve your problem. You may contact the assigned EBSU staff for further assistance regarding the correct username.</li>
      </ol>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header" id="headingTwo">
      <h5 class="mb-0">
        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
          <h4> I did't receive any email. How do I see it? </h4>
        </button>
      </h5>
    </div>
    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
      <div class="card-body">
          If you  did't receive any email regarding your transaction (reset password, verification,and others). Follow the instructions to retrieve the email.
    
      <ol>
        <li>Go to the email service website and login your account.</li>
        <li>In your left sidebar, click <strong>More</strong>. You will see another menu tabs for other choices. <img src="img/default/body/more.png" class="img-responsive" height="100px" /></li>
        <li>Click the <strong>Spam</strong>. Look for the email sent from the eScholar website.  <img src="img/default/body/spam1.png" class="img-responsive" height="100px" /></li>
        <li>Click the <strong>Report not spam</strong>. This will prevent the website from filtering the emails from the eScholar website in your Spam. <img src="img/default/body/report.png" class="img-responsive" height="50px" /></li>
        <li>In case you didn't see any email from STEP 4, You may also look for the email in the  <strong>Promotions</strong>, or the  <strong>Social</strong> tab <br/><img src="img/default/body/spam.png" class="img-responsive" height="30px" /> </li>
        <li>If you still didn't receive the email after 24 hours, you may contact the assigned EBSU staff for further assistance. </li>
           </ol> 
           </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header" id="headingThree">
      <h5 class="mb-0">
        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
           <h4> I can't select options from the scholarship form. How do I fix it?</h4>
        </button>
      </h5>
    </div>
    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
      <div class="card-body">
          If you can't select any options from the scholarship form (courses, schools, and others)<img src="img/default/body/selecterror.png" class="img-responsive"/>. This would mean that the browser you are using is outdated. To fix this issue, do the following steps:
       <ol>
        <li>Use only Google Chrome. Download the latest chrome through their <strong><a href="https://www.google.com/intl/en_ph/chrome" target="_blank">WEBSITE<img src="img/default/body/chrome.png" class="img-responsive" height="30px" /></a></strong>.</li>
         <li> You may be asked to uninstall the old browser, or update to the latest version.</li>
         <li>Restart your PC/Laptop. If you are using mobile, restart your phone. <i>(Note: download the latest chrome app via play store).</i></li>
         <li> Access again the website and go to the scholarship application.</li>
         <li>There are mobile devices that restricts some website feature, so it is advised to use computer device (PC or laptop) instead to complete the scholarship application.</li>
         <li>If the above steps didn't solve your problem, you may contact the assigned EBSU staff for further assistance. </li>
       
        </ol> 
          </div>
    </div>
     
    </div>
     <div class="card">
    <div class="card-header" id="headingFour">
      <h5 class="mb-0">
        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseThree">
           <h4> I can't upload my documents/files, it says error. What should I do?</h4>
        </button>
      </h5>
    </div>
    <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
      <div class="card-body">
          If you can't upload your documents/files during scholarship application, this would mean that your screen had been idle/inactive for more than 20 minutes, or the document you uploaded is corrupted . You will receive an error like this <img src="img/default/body/uploaderror.png" height="80px" class="img-responsive"/>. The system will auto-logout your account and its session activity. To fix this issue, do the following steps:
       <ol>
        <li>Reload again the website, this time you will repeat again all the steps.</li>
          <li>To avoid idle/inactive screen, Make sure that your files to be uploaded are already available in your end.</li>
         <li>Make sure that you will not leave your screen idle/inactive for more than 20 minutes. You may click any fields to resume the session.</li>
         <li>Make sure that your files are in correct image format. The prescribed file format is JPEG or PNG.</li>
         <li>Avoid using a large image file (more than 1GB). You may use any compressor sites incase your image exceeds the minimum file limit through this <strong><a href="https://imagecompressor.com/" target="_blank">LINK </a></strong>.</li>
         <li>There are mobile devices that restricts some website feature, so it is advised to use computer device (PC or laptop) instead to complete the scholarship application.</li>
        <li>If the above steps didn't solve your problem, you may contact the assigned EBSU staff for further assistance. </li>
       
        </ol> 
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
  
</script>
</body>
</html>
