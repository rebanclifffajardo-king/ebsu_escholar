<!DOCTYPE html>
<html lang="en">

<?php 
include 'main_components/links.php'; 
$userid = $_GET['userid'];

?>

<body class="hold-transition layout-top-nav">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>
    <input type="hidden" value="<?php echo $userid; ?>" id="userid">

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-3">
  
            <div class="card">
            <div class="card-header bg-custom text-white">
                <h4><marquee behavior="" direction="">Announcement!!!</marquee> </h4>
              </div>
              <div class="card-body" id="divAnnouncement">
                  <div class="post">
                    <p>
                    EBSU Law Education Assistance Program is now open for application for S.Y. 2023-2024. Link is posted at the City Government of Davao Facebook page.
                    </p>
                    <p>
                      <a href="#" class="link-black text-sm">Posted: July 24, 2023</a>
                    </p>
                  </div>
                  
                  <div class="post">
                    <p>
                    EBSU Law Education Assistance Program is now open for application for S.Y. 2023-2024. Link is posted at the City Government of Davao Facebook page.
                    </p>
                    <p>
                      <a href="#" class="link-black text-sm">Posted: July 24, 2023</a>
                    </p>
                  </div>
                  
              </div>
            </div><!-- /.card -->
          </div>
          <!-- /.col-md-6 -->
          <div class="col-lg-9">
         
            <div class="card">
              <div class="card-header bg-custom text-white text-center">
                <h3> News and Updates </h3>
              </div>
         
          <div class="card-body" id="divNews">
            
          <div class="row">
                <div class="col-auto">
                    <img class="img-fluid img-thumbnail" src="img/default/news_image/news1.jpeg" alt="Photo" style="height:140px;width:140px;">
                </div>
                <div class="col px-4">
                    <div>
                        <div class="float-right">Posted: July 24, 2023</div>
                        <h3>FOR ALL SCHOLARSHIP APPLICANTS</h3>
                        <p class="mb-0 addReadMore">
                        Please be informed that you will receive a notification from our office regarding the status of your application beginning tomorrow until next week. Kindly wait for our notification thru SMS .
                        You will only submit your complete documents at our office when you are notified and required to do so.
                        Thank you.
                        </p>
                    </div>
                </div>
            </div>
            <hr/>

            <div class="row">
                <div class="col-auto">
                <img class="img-fluid img-thumbnail" src="img/default/news_image/news1.jpeg" alt="Photo" style="height:140px;width:140px;">
               </div>
                <div class="col px-4">
                    <div>
                        <div class="float-right">2021-04-20 11:54pm</div>
                        <h3>PLEASE READ</h3>
                        <p class="mb-0 addReadMore">
                        Please be informed that you will receive a notification from our office regarding the status of your application beginning tomorrow until next week. Kindly wait for our notification thru SMS . You will only submit your complete documents at our office when you are notified and required to do so. Thank you.
                        </p>
                    </div>
                </div>
            </div>

          </div>
           
  
    

    
            </div>
          </div>
          <!-- /.col-md-9 -->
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
 

 $("#modalReset").modal('show'); 

 
 $(document).on('click', '#btnResetPass', function () {
    
    var userid = $('#userid').val();
    var code = $('#txtCode').val();
    var password = $('#txtPassword').val();
    var password1 = $('#txtPasswordC').val();
    if(code==''){
    showAlert('error','Error','Please enter the code!');
    return;
     }  
    if(code==''){
    showAlert('error','Error','Please enter the code!');
    return;
     }  
    if(password==''){
    showAlert('error','Error','Please enter your new password!');
    return;
     }  
    if(password1==''){
    showAlert('error','Error','Please enter the confirmed password!');
    return;
     }  
    if(password!=password1){
    showAlert('error','Error','Both passwords must be the same!');
    return;
     }  


  var values = { 
  "userid": userid,
  "code": code,
  "password": password,
  "password1": password1,
  "display": 'reset_pass'
  }

  showLoading('Updating your password...');
  $.ajax({
    type: "POST",
    url: "admin/php_operation/logincode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){

      var status = response[0].status;
      var error = response[0].error;

      if(status=="success")  showAlertCustom('success','Success','You successfully updated your password!');
      if(status=="error")  showAlert('error','Error',error);

    }


  });

    
    
  });
    

 function showAlertCustom(icon, title, content){
    Swal.fire({
    icon:icon,
    title: title,
    text: content,
    confirmButtonText: 'CONTINUE',
    allowEscapeKey: false,
    allowOutsideClick: false,
  }).then((result) => {
  
    if (result.isConfirmed) {
      window.location="index.php";
  
  
    }
  })
  
  
  } 
checkParams();
 
function checkParams(){
  var data = {'display': "announcement"};
  getAnnouncementData(data,'announcement');
  var data = {'display': "news"};
 getAnnouncementData(data,'news');
    
}
 

    function getAnnouncementData(data,displayType){ 
      $.ajax({
     type: "POST",
     url: "admin/php_operation/announcementcode.php",
     data: data,
     dataType: 'JSON',
     success:  function(response){
      var len = response.length;
      if(len>0){
        if(displayType=='announcement')setAnnouncementData(response);
        if(displayType=='news')setNewsData(response);
      }
      else{
        $("#divAnnouncement").html('<p>No announcement yet.</p>'); 
      }
      
      },
      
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

        col+='<div class="post">';
        col+='<p class="addReadMore">';
        col+=message;
        col+='</p>';
        col+='<p>';
        col+='<a href="#" class="link-black text-sm">Posted: '+dateposted+'</a>';
        col+='</p>';
        col+='</div>';
    
      }      
    //  console.log(col); 
      $("#divAnnouncement").html(col); 
      
     
    }
     function setNewsData(response){
      var col=""; 
      var len = response.length;
        
      for(var i=0; i<len; i++){  
        var id = response[i].id; 
        var title = response[i].title;
        var message = response[i].message;
        var image = response[i].image;
        var dateposted = response[i].dateposted; 

        col+='<div class="row">';
        col+='<div class="col-auto">';
        col+='<img class="img-fluid img-thumbnail" src="'+image+'" alt="Photo" style="height:140px;width:140px;">';
        col+='</div>';
        col+='<div class="col px-4">';
        col+='<div>';
        col+='<div class="float-right">Posted: '+dateposted+'</div>';
        col+='<h3>'+title+'</h3>';
        col+='<p class="mb-0 addReadMore" >';
        col+=message;
        col+='</p>';
        col+='</div>';
        col+='</div>';
        col+='</div>';
        col+='<hr/>';
    
      }      
    //  console.log(col); 
      $("#divNews").html(col);  

      setReadMore('.addReadMore'); 
    
      
    }
 function setReadMore(class_){
  $readMoreJS.init({
        target: class_,
        numOfWords: 25,
        toggle: true,
        moreLink: 'Read more...',
        lessLink: 'Read less'
      });
 }

  
</script>
</body>
</html>
