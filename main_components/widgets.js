  
	
$('#btnResetPassword').on('click', function(e){
  var email = $("#txtFEmail").val(); 
       
  if(email==""){
    showAlert('error','Error','Please enter your email address!');
    return;
     }  
  
 var values = { 
  "email": email,
  "display": 'forgotpass_user'
  }

    showLoading('Checking the email...');
    $.ajax({
      type: "POST",
      url: "admin/php_operation/logincode.php",
      data: values,
      dataType: 'JSON',
      success: function(response){
  
        var status = response[0].status;
        var error = response[0].error;
  
        if(status=="success")  showAlert('success','Success','A Reset Code has been successfully sent to your email.');
        if(status=="error")  showAlert('error','Error',error);
  
      }
  
 
    });

});
$('#btnCheckRegister').on('click', function(e){
  //console.log('logged'); 
  var fname = $("#txtFname_r").val(); 
  var mname = $("#txtMname_r").val();  
  var lname = $("#txtLname_r").val();  
  var ext = $("#txtExt_r").val();  
  var mobile = $("#txtMobile_r").val();  
  var telephone = $("#txtTelephone_r").val();  
  var email = $("#txtEmail_r").val();  
  var fb = $("#txtFb_r").val();  
  var username = $("#txtUsername_r").val();  
  var pass = $("#txtPassword_r").val();  
  var cpass = $("#txtCPassword_r").val();  
     
  if(fname==""){
   showAlert('error','Error','Please enter your first name!');
   return;
    }    
  if(lname==""){
   showAlert('error','Error','Please enter your last name!');
   return;
    }  
  if(mobile==""){
   showAlert('error','Error','Please enter your mobile phone!');
   return;
    }  
  if(mobile.substring(0, 1)!="9"){
    showAlert('error','Error','The mobile phone must start with 9!');
    return;
    }  
      
  if(email==""){
   showAlert('error','Error','Please enter your email address!');
   return;
    }  
  if(fb==""){
   showAlert('error','Error','Please enter your facebook link!');
   return;
    }  
  
  if(username==""){
   showAlert('error','Error','Please enter your username!');
   return;
    }  
  if(pass==""){
   showAlert('error','Error','Please enter your password!');
   return;
    }  
  if(cpass==""){
   showAlert('error','Error','Please enter your confirm password!');
   return;
    }  
  if(cpass!=pass){
    showAlert('error','Error','Both new passwords must be the same!');
   return;
    }  
    if(pass.length<6){
      showAlert('error','Error','The password must be atleast 6 characters!');
      return;
      }  


 var values = { 
   "fname": fname,
   "mname": mname,
   "lname": lname,
   "ext": ext,
   "mobile": mobile,
   "telephone": telephone,
   "email": email,
   "fb": fb,
   "username": username,
   "pass": pass,
   "display": 'register_user'
   }

     showLoading('Checking your account details...');
     $.ajax({
       type: "POST",
       url: "admin/php_operation/logincode.php",
       data: values,
       dataType: 'JSON',
       success: function(response){
   
         var status = response[0].status;
         var error = response[0].error;
   
         if(status=="success")  showAlert('success','Success','Verification Email Sent! Please check your email to complete registration.');
         if(status=="error")  showAlert('error','Error',error);
   
       }
   
  
     });

});



$('#btnLogin').on('click', function(e){
   
    $('#modalLogin').modal('show');
 
 });

$('#btnGoLogin').on('click', function(e){
   
    $('#modalLogin').modal('show');
 
 });

 $('#txtPassword').keypress(function(event){
  var keycode = (event.keyCode ? event.keyCode : event.which);
  if(keycode == '13'){
    login();
  }
});
function login(){
  //console.log('logged');
  var username = $("#txtUsername").val(); 
  var password = $("#txtPassword").val();  
     
  if(username==""){
   showAlert('error','Error','Please enter your username!');
   return;
    }  
  if(password==""){
   showAlert('error','Error','Please enter your password!');
   return;
    }  


 var values = {
   "username": username,
   "password": password,
   "display": 'user'
   }
 
   showLoading('Checking your account details...');
   $.ajax({
     type: "POST",
     url: "admin/php_operation/logincode.php",
     data: values,
     dataType: 'JSON',
     success: function(response){
 
       var status = response[0].status;
       var error = response[0].error;
 
       if(status=="success_login")  showAlert('success_login','Success','You successfully logged in your account!');
       if(status=="error")  showAlert('error','Error',error);
 
     }
 

   });

}
function loginIns(){
  //console.log('logged');
  var username = $("#txtUsername_ins").val(); 
  var password = $("#txtPassword_ins").val();  
     
  if(username==""){
   showAlert('error','Error','Please enter your username!');
   return;
    }  
  if(password==""){
   showAlert('error','Error','Please enter your password!');
   return;
    }  


 var values = {
   "username": username,
   "password": password,
   "display": 'institution'
   }
 
   showLoading('Checking your account details...');
   $.ajax({
     type: "POST",
     url: "admin/php_operation/logincode.php",
     data: values,
     dataType: 'JSON',
     success: function(response){
 
       var status = response[0].status;
       var error = response[0].error;
 
       if(status=="success_login")  showAlert('success_login','Success','You successfully logged in your account!');
       if(status=="success_login_ins")  showAlert('success_login_ins','Success','You successfully logged in your account!');
       if(status=="error")  showAlert('error','Error',error);
 
     }
 

   });

}

$('#btnCheckLogin').on('click', function(e){
  login();
   
 });
$('#btnCheckLogin_ins').on('click', function(e){
  loginIns();
   
 });

 $('#btnLogout').on('click', function(e){
  Swal.fire({
    title: 'Are you sure you want to logout?',
    text:  'This will exit you in the account dashboard.',
    icon: 'question',
    showCancelButton: true,
    }).then((result) => {
    if (result.isConfirmed) {
    
       window.location.replace("admin/php_operation/logout_user.php");
  
    }
    });

 
 });
 $('#btnLogoutIns').on('click', function(e){
  Swal.fire({
    title: 'Are you sure you want to logout?',
    text:  'This will exit you in the account dashboard.',
    icon: 'question',
    showCancelButton: true,
    }).then((result) => {
    if (result.isConfirmed) {
    
       window.location.replace("admin/php_operation/logout_ins.php");
  
    }
    });

 
 });
 
 $('#btnRegister').on('click', function(e){
  $('#modalTerms').modal('show'); 
 
 });
  
 
 
 
 $('#btnForgotPass').on('click', function(e){
  $('#modalForgotPass').modal('show'); 
 
 });




 function showAlert(icon, title, content){
    Swal.fire({
    icon: (icon=='success_login' ||icon=='success_login_ins' )?'success':icon,
    title: title,
    text: content,
    confirmButtonText: 'CONTINUE',
    allowEscapeKey: false,
    allowOutsideClick: false,
  }).then((result) => {
  
    if (result.isConfirmed) {
    /* for getting the current url
      var pathArray = window.location.pathname.split( '/' );
      var url = pathArray[2];
     // console.log(pathArray[2]);
     */

      if(icon=='success_login'){
        window.location="account.php";
      }  
      if(icon=='success_login_ins')   window.location="institution_account.php";
      if(icon=='success')   location.reload(true);
      if(content=='Application Request Sent!') window.location="admin/php_operation/sessionupdate.php";
     
  
  
    }
  })
  
  
  } 
  function showLoading(title){
      //sweet modal success
      let timerInterval
      Swal.fire({
      allowEscapeKey: false,
      allowOutsideClick: false,
      title: title,
      html: 'It will take shortly. Please wait',
      onBeforeOpen: () => {
      Swal.showLoading()
      timerInterval = setInterval(() => {
      const content = Swal.getContent()
      if (content) {
      const b = content.querySelector('b')
      if (b) {
      b.textContent = Swal.getTimerLeft()
      }
      }
      }, 100)
      },
      onClose: () => {
      clearInterval(timerInterval)
      }
      }).then((result) => {

      if (result.dismiss === Swal.DismissReason.timer) {
      console.log('I was closed by the timer')

      }
      })
      } 

     

          		
	function notagree(){
     
    $('#modalTerms').modal('hide');
 
 
  	}

    getNotif();
function getNotif(){

  //alert('transaction');
var data = {
         'display': "user"
         };

    $.ajax({
         type: "POST",
         url: "admin/php_operation/notificationcode.php",
         data: data,
         dataType: 'JSON',
         success:  function(response){

    var len = response.length;

    var col="";

      for(var i=0; i<len-1; i++){

      var id = response[i].id;
      var subject = response[i].subject;
      var message = response[i].message;
      var date = response[i].date;
      var time = response[i].time;
      var time_diff = response[i].time_diff;
      var type = response[i].type;  
      var notif_unseen = notif_unseen;
      var notif_click = notif_click;
      console.log(response[len-1].countnotif);


      col+='<a href="'+reqType(type)+'" class="dropdown-item">';
      col+='<div class="media">';
      col+='<div class="media-body">';
      col+='<h3 class="dropdown-item-title">';
      //col+='<i class="fa fa-bell mr-1"></i>  '+titleType(type);
     // col+='<span class="'+starType(type)+'"><i class="fas fa-star"></i></span>';
      col+='</h3>';
      col+='<p class="text-sm">'+message+'</p>';
      col+='<p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> '+time_diff+'</p>';
      col+='</div>';
      col+='</div>';
      col+='</a>';
      col+='<div class="dropdown-divider"></div>';

      }

    //  alert(col);
if((len-1)>0){
  $("#notifcontent").html(col);
  var countnotif = response[len-1].countnotif;
   if(countnotif>0)	$("#notifbadge").html('<i class="far fa-bell"></i><span class="badge badge-danger navbar-badge">'+countnotif+'</span>');
   else	$("#notifbadge").html('<i class="far fa-bell"></i>');
}
    }

        });
}

function starType(status){
  if(status=="approved") return "float-right text-sm text-success";
  if(status=="denied") return "float-right text-sm text-danger";
  if(status=="pending") return "float-right text-sm text-warning";
  else return "float-right text-sm text-warning";

}
function reqType(type){
  if(type=="referral") return "referral.php";
  if(type=="appointment") return "index.php";
   if(type=="settings") return "settings.php";
  else return "notification.php";

}
function iconType(status){
  if(status=="referral") return "fa fa-stethoscope";
  if(status=="appointment") return "fa fa-calendar";
  if(status=="settings") return "fas fa-cog";
  else return "fas fa-book";

}
function titleType(status){
  if(status=="qualified") return "New Referral";
  if(status=="appointment") return "Appointment Request";
  if(status=="settings") return "New Changes";
  else return "fas fa-book";

}

function restartDatatable(tblname){
  $(tblname).DataTable().destroy();
  }
  function initDatatableNormal(tblname){
    table =  $(tblname).DataTable({
   "responsive": true,
   "searchable":false,
   "autoWidth": false
   });
    
 }