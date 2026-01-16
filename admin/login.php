<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>eScholar</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="h4">Administrator Login</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in to start your session</p>

     
        <div class="input-group mb-3">
          <input type="text" class="form-control" id="txtUsername" placeholder="Username">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control"  id="txtPassword" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          
          <!-- /.col -->
          <div class="col-12">
            <button type="button" id="btnLogin" class="btn btn-primary btn-block">LOGIN</button>
          </div>
          <p><small>If you are a student, please login <a href="https://ebsu-escholar.com">here</a>.</small></p>
          <!-- /.col -->
        </div>
       

 
      <p class="mb-1 mt-3">
        <a href="../index.php">Go to home page</a>
      </p>
      
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
 <!-- Sweet Alert 2 -->
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="plugins/sweetalert2.js"></script>
<script>

$('#txtPassword').keypress(function(event){
  var keycode = (event.keyCode ? event.keyCode : event.which);
  if(keycode == '13'){
    login();
  }
});

function login(){

  var username = $("#txtUsername").val();
  var password = $("#txtPassword").val();

   if(username==""){
      showAlert('error','Empty Fields','Please enter username! ');
      return;
    }
  if(password==""){
     showAlert('error','Empty Fields','Please enter password! ');
     return;
   }

  var values = {
  "username": username,
  "password": password,
  "display": 'admin'
  }

  $.ajax({
    type: "POST",
    url: "php_operation/logincode.php",
    data: values,
    dataType: 'JSON',
    success: function(response){

      var status = response[0].status;
      var error = response[0].error;

      if(status=="success")  showAlert('success','Success','You successfully logged in your account!');
      if(status=="error")  showAlert('error','Error',error);

    }




  });
}
$(document).on('click', '#btnLogin', function () {
  login();

});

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
    if(icon=='success') 	window.location="index.php";



  }
})



}
</script>
</body>
</html>
