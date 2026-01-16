<?php 
session_start();
require_once 'db/databaseConnection.php';
include 'main_components/links.php';
include 'admin/php_operation/sessioncheck_user.php'; 

if($user==null || $_SESSION['type']<>'user' || !isset($_SESSION['type']) ) header('location: index.php');

?>
<!DOCTYPE html>
<html lang="en">
<?php include 'steps/operations.php'; ?>


<body class="hold-transition layout-top-nav">
  <input type="hidden" id="checkLogged" value="<?php echo (isset($_SESSION['logged']))?'yes':'no'; ?>">
<div class="wrapper">
<?php include 'main_components/navbar.php'; ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <br/>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid" >
        <div class="row">
       
          
          <div class="col-sm-12"> <!-- offset-1 -->
            <div class="card">
              <div class="card-body" id="divAccount" style="overflow-x: scroll;">
              <span class="d-flex justify-content-end cstm_date">
              <label><b><span class="fas fa-calendar-alt" style="font-size: 14px;"></span> Date:</b>
              <?php $date=getdate(date("U"));
              $datenow="$date[weekday], $date[month] $date[mday], $date[year]";
              echo $datenow;
              ?>
              </label>
              </span>
              <center><div class="container border shadow p-3 bg-white rounded col-sm-12 cstm_formtitle" style="background-color: #eee"><h4><b><?php echo strtoupper($scholarship->title);?><br> APPLICATION FORM</b></h4></div></center><br>
 
              <div id="stepper" class="bs-stepper">
                    <?php include 'steps/steplist.php'; ?>
                    <?php include 'steps/stepcontent.php'; ?>
                     

                </div>
              

               
              </div><!-- /.card -->
          </div>
          
        </div>
        <!-- /.row -->
        <?php include 'main_components/modal.php'; ?>
        <?php  include 'steps/review.php'; ?>

        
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
 
 
  var checkLogged = $('#checkLogged').val();
  if(checkLogged!='yes'){
    $('#modalCheckLogin').modal('show');
   
  }



	// Loaded via <script> tag, create shortcut to access PDF.js exports.
var pdfjsLib = window['pdfjs-dist/build/pdf'];
// The workerSrc property shall be specified.
pdfjsLib.GlobalWorkerOptions.workerSrc = 'js/pdf.worker.min.js';

 
  $('.select2').select2();
 bsCustomFileInput.init();  
 
 var stepper = new Stepper(document.querySelector('#stepper'));
	$(document).ready(function () {
	var stepper = new Stepper($('.bs-stepper')[0]);
	stepper.to(1);
	});
  

	function popupinfo() {
		var popup = document.getElementById("myPopup");
		popup.classList.toggle("show");
	}

  function validateimage(input) {;
		var validExtensions = ['jpg','png','jpeg','gif','bmp','tif']; //array of valid extensions
		var fileName = input.files[0].name;
  
    $('#output').attr('src',window.URL.createObjectURL(input.files[0]));
    }

		function getExtension(filename) {
		var parts = filename.split('.');
		return parts[parts.length - 1];
		}

		function isPdf(filename) {
		var ext = getExtension(filename);
		switch (ext.toLowerCase()) {
		case 'pdf':
		//etc
		return true;
		}
		return false;
		}
 
 function showPdfPreview(file,canvasid){
	var file =event.target.files[0];
			var fileReader = new FileReader();  
			fileReader.onload = function() {
				var pdfData = new Uint8Array(this.result);
				// Using DocumentInitParameters object to load binary data.
				var loadingTask = pdfjsLib.getDocument({data: pdfData});
				loadingTask.promise.then(function(pdf) {
				console.log('PDF loaded');
				
				// Fetch the first page
				var pageNumber = 1;
				pdf.getPage(pageNumber).then(function(page) {
					console.log('Page loaded');
					
					var scale = 0.75;
					var viewport = page.getViewport({scale: scale});

					// Prepare canvas using PDF page dimensions
					var canvas = $(canvasid)[0];
					var context = canvas.getContext('2d');
					canvas.height = viewport.height;
					canvas.width = viewport.width;

					// Render PDF page into canvas context
					var renderContext = {
					canvasContext: context,
					viewport: viewport
					};
					var renderTask = page.render(renderContext);
					renderTask.promise.then(function () {
					console.log('Page rendered');
					});
				});
				}, function (reason) {
				// PDF loading error
				console.error(reason);
				});
			};
			fileReader.readAsArrayBuffer(file);
	 
 }		

 function showPdfPreviewReq(file,canvasid){
	// var file =event.target.files[0];
			var fileReader = new FileReader();  
			fileReader.onload = function() {
				var pdfData = new Uint8Array(this.result);
				// Using DocumentInitParameters object to load binary data.
				var loadingTask = pdfjsLib.getDocument({data: pdfData});
				loadingTask.promise.then(function(pdf) {
				console.log('PDF loaded');
				
				// Fetch the first page
				var pageNumber = 1;
				pdf.getPage(pageNumber).then(function(page) {
					console.log('Page loaded');
					
					var scale = 1.5;
					var viewport = page.getViewport({scale: scale});

					// Prepare canvas using PDF page dimensions
					var canvas = $(canvasid)[0];
					var context = canvas.getContext('2d');
					canvas.height = viewport.height;
					canvas.width = viewport.width;

					// Render PDF page into canvas context
					var renderContext = {
					canvasContext: context,
					viewport: viewport
					};
					var renderTask = page.render(renderContext);
					renderTask.promise.then(function () {
					console.log('Page rendered');
					});
				});
				}, function (reason) {
				// PDF loading error
				console.error(reason);
				});
			};
			fileReader.readAsArrayBuffer(file);
	 
 }	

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

    $('#applicantgrade').on('change', function() {
        var numb = $(this)[0].files[0].size/1024/1024;
        numb = numb.toFixed(2);
        if(numb > 10){
        alert('Image file is too big, maximum is 10MB.');
        this.value="";
        }
        var file = $('#applicantgrade');
        if (isPdf(file.val())) {
        //	document.getElementById('cardoutput').src =('images/profile_pic/no_preview.png');
        console.log('it is a pdf');
        showPdfPreview(file,"#pdfViewer");
        document.getElementById('cardoutput').style.display = 'none';
        document.getElementById('pdfViewer').style.display = 'block';
        }else{
        document.getElementById('cardoutput').style.display = 'block';
        document.getElementById('pdfViewer').style.display = 'none';
        document.getElementById('cardoutput').src = window.URL.createObjectURL(this.files[0]);
        console.log('it is an image');
        } 

    });



    $(document).on('click', '#btnGrade', function () {
		var avg = $("#genverage").val();
		var file = $('#applicantgrade').get(0).files.length;
		var pic = $('#applicantpict').get(0).files.length;
		
		checkGrade(avg,file,pic);

    });
    
	function checkGrade(avg,file,pic){
		var mingrade = <?php echo $scholarship->min_grade; ?>;
		 
		if (avg=="") {
			showAlert('error','Empty Fields','Please enter grade! ');
			$('#genverage').css('border-color', 'red');
			return;
		}
		if(avg < mingrade ) {
			showAlert('error','Invalid Grade','The General Average must be '+mingrade+' and above. ');
	        $('#genverage').css('border-color', 'red');
	        return;
	    } 
		if(avg > 100 ) {
			showAlert('error','Invalid Grade','The General Average must be not greater than 100! ');
	        $('#genverage').css('border-color', 'red');
	        return;
	    } 
		if (file === 0) {
			showAlert('error','No File Upload','Please upload your proof of General Average! ');
			$('#applicantgrade').css('border-color', 'red');
			return; 
		}
		if (pic === 0) {
			showAlert('error','No Image Upload','Please upload your 2x2 picture! ');
			$('#applicantpict').css('border-color', 'red');
			return; 
		}

		$('#genverage').css('border-color', '#1a75ff');
		$('#applicantgrade').css('border-color', '#1a75ff');
		$('#applicantpict').css('border-color', '#1a75ff');

		// uploadGradeValues();
		setReviewDisplayStep1();
		stepper.next();
		
	}
  
function setReviewDisplayStep1(){
	 
   $('#Get_avg').html($('#genverage').val());
  
 }

 $(document).on('click', '#btnPersInfo', function () {
	//	stepper.next(); 
	  checkPersonalInfo();
 
  });
  function checkPersonalInfo(){
	 
   var lastname = $("#lastname").val();
   var firstname = $("#firstname").val();
   var middlename = $("#middlename").val();
   var extension = $("#extension").val();
   var birtdate = $("#birtdate").val();
   var txtAge = $("#txtAge").val();
   var placebirth = $("#placebirth").val();
   var sex =  $("input[type='radio'][name='sex']:checked").val();
   var status = $("input[type='radio'][name='status']:checked").val();
   var addressid = $("#addressid").val();
   var district = $("#district").val();
   var barangay = $("#barangay").val();
   var religionid = $("#religionid").val();
   var mobileno = $("#mobileno").val();
   var telephoneno = $("#telephoneno").val();
   var indiradio = $("input[type='radio'][name='indiradio']:checked").val();
   var tribu = $("#tribu").val();
   var diffabledradio = $("input[type='radio'][name='diffabledradio']:checked").val();
   var pungkol = $("#pungkol").val();
   var schoolnames = $("#schoolnames").val();
   var course = $("#course").val();
   var empedradio =$("input[type='radio'][name='empedradio']:checked").val();
   var emp = $("#emp").val();
   var stu_income = $("#stu_income").val();
   var scholaradio = $("input[type='radio'][name='scholaradio']:checked").val();
   var det = $("#det").val();
  
 
   
   if(middlename.toLowerCase().indexOf("n/a")!=-1) {
     showAlert('error','Invalid Middle Name','Please enter a valid middle name.');
     $('#lastname').css('border-color', 'red');
     return;
   }
   if(extension.toLowerCase().indexOf("n/a")!=-1) {
     showAlert('error','Invalid Extension Name','Please enter a valid extension name.');
     $('#lastname').css('border-color', 'red');
     return;
   }
 
    
  
    
   if (lastname=="") {
     showAlert('error','Empty Fields','Please enter your last name');
     $('#lastname').css('border-color', 'red');
     return;
   }
   if (firstname=="") {
     showAlert('error','Empty Fields','Please enter your first name');
     $('#firstname').css('border-color', 'red');
     return;
   }
   if (birtdate=="") {
     showAlert('error','Empty Fields','Please enter your birthdate');
     $('#birtdate').css('border-color', 'red');
     return;
   }
   if (txtAge=="") {
     showAlert('error','Empty Fields','Please enter your age');
     $('#txtAge').css('border-color', 'red');
     return;
   }
        
   if(txtAge<=0){
     showAlert('error','Invalid Age','Please enter a valid age! ');
     $('#txtAge').css('border-color', 'red');
     return;
   }
   if (placebirth=="") {
     showAlert('error','Empty Fields','Please enter your birth place');
     $('#placebirth').css('border-color', 'red');
     return;
   }
   if(sex==null){
     showAlert('error','Empty Fields','Please select your sex/gender ');
     return;
   }
   if(status==null){
     showAlert('error','Empty Fields','Please select your status ');
     return;
   }
   if (addressid=="") {
     showAlert('error','Empty Fields','Please enter a valid address');
     $('#addressid').css('border-color', 'red');
     return;
   }
   if(district==null){
     showAlert('error','Empty Fields','Please select district');
     $('#district').css('border-color', 'red');
     return;
   }
   if(barangay==null){
     showAlert('error','Empty Fields','Please select barangay');
     $('#barangay').css('border-color', 'red');
     return;
   }
   if (religionid=="") {
     showAlert('error','Empty Fields','Please enter your religion');
     $('#religionid').css('border-color', 'red');
     return;
   }
   if (mobileno=="") {
     showAlert('error','Empty Fields','Please enter a valid mobile number');
     $('#mobileno').css('border-color', 'red');
     return;
   }
   if(indiradio==null){
     showAlert('error','No Selection','Please select whether you are a member of an Indigenous Culture');
     return;
   }
   if(indiradio=='Yes'){
     if (tribu==null) {
     showAlert('error','No Selection','Please select your tribe');
     $('#tribu').css('border-color', 'red');
      return;
     }
         
   }
   if(diffabledradio==null){
     showAlert('error','Empty Fields','Please select whether you are differently-abled');
     return;
   }

   if(diffabledradio=='Yes'){
     if (pungkol=="") {
     showAlert('error','Empty Fields','Please enter the type of disability');
     $('#pungkol').css('border-color', 'red');
      return;
     }
   }
   if(schoolnames==null){
     showAlert('error','Empty Fields','Please select the school intended to enroll in');
     $('#schoolnames').css('border-color', 'red');
     return;
   }
  
   if(course==null){
     showAlert('error','Empty Fields','Please select the course intended to enroll in');
     $('#course').css('border-color', 'red');
     return;
   }
   if(empedradio==null){
     showAlert('error','Empty Fields','Please select whether you are employed ');
     return;
   }
   if(empedradio=='Yes'){
     if (emp=="") {
     showAlert('error','Empty Fields','Please enter your employer');
     $('#emp').css('border-color', 'red');
      return;
     }
    
   }
   if(scholaradio==null){
     showAlert('error','Empty Fields','Please select whether you are a recipient of any other scholarship/grant with regard to this study');
     return;
   }
   if(scholaradio=='Yes'){
     if (det=="") {
     showAlert('error','Empty Fields','Please enter existing scholarship details');
     $('#det').css('border-color', 'red');
      return;
     }
    
   }
 
   clearErrorPersColor();
   setReviewDisplayStep2();
   //savePersonalInfo();
   stepper.to(3);
   
   
  

 }
  function clearErrorPersColor(){

    $("#lastname").css('border-color', '#gray');
    $("#firstname").css('border-color', '#gray');
    $("#middlename").css('border-color', '#gray');
    $("#extension").css('border-color', '#gray');
    $("#birtdate").css('border-color', '#gray');
    $("#txtAge").css('border-color', '#gray');
    $("#placebirth").css('border-color', '#gray');
    $("#addressid").css('border-color', '#gray');
    $("#district").css('border-color', '#gray');
    $("#barangay").css('border-color', '#gray');
    $("#religionid").css('border-color', '#gray');
    $("#mobileno").css('border-color', '#gray');
    $("#telephoneno").css('border-color', '#gray');
    $("#tribu").css('border-color', '#gray');
    $("#pungkol").css('border-color', '#gray');
    $("#schoolnames").css('border-color', '#gray');
    $("#course").css('border-color', '#gray');
    $("#emp").css('border-color', '#gray');
    $("#stu_income").css('border-color', '#gray');
    $("#det").css('border-color', '#gray');
    }

    function setReviewDisplayStep2(){
      $('#childYourName').val($('#lastname').val() + ", "+ $('#firstname').val());
      $('#rev_lastname').html($('#lastname').val());
      $('#rev_firstname').html($('#firstname').val());
      $('#rev_middlename').html($('#middlename').val());
      $('#rev_extension').html($('#extension').val());
      $('#rev_bdate').html($('#birtdate').val());
      $('#rev_age').html($('#txtAge').val());
      $('#rev_bplace').html($('#placebirth').val());
      $('#setgender').html($("input[name='sex']:checked").val());
      $('#setstatus').html($("input[name='status']:checked").val());
      $('#rev_address').html($('#addressid').val());
      $('#rev_district').html($('#district').val());
      $('#rev_barangay').html($('#barangay option:selected').text());
      $('#rev_religion').html($('#religionid').val());
      $('#rev_mobile').html($('#mobileno').val());
      $('#rev_phone').html($('#telephoneno').val());
      $('#Indigenous').html($("input[name='indiradio']:checked").val());
      $('#rev_tribe').html($('#tribu').val());
      $('#Differently-Abled').html($("input[name='diffabledradio']:checked").val());
      $('#rev_disability').html($('#pungkol').val());
      $('#rev_school').html($('#schoolnames option:selected').text());
      $('#rev_course').html($('#course option:selected').text());
      $('#Employed').html($("input[name='empedradio']:checked").val());
      $('#rev_employer').html($('#emp').val());
      $('#rev_student_income').html($('#stu_income').val());
      $('#Scholarship').html($("#input[name='scholaradio']:checked").val());
      $('#rev_scholarship').html($('#det').val());
      
      }

      $(document).on('click', '#btnEdBg', function () {	 
		checkEducBack();
	});
  function checkEducBack(){

    var elemschool = $("#elemschool").val();
    var elemdeg = $("#elemdeg").val();
    var elemfrom = $("#elemfrom").val();
    var elemto = $("#elemto").val();
    var elemacad = $("#elemacad").val();
    var secondschool = $("#secondschool").val();
    var seconddeg = $("#seconddeg").val();
    var secondfrom = $("#secondfrom").val();
    var secondto = $("#secondto").val();
    var secondacad = $("#secondacad").val();
    var vocschool = $("#vocschool").val();
    var vocdeg = $("#vocdeg").val();
    var vocfrom = $("#vocfrom").val();
    var vocto = $("#vocto").val();
    var vocacad = $("#vocacad").val();

    if (elemschool=="") {
      showAlert('error','Empty Fields','Please enter name of school in Elementary Level!');
      $('#elemschool').css('border-color', 'red');
      return;
    }
    if (elemfrom=="") {
      showAlert('error','Empty Fields','Please enter (from) inclusive dates (in years) in Elementary Level!');
      $('#elemfrom').css('border-color', 'red');
      return;
    }
    if (elemto=="") {
      showAlert('error','Empty Fields','Please enter (to) inclusive dates (in years) in Elementary Level!');
      $('#elemto').css('border-color', 'red');
      return;
    }
    if (elemacad=="") {
      showAlert('error','Empty Fields','Please enter academic honors received in Elementary Level!');
      $('#elemacad').css('border-color', 'red');
      return;
    }

    if (secondschool=="") {
      showAlert('error','Empty Fields','Please enter name of school in Junior High Level!');
      $('#secondschool').css('border-color', 'red');
      return;
    }
    if (secondfrom=="") {
      showAlert('error','Empty Fields','Please enter (from) inclusive dates (in years) in Junior High Level!');
      $('#secondfrom').css('border-color', 'red');
      return;
    }
    if (secondto=="") {
      showAlert('error','Empty Fields','Please enter (to) inclusive dates (in years) in Junior High Level!');
      $('#secondto').css('border-color', 'red');
      return;
    }
    if (secondacad=="") {
      showAlert('error','Empty Fields','Please enter academic honors received in Junior High Level!');
      $('#secondacad').css('border-color', 'red');
      return;
    }

    if (vocschool=="") {
      showAlert('error','Empty Fields','Please enter name of school in Senior High Level!');
      $('#vocschool').css('border-color', 'red');
      return;
    }
    if (vocdeg=="") {
      showAlert('error','Empty Fields','Please enter degree/course in Senior High Level!');
      $('#vocdeg').css('border-color', 'red');
      return;
    }
    if (vocfrom=="") {
      showAlert('error','Empty Fields','Please enter (from) inclusive dates (in years) in Senior High Level!');
      $('#vocfrom').css('border-color', 'red');
      return;
    }
    if (vocto=="") {
      showAlert('error','Empty Fields','Please enter (to) inclusive dates (in years) in Senior High Level!');
      $('#vocto').css('border-color', 'red');
      return;
    }
    if (vocacad=="") {
      showAlert('error','Empty Fields','Please enter academic honors received in Senior High Level!');
      $('#vocacad').css('border-color', 'red');
      return;
    }

    clearErrorEducColor();

    setReviewDisplayStep3();
    //saveEducBg();
    stepper.to(4);




    } 
    function setReviewDisplayStep3(){

    $('#rev_elem_school').html($('#elemschool').val());
    $('#rev_elem_degree').html($('#elemdeg').val());
    $('#rev_elem_from').html($('#elemfrom').val());
    $('#rev_elem_to').html($('#elemto').val());
    $('#rev_elem_acad').html($('#elemacad').val());
    $('#rev_sec_school').html($('#secondschool').val());
    $('#rev_sec_degree').html($('#seconddeg').val());
    $('#rev_sec_from').html($('#secondfrom').val());
    $('#rev_sec_to').html($('#secondto').val());
    $('#rev_sec_acad').html($('#secondacad').val());
    $('#rev_voc_school').html($('#vocschool').val());
    $('#rev_voc_degree').html($('#vocdeg').val());
    $('#rev_voc_from').html($('#vocfrom').val());
    $('#rev_voc_to').html($('#vocto').val());
    $('#rev_voc_acad').html($('#vocacad').val());
    
    }  
    function clearErrorEducColor(){
	 
   $("#elemschool").css('border-color', '#ced4da');
   $("#elemdeg").css('border-color', '#ced4da');
   $("#elemfrom").css('border-color', '#ced4da');
   $("#elemto").css('border-color', '#ced4da');
   $("#elemacad").css('border-color', '#ced4da');
   $("#secondschool").css('border-color', '#ced4da');
   $("#seconddeg").css('border-color', '#ced4da');
   $("#secondfrom").css('border-color', '#ced4da');
   $("#secondto").css('border-color', '#ced4da');
   $("#secondacad").css('border-color', '#ced4da');
   $("#vocschool").css('border-color', '#ced4da');
   $("#vocdeg").css('border-color', '#ced4da');
   $("#vocfrom").css('border-color', '#ced4da');
   $("#vocto").css('border-color', '#ced4da');
   $("#vocacad").css('border-color', '#ced4da');
    
}
function enable_disablefather(opt){
		if (opt=='Living') {
			$('#fclass :input').attr('readOnly', false);
			clearfatherfield();
		}else{
			$('#fclass :input').attr('readOnly', true);
			$('#fclass :input').css('border-color','gray');
			setfathernonevalue();
		}
	} 
  function enable_disablemother(opt){
		if (opt=='Living') {
			$('#mclass :input').attr('readOnly', false);
			clearmotherfield()
		}
		else{
			$('#mclass :input').attr('readOnly', true);
			$('#mclass :input').css('border-color','gray');
			setmothernonevalue();
		}
	}
  function setmothernonevalue(){
		var gettextvalue = document.getElementsByClassName('setmothernonvalue');
 			for (var i = 0 ;i < gettextvalue.length; i++){
 				gettextvalue[i].value="N/A";
 			}
	}
	function clearmotherfield(){
		var gettextvalue = document.getElementsByClassName('setmothernonvalue');
 			for (var i = 0 ;i < gettextvalue.length; i++){
 				gettextvalue[i].value='';
 			}
	}
  function setfathernonevalue(){
		var gettextvalue = document.getElementsByClassName('setfathernonvalue');
		for (var i = 0 ;i < gettextvalue.length; i++){
			gettextvalue[i].value="N/A";
		}
	}

	function clearfatherfield(){
		var gettextvalue = document.getElementsByClassName('setfathernonvalue');
		for (var i = 0 ;i < gettextvalue.length; i++){
			gettextvalue[i].value='';
		}

	}
  function checkParentData(){
		var flivingradio =  $("input[type='radio'][name='flivingradio']:checked").val();
		var f_name = $("#f_name").val();
		var f_address = $("#f_address").val();
		var f_occupation = $("#f_occupation").val();
		var f_education = $("#f_education").val();
		var f_salary = $("#f_salary").val();
		var f_share = $("#f_share").val();
		var f_debts = $("#f_debts").val();

		var mlivingradio =  $("input[type='radio'][name='mlivingradio']:checked").val();
		var m_name = $("#m_name").val();
		var m_address = $("#m_address").val();
		var m_occupation = $("#m_occupation").val();
		var m_education = $("#m_education").val();
		var m_salary = $("#m_salary").val();
		var m_share = $("#m_share").val();
		var m_debts = $("#m_debts").val();

		var homeradio =  $("input[type='radio'][name='homeradio']:checked").val();
		var ypurchased = $("#ypurchased").val();
		var homeprice = $("#homeprice").val();
		var amountrent = $("#amountrent").val(); 

		if(flivingradio==null){
			showAlert('error','No selection','Please select your father\'s status ');
			return;
		}
		if(flivingradio=='Living'){
			if (f_name=="") {
			showAlert('error','Empty Fields','Please enter your father\'s name');
			$('#f_name').css('border-color', 'red');
			return;
			}
			if (f_address=="") {
			showAlert('error','Empty Fields','Please enter your father\'s address');
			$('#f_address').css('border-color', 'red');
			return;
			}
			if (f_occupation=="") {
			showAlert('error','Empty Fields','Please enter your father\'s occupation');
			$('#f_occupation').css('border-color', 'red');
			return;
			} 
			if (f_education=="") {
			showAlert('error','Empty Fields','Please enter your father\'s highest educational attainment');
			$('#f_education').css('border-color', 'red');
			return;
			} 
			if (f_salary=="") {
			showAlert('error','Empty Fields','Please enter your father\'s annual salary');
			$('#f_salary').css('border-color', 'red');
			return;
			} 
			if (f_share=="") {
			showAlert('error','Empty Fields','Please enter your father\'s business share');
			$('#f_share').css('border-color', 'red');
			return;
			} 
			if (f_debts=="") {
			showAlert('error','Empty Fields','Please enter your father\'s other debts');
			$('#f_debts').css('border-color', 'red');
			return;
			} 
			 
		}
		if(mlivingradio==null){
			showAlert('error','No selection','Please select your mother\'s status ');
			return;
		}
		if(mlivingradio=='Living'){
			if (m_name=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s name');
			$('#m_name').css('border-color', 'red');
			return;
			}
			if (m_address=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s address');
			$('#m_address').css('border-color', 'red');
			return;
			}
			if (m_occupation=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s occupation');
			$('#m_occupation').css('border-color', 'red');
			return;
			} 
			if (m_education=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s highest educational attainment');
			$('#m_education').css('border-color', 'red');
			return;
			} 
			if (m_salary=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s annual salary');
			$('#m_salary').css('border-color', 'red');
			return;
			} 
			if (m_share=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s business share');
			$('#m_share').css('border-color', 'red');
			return;
			} 
			if (m_debts=="") {
			showAlert('error','Empty Fields','Please enter your mother\'s other debts');
			$('#m_debts').css('border-color', 'red');
			return;
			} 
			 
		}
		
	 	 
		var amountrent = $("#amountrent").val(); 

		if(homeradio==null){
			showAlert('error','No selection','Please select your home type ');
			return;
		}
		if(homeradio=='Owned'){
			if (homeprice=="") {
			showAlert('error','Empty Fields','Please enter your home price');
			$('#homeprice').css('border-color', 'red');
			return;
			}
			if (ypurchased=="") {
			showAlert('error','Empty Fields','Please enter the year purchased of home');
			$('#ypurchased').css('border-color', 'red');
			return;
			}
		}

		if(homeradio=='Rented'){
			if (amountrent=="") {
			showAlert('error','Empty Fields','Please enter monthly rent amount');
			$('#amountrent').css('border-color', 'red');
			return;
			}
		}
		clearErrorParentColor();
		setReviewDisplayStep4();
	//	saveParentDetails();
		stepper.to(5);

	}
	function clearErrorParentColor(){
	  	$("#f_name").css('border-color', 'gray');
		$("#f_address").css('border-color', 'gray');
		$("#f_occupation").css('border-color', 'gray');
		$("#f_education").css('border-color', 'gray');
		$("#f_salary").css('border-color', 'gray');
		$("#f_share").css('border-color', 'gray');
		$("#f_debts").css('border-color', 'gray');
 		$("#m_name").css('border-color', 'gray');
		$("#m_address").css('border-color', 'gray');
		$("#m_occupation").css('border-color', 'gray');
		$("#m_education").css('border-color', 'gray');
		$("#m_salary").css('border-color', 'gray');
		$("#m_share").css('border-color', 'gray');
		$("#m_debts").css('border-color', 'gray');
		$("#ypurchased").css('border-color', 'gray');
		$("#homeprice").css('border-color', 'gray');
		$("#amountrent").css('border-color', 'gray');
	}
  function setReviewDisplayStep4(){

    $('#F_Status').html($("input[name='flivingradio']:checked").val());
    $('#rev_f_name').html($('#f_name').val());
    $('#rev_f_address').html($('#f_address').val());
    $('#rev_f_occup').html($('#f_occupation').val());
    $('#rev_f_educ').html($('#f_education').val());
    $('#rev_f_annual').html($('#f_salary').val());
    $('#rev_f_share').html($('#f_share').val());
    $('#rev_f_debt').html($('#f_debts').val());
    $('#M_Status').html($("input[name='mlivingradio']:checked").val());
    $('#rev_m_name').html($('#m_name').val());
    $('#rev_m_address').html($('#m_address').val());
    $('#rev_m_occup').html($('#m_occupation').val());
    $('#rev_m_educ').html($('#m_education').val());
    $('#rev_m_annual').html($('#m_salary').val());
    $('#rev_m_share').html($('#m_share').val());
    $('#rev_m_debt').html($('#m_debts').val());
    $('#Home').html($("input[name='homeradio']:checked").val());
    $('#YearPurchased').html($('#ypurchased').val());
    $('#Pricehome').html($('#homeprice').val());
    $('#Rentedprice').html($('#amountrent').val());
    }
    $(document).on('click', '#btnParent', function () {	 
		checkParentData();
	});

  $(document).on('click', '#btnAddRow', function () {	 
		addChildRow();
	});

	$(document).on('click', '#btnRemove', function () {	 
		$(this).closest('tr').remove(); 
	});
  
	function addChildRow(){
		var col="";
		col+='<tr>';
		col+='<td><input type="text" class="form-control form-control-sm gettxtvalchild"  name="childname[]" maxlength="50" ></td>';
		col+='<td width="10%"><input type="number"  class="form-control form-control-sm gettxtvalchild" name="childage[]" maxlength="5" ></td>';
		col+='<td><input type="text"    class="form-control form-control-sm gettxtvalchild" name="childcourseyr[]" maxlength="50" ></td>';
		col+='<td><input type="text"   class="form-control form-control-sm gettxtvalchild" id="childrow" name="childoccupation[]" maxlength="30" ></td>';
		col+='<td><a href="#" id="btnRemove" class="btn btn-danger btn-xs"> <i class="fas fa-times"></i></td>';
		col+='</tr>';
		$("#dataTable tbody").append(col);

	
	}
  $(document).on('click', '#btnChildren', function () {	 
		checkChildrenData();
	});
  function checkChildrenData(){
			var error = false;
		 
			var childnames = document.getElementsByName('childname[]');
			var childage = document.getElementsByName('childage[]');
			var childcourseyr = document.getElementsByName('childcourseyr[]');
			var childoccupation = document.getElementsByName('childoccupation[]');
			if(checkChildAge(childage)) error = true;
			 
			if(checkChildData(childnames,'name')) error = true;
			if(checkChildData(childage,'age')) error = true;
			
			if(checkChildData(childcourseyr,'course/year')) error = true;
			if(checkChildData(childoccupation,'occupation')) error = true;
			
			if(!error){
			//	alert("no error");
			setReviewDisplayStep5();
			stepper.to(6);
			//saveChildrenData();
		//	submitAllData();
			//$('#confirmationmodal').modal('show');



			
			}
			 
			 


	}
	
	function checkChildData(arrays,title){
		for (var i = 0; i <arrays.length; i++) {
			var array=arrays[i];
			//alert("childname["+i+"].value="+childname.value);
			if(array.value==''){
			showAlert('error','Empty Fields','Please enter the '+title+' of child '+ (i+1) +' ! ');
			return true;
				}
			 	

			}
		return false;
	}
	function checkChildAge(arrays){
		for (var i = 0; i <arrays.length; i++) {
			var array=arrays[i];
				//age
		 	 
			if(array.value<=0){
			showAlert('error','Invalid Age','Please enter a valid age of child '+ (i+1) +' ! ');
			return true;
			}		

			}
		return false;
	}
	 function checkChildData(arrays,title){
		for (var i = 0; i <arrays.length; i++) {
			var array=arrays[i];
			//alert("childname["+i+"].value="+childname.value);
			if(array.value==''){
			showAlert('error','Empty Fields','Please enter the '+title+' of child '+ (i+1) +' ! ');
			return true;
				}	

			}
		return false;
	}
  function setReviewDisplayStep5(){
		var childnames = document.getElementsByName('childname[]');
		var childages = document.getElementsByName('childage[]');
		var childcourseyrs = document.getElementsByName('childcourseyr[]');
		var childoccupations = document.getElementsByName('childoccupation[]');
		var col ="";
		for (var i = 0; i <childnames.length; i++) {
			var childname=childnames[i];
			var childage=childages[i];
			var childcourseyr=childcourseyrs[i];
			var childoccupation=childoccupations[i];
			col+='<tr>';
			col+='<td>'+childname.value+'</td>';
			col+='<td>'+childage.value+'</td>';
			col+='<td>'+childcourseyr.value+'</td>';
			col+='<td>'+childoccupation.value+'</td>';
			col+='</tr>';

			}
			$("#reviewtbl tbody").html(col);

	}
  $(document).on('click', '#btnsubmitreq', function () {
    
    
      var certofresidency_rqrd = $("#certofresidency_rqrd").text();
      var certofindigency_rqrd = $("#certofindigency_rqrd").text();
      var certofmoral_rqrd = $("#certofmoral_rqrd").text();
      var certoftaxparents_rqrd = $("#certoftaxparents_rqrd").text();
      var certofaccreditation_rqrd = $("#certofaccreditation_rqrd").text();
      var salnofparents_rqrd = $("#salnofparents_rqrd").text();
      
      var familydatasheet_rqrd = $("#familydatasheet_rqrd ").text();
      var medcert_rqrd = $("#medcert_rqrd").text();
      var certoflawschool_rqrd = $("#certoflawschool_rqrd").text();
      var swornstatement_rqrd = $("#swornstatement_rqrd").text();
      var philsatresult_rqrd = $("#philsatresult_rqrd").text();
      var birthcert_rqrd = $("#birthcert_rqrd").text();
      var certofconfirmation_rqrd = $("#certofconfirmation_rqrd").text();
      var recommendation_rqrd = $("#recommendation_rqrd").text();
      var proofofenrollment_rqrd = $("#proofofenrollment_rqrd").text();
      var certofadmission_rqrd = $("#certofadmission_rqrd").text();
      var certofgwa_rqrd = $("#certofgwa_rqrd").text();
    

      var certofresidency_length = (certofresidency_rqrd!="")?$('#certofresidency').get(0).files.length:0;
      var certofindigency_length = (certofindigency_rqrd!="")?$('#certofindigency').get(0).files.length:0;
      var certofmoral_length = (certofmoral_rqrd!="")?$('#certofmoral').get(0).files.length:0;
      var certoftaxparents_length = (certoftaxparents_rqrd!="")?$('#certoftaxparents').get(0).files.length:0;
      var certofaccreditation_length = (certofaccreditation_rqrd!="")?$('#certofaccreditation').get(0).files.length:0;
      var salnofparents_length = (salnofparents_rqrd!="")?$('#salnofparents').get(0).files.length:0;
      
      var familydatasheet_length = (familydatasheet_rqrd!="")?$('#familydatasheet').get(0).files.length:0;
      var medcert_length = (medcert_rqrd!="")?$('#medcert').get(0).files.length:0;
      var certoflawschool_length = (certoflawschool_rqrd!="")?$('#certoflawschool').get(0).files.length:0;
      var swornstatement_length = (swornstatement_rqrd!="")?$('#swornstatement').get(0).files.length:0;
      var philsatresult_length = (philsatresult_rqrd!="")?$('#philsatresult').get(0).files.length:0;
      var birthcert_length = (birthcert_rqrd!="")?$('#birthcert').get(0).files.length:0;
      var certofconfirmation_length = (certofconfirmation_rqrd!="")?$('#certofconfirmation').get(0).files.length:0;
      var recommendation_length = (recommendation_rqrd!="")?$('#recommendation').get(0).files.length:0;
      var proofofenrollment_length = (proofofenrollment_rqrd!="")?$('#proofofenrollment').get(0).files.length:0;
      var certofadmission_length = (certofadmission_rqrd!="")?$('#certofadmission').get(0).files.length:0;
      var certofgwa_length = (certofgwa_rqrd!="")?$('#certofgwa').get(0).files.length:0;


      if(certofresidency_length === 0 && certofresidency_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofresidency_rqrd);
        return; 
      }
      if(certofindigency_length === 0 && certofindigency_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofindigency_rqrd);
        return; 
      }
      if(certofmoral_length === 0 && certofmoral_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofmoral_rqrd);
        return; 
      }
      if(certoftaxparents_length === 0 && certoftaxparents_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certoftaxparents_rqrd);
        return; 
      }
      if(certofaccreditation_length === 0 && certofaccreditation_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofaccreditation_rqrd);
        return; 
      }
      if(salnofparents_length === 0 && salnofparents_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+salnofparents_rqrd);
        return; 
      }

      if(familydatasheet_length === 0 && familydatasheet_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+familydatasheet_rqrd);
        return; 
      }
    

      if(medcert_length === 0 && medcert_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+medcert_rqrd);
        return; 
      }
    

      if(certoflawschool_length === 0 && certoflawschool_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certoflawschool_rqrd);
        return; 
      }
    

      if(swornstatement_length === 0 && swornstatement_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+swornstatement_rqrd);
        return; 
      }
    

      if(philsatresult_length === 0 && philsatresult_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+philsatresult_rqrd);
        return; 
      }
    

      if(birthcert_length === 0 && birthcert_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+birthcert_rqrd);
        return; 
      }
    

      if(certofconfirmation_length === 0 && certofconfirmation_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofconfirmation_rqrd);
        return; 
      }
    

      if(recommendation_length === 0 && recommendation_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+recommendation_rqrd);
        return; 
      }
    

      if(proofofenrollment_length === 0 && proofofenrollment_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+proofofenrollment_rqrd);
        return; 
      }
    

      if(certofadmission_length === 0 && certofadmission_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofadmission_rqrd);
        return; 
      }
      if(certofgwa_length === 0 && certofgwa_rqrd!="" ){
        showAlert('error','No File Upload','Please upload your '+certofgwa_rqrd);
        return; 
      }
    
      confirmdialog("question",
      "Are you sure you want to submit this application?",
      "I/We declare that the information reported herein is true, correct and complete. I/We understand that false information or failure to provide document may result in denial or discontinuation of aid.",
      "submit" );
    
    });


  function confirmdialog(icon, title, text, type ){
    Swal.fire({
    title: title,
    html: '<i class="fa fa-info-circle text-primary mr-1"></i>'+text,
    icon: icon,
    showCancelButton: true,
    confirmButtonText: '<i class="fa fa-paper-plane mr-1"></i> Submit',
    }).then((result) => {
    if (result.isConfirmed) {
        if(type == "submit") uploadGradeValues();  
      
    }
    });
  }

  function uploadGradeValues(){

  var pic = $('#applicantpict')[0].files[0];
  var file = $('#applicantgrade')[0].files[0];


  var form_id = <?php echo $scholarship->id; ?>;
  var fdata = new FormData();
  fdata.append('pic',pic);
  fdata.append('file',file);
  fdata.append('form_id', form_id);
  ajaxFileUpload(fdata);


  }
  var ajaxFileUpload = function (data) {
  var xhr = new XMLHttpRequest();
  xhr.open("POST", "admin/php_operation/upload_files.php", true);
  xhr.upload.addEventListener("progress", progressHandler, false);
  xhr.addEventListener("load", completeHandler, false);
  xhr.addEventListener("error", errorHandler, false);
  xhr.addEventListener("abort", abortHandler, false);
  xhr.send(data);
  };	
  function progressHandler(event) {
  var percent = (event.loaded / event.total) * 100;
   $('#statusResponse').text(Math.round(percent) + "% uploaded... please wait");

  }
  function completeHandler(event) {

  var response = event.target.responseText;
  var responseArray = JSON.parse(response); 
  console.log(JSON.stringify(responseArray));
  //$('#statusResponse').text(JSON.stringify(responseArray) + " obj: "+ responseArray);

  var status = responseArray[0].status;
  var error = responseArray[0].error;
  var newcardname = responseArray[0].newcardname;
  var newimagename = responseArray[0].newimagename;

  if(status=="success"){
   submitAllData(newcardname,newimagename);
  }else{
  showAlert('error','Error',error);
  }
 
  } 

  function errorHandler(event) {

    showAlert('error','Error','Upload Failed. There is a problem with your file or connection. Please try again.');
  }

  function abortHandler(event) {
    
    showAlert('error','Error','Upload Aborted due to connectivity issue. Please try again.');
  }
  function showLoading(title){
  //sweet modal success
  let timerInterval
  Swal.fire({
  allowEscapeKey: false,
  allowOutsideClick: false,
  title: title,
  html: 'You will be redirected shortly ',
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


	function submitAllData(newcardname,newimagename){
		//showLoading('Saving  your application request . Please wait...');
    //step 2
    var avg = $("#genverage").val();
    var lastname = $("#lastname").val();
    var firstname = $("#firstname").val();
    var middlename = $("#middlename").val();
    var extension = $("#extension").val();
    var birtdate = $("#birtdate").val();
    var txtAge = $("#txtAge").val();
    var placebirth = $("#placebirth").val();
    var sex =  $("input[type='radio'][name='sex']:checked").val();
    var status = $("input[type='radio'][name='status']:checked").val();
    var addressid = $("#addressid").val();
    var district = $("#district").val();
    var barangay = $("#barangay").val();
    var religionid = $("#religionid").val();
    var mobileno = $("#mobileno").val();
    var telephoneno = $("#telephoneno").val();
    var indiradio = $("input[type='radio'][name='indiradio']:checked").val();
    var tribu = $("#tribu").val();
    var diffabledradio = $("input[type='radio'][name='diffabledradio']:checked").val();
    var pungkol = $("#pungkol").val();
    var schoolnames = $("#schoolnames").val();
    var course = $("#course").val();
    var empedradio =$("input[type='radio'][name='empedradio']:checked").val();
    var emp = $("#emp").val();
    var stu_income = $("#stu_income").val();
    var nationalid = $("#nationalid").val();
    var scholaradio = $("input[type='radio'][name='scholaradio']:checked").val();
    var det = $("#det").val();

    //step 3
    var elemschool = $("#elemschool").val();
    var elemdeg = $("#elemdeg").val();
    var elemfrom = $("#elemfrom").val();
    var elemto = $("#elemto").val();
    var elemacad = $("#elemacad").val();
    var secondschool = $("#secondschool").val();
    var seconddeg = $("#seconddeg").val();
    var secondfrom = $("#secondfrom").val();
    var secondto = $("#secondto").val();
    var secondacad = $("#secondacad").val();
    var vocschool = $("#vocschool").val();
    var vocdeg = $("#vocdeg").val();
    var vocfrom = $("#vocfrom").val();
    var vocto = $("#vocto").val();
    var vocacad = $("#vocacad").val();

    //step 4
    var flivingradio =  $("input[type='radio'][name='flivingradio']:checked").val();
    var f_name = $("#f_name").val();
    var f_address = $("#f_address").val();
    var f_occupation = $("#f_occupation").val();
    var f_education = $("#f_education").val();
    var f_salary = $("#f_salary").val();
    var f_share = $("#f_share").val();
    var f_debts = $("#f_debts").val();

    var mlivingradio =  $("input[type='radio'][name='mlivingradio']:checked").val();
    var m_name = $("#m_name").val();
    var m_address = $("#m_address").val();
    var m_occupation = $("#m_occupation").val();
    var m_education = $("#m_education").val();
    var m_salary = $("#m_salary").val();
    var m_share = $("#m_share").val();
    var m_debts = $("#m_debts").val();

    var homeradio =  $("input[type='radio'][name='homeradio']:checked").val();
    var ypurchased = $("#ypurchased").val();
    var homeprice = $("#homeprice").val();
    var amountrent = $("#amountrent").val(); 

    //step 5
    var childnames = document.getElementsByName('childname[]');
		var childages = document.getElementsByName('childage[]');
		var childcourseyrs = document.getElementsByName('childcourseyr[]');
		var childoccupations = document.getElementsByName('childoccupation[]');
		
		var arraynames = [];
		var arrayages = [];
		var arraycourseyrs = [];
		var arrayoccupations = [];

		for (var i = 0; i <childnames.length; i++) {
			var childname=childnames[i];
			var childage=childages[i];
			var childcourseyr=childcourseyrs[i];
			var childoccupation=childoccupations[i];
			 
			arraynames.push(childname.value);
			arrayages.push(childage.value);
			arraycourseyrs.push(childcourseyr.value);
			arrayoccupations.push(childoccupation.value);

			}
 

    var form_id = <?php echo $scholarship->id; ?>;
		//set as object
		var values = {
		"avg": avg,
		"form_id": form_id,
		"newcardname": newcardname,
		"newimagename": newimagename,
		"lastname": lastname,
		"firstname": firstname,
		"middlename": middlename,
		"extension": extension,
		"birtdate": birtdate,
		"txtAge": txtAge,
		"placebirth": placebirth,
		"sex": sex,
		"status": status,
		"addressid": addressid,
		"district": district,
		"barangay": barangay,
		"religionid": religionid,
		"mobileno": mobileno,
		"telephoneno": telephoneno,
		"indiradio": indiradio,
		"tribu": tribu,
		"diffabledradio": diffabledradio,
		"pungkol": pungkol,
		"schoolnames": schoolnames,
		"course": course,
		"empedradio": empedradio,
		"emp": emp,
		"stu_income": stu_income,
		"nationalid": nationalid,
		"scholaradio": scholaradio,
		"det": det,
        "elemschool": elemschool,
		"elemdeg": elemdeg,
		"elemfrom": elemfrom,
		"elemto": elemto,
		"elemacad": elemacad,
		"secondschool": secondschool,
		"seconddeg": seconddeg,
		"secondfrom": secondfrom,
		"secondto": secondto,
		"secondacad": secondacad,
		"vocschool": vocschool,
		"vocdeg": vocdeg,
		"vocfrom": vocfrom,
		"vocto": vocto,
		"vocacad": vocacad,
        "flivingradio": flivingradio,
		"f_name": f_name,
		"f_address": f_address,
		"f_occupation": f_occupation,
		"f_education": f_education,
		"f_salary": f_salary,
		"f_share": f_share,
		"f_debts": f_debts,
		"mlivingradio": mlivingradio,
		"m_name": m_name,
		"m_address": m_address,
		"m_occupation": m_occupation,
		"m_education": m_education,
		"m_salary": m_salary,
		"m_share": m_share,
		"m_debts": m_debts,
		"homeradio": homeradio,
		"ypurchased": ypurchased,
		"homeprice": homeprice,
		"amountrent": amountrent,
        "childnames": arraynames,
		"childages": arrayages,
		"childcourseyrs": arraycourseyrs,
		"childoccupations": arrayoccupations
		}
		console.log(JSON.stringify(values));
		//alert("adding");
		$.ajax({
		type: "POST",
		url: "admin/php_operation/form_insert.php",
		data: values,
		dataType: 'JSON',
		success: function(response){
		 
		var status = response[0].status;
		var error = response[0].error;
		//alert(response);
		if(status=="success") {
			
		 uploadRequirements();
		  
		} 
		else{
			showAlert('error','Error',error);
		}  
	    
		  
			  
				  
			 
		}


		}); 

     }

    function uploadRequirements(){

  var certofresidency_rqrd = $("#certofresidency_rqrd").text();
  var certofindigency_rqrd = $("#certofindigency_rqrd").text();
  var certofmoral_rqrd = $("#certofmoral_rqrd").text();
  var certoftaxparents_rqrd = $("#certoftaxparents_rqrd").text();
  var certofaccreditation_rqrd = $("#certofaccreditation_rqrd").text();
  var salnofparents_rqrd = $("#salnofparents_rqrd").text();

  var familydatasheet_rqrd = $("#familydatasheet_rqrd").text();
  var medcert_rqrd = $("#medcert_rqrd").text();
  var certoflawschool_rqrd = $("#certoflawschool_rqrd").text();
  var swornstatement_rqrd = $("#swornstatement_rqrd").text();
  var philsatresult_rqrd = $("#philsatresult_rqrd").text();
  var birthcert_rqrd = $("#birthcert_rqrd").text();
  var certofconfirmation_rqrd = $("#certofconfirmation_rqrd").text();
  var recommendation_rqrd = $("#recommendation_rqrd").text();
  var proofofenrollment_rqrd = $("#proofofenrollment_rqrd").text();
  var certofadmission_rqrd = $("#certofadmission_rqrd").text();
  var certofgwa_rqrd = $("#certofgwa_rqrd").text();

  if(certofresidency_rqrd!="") var certofresidency = $('#certofresidency')[0].files[0];
  if(certofindigency_rqrd!="") var certofindigency = $('#certofindigency')[0].files[0];
  if(certofmoral_rqrd!="") var certofmoral = $('#certofmoral')[0].files[0];
  if(certoftaxparents_rqrd!="") var certoftaxparents = $('#certoftaxparents')[0].files[0];
  if(certofaccreditation_rqrd!="") var certofaccreditation = $('#certofaccreditation')[0].files[0];
  if(salnofparents_rqrd!="") var salnofparents = $('#salnofparents')[0].files[0];

  if(familydatasheet_rqrd!="") var familydatasheet = $('#familydatasheet')[0].files[0];
  if(medcert_rqrd!="") var medcert = $('#medcert')[0].files[0];
  if(certoflawschool_rqrd!="") var certoflawschool = $('#certoflawschool')[0].files[0];
  if(swornstatement_rqrd!="") var swornstatement = $('#swornstatement')[0].files[0];
  if(philsatresult_rqrd!="") var philsatresult = $('#philsatresult')[0].files[0];
  if(birthcert_rqrd!="") var birthcert = $('#birthcert')[0].files[0];
  if(certofconfirmation_rqrd!="") var certofconfirmation = $('#certofconfirmation')[0].files[0];
  if(recommendation_rqrd!="") var recommendation = $('#recommendation')[0].files[0];
  if(proofofenrollment_rqrd!="") var proofofenrollment = $('#proofofenrollment')[0].files[0];
  if(certofadmission_rqrd!="") var certofadmission = $('#certofadmission')[0].files[0];
  if(certofgwa_rqrd!="") var certofgwa = $('#certofgwa')[0].files[0];

  var form_id = <?php echo $scholarship->id; ?>;
  var fdata = new FormData();
  if(certofresidency_rqrd!="")fdata.append('certofresidency',certofresidency);
  if(certofindigency_rqrd!="")fdata.append('certofindigency',certofindigency);
  if(certofmoral_rqrd!="")fdata.append('certofmoral',certofmoral);
  if(certoftaxparents_rqrd!="")fdata.append('certoftaxparents',certoftaxparents);
  if(certofaccreditation_rqrd!="")fdata.append('certofaccreditation',certofaccreditation);
  if(salnofparents_rqrd!="")fdata.append('salnofparents',salnofparents);


  if(familydatasheet_rqrd!="")fdata.append('familydatasheet',familydatasheet);
  if(medcert_rqrd!="")fdata.append('medcert',medcert);
  if(certoflawschool_rqrd!="")fdata.append('certoflawschool',certoflawschool);
  if(swornstatement_rqrd!="")fdata.append('swornstatement',swornstatement);
  if(philsatresult_rqrd!="")fdata.append('philsatresult',philsatresult);
  if(birthcert_rqrd!="") fdata.append('birthcert',birthcert);
  if(certofconfirmation_rqrd!="") fdata.append('certofconfirmation',certofconfirmation);
  if(recommendation_rqrd!="")fdata.append('recommendation',recommendation);
  if(proofofenrollment_rqrd!="") fdata.append('proofofenrollment',proofofenrollment);
  if(certofadmission_rqrd!="") fdata.append('certofadmission',certofadmission);
  if(certofgwa_rqrd!="") fdata.append('certofgwa',certofgwa);

  fdata.append('form_id', form_id);
  console.log(fdata);

  ajaxFileUpload_req(fdata);


  //console.log("hello");

  }

  var ajaxFileUpload_req= function (data) {
  var xhr = new XMLHttpRequest();
  xhr.open("POST", "admin/php_operation/upload_files_req.php", true);
  xhr.upload.addEventListener("progress", progressHandler, false);
  xhr.addEventListener("load", completeHandler_req, false);
  xhr.addEventListener("error", errorHandler_req, false);
  xhr.addEventListener("abort", abortHandler_req, false);
  xhr.send(data);
  };	
  function progressHandler_req(event) {
  //  $('#loaded_n_total').text("Uploaded " + event.loaded + " bytes of " + event.total);
  var percent = (event.loaded / event.total) * 100;
  //    var progressbar = document.getElementById("progressbarid");
  //    progressbar .style.width = Math.round(percent) + "%";
  $('#statusResponse').text(Math.round(percent) + "% uploaded... please wait");
  showLoading('Uploading your requirements to server . Please wait...');

  }
  function completeHandler_req(event) {

  var response = event.target.responseText;
  var responseArray = JSON.parse(response); 
  console.log(JSON.stringify(responseArray));
  $('#statusResponse').text(JSON.stringify(responseArray) + " obj: " +responseArray );

  var status = responseArray[0].status;
  var error = responseArray[0].error;
  $('#submitbtn').prop('disabled',false);
  if(status=="success"){

  showAlert('success','Success','Application Request Sent!');
  

  }else{
  showAlert('error','Error',error);
  }

  }

  function errorHandler_req(event) {

  showAlert('error','Error','Upload Failed. There is a problem with your file or connection. Please try again.');
  }

  function abortHandler_req(event) {

  showAlert('error','Error','Upload Aborted due to connectivity issue. Please try again.');
  }



  function checkDocSel(file,file_,source){
	if (isPdf(file.val())) {
		//	document.getElementById('imagepreview').src =('images/profile_pic/no_preview.png');
		console.log('it is a pdf');
		showPdfPreviewReq(file_,"#pdfViewereq");
		document.getElementById('imagepreview').style.display = 'none';
		document.getElementById('pdfViewereq').style.display = 'block';
		}else{
		document.getElementById('imagepreview').style.display = 'block';
		document.getElementById('pdfViewereq').style.display = 'none';
		$('#imagepreview').attr('src', source);
		console.log('it is an image');
		} 
	   
	    $('#previewImgmodal').modal('show'); 
}
$(document).on('click', '#btnprevcertres', function () {
		var file_= $('#certofresidency')[0].files[0];
		var source = window.URL.createObjectURL(file_);
		var file = $('#certofresidency');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertofind', function () {
		var file_ = $('#certofindigency')[0].files[0];
		var source = window.URL.createObjectURL(file_);
		var file = $('#certofindigency');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertofmoral', function () {
		var file_ = $('#certofmoral')[0].files[0];
		var source = window.URL.createObjectURL(file_);
		var file = $('#certofmoral');
		checkDocSel(file,file_,source); 
	});
	$(document).on('click', '#btnprevcertoftax', function () {
		var file_ = $('#certoftaxparents')[0].files[0];
		var source = window.URL.createObjectURL(file_);
		var file = $('#certoftaxparents');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertofaccr', function () {
		var file_ = $('#certofaccreditation')[0].files[0];
		var source = window.URL.createObjectURL(file_);
		var file = $('#certofaccreditation');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevsaln', function () {
		var file_ = $('#salnofparents')[0].files[0];
		var source = window.URL.createObjectURL(file_);
		var file = $('#salnofparents');
		checkDocSel(file,file_,source);
	});
	
	$(document).on('click', '#btnprevfamilydatasheet', function () {
	var file_ = $('#familydatasheet')[0].files[0];
	var source = window.URL.createObjectURL(file_);
		var file = $('#familydatasheet');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevmedcert', function () {
	var file_ = $('#medcert')[0].files[0];
	var source = window.URL.createObjectURL(file_);
		var file = $('#medcert');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertoflawschool', function () {
	var file_ = $('#certoflawschool')[0].files[0];
	var source = window.URL.createObjectURL(file_);
		var file = $('#certoflawschool');
		checkDocSel(file,file_,source); 
	});
	$(document).on('click', '#btnprevswornstatement', function () {
	var file_ = $('#swornstatement')[0].files[0];
	var source = window.URL.createObjectURL(file_);
		var file = $('#swornstatement');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevphilsatresult', function () {
	var file_ = $('#philsatresult')[0].files[0];
	var source = window.URL.createObjectURL(file_);
		var file = $('#philsatresult');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevbirthcert', function () {
		var file_ = $('#birthcert')[0].files[0];
		var source = window.URL.createObjectURL(file_);
	   		var file = $('#birthcert');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertofconfirmation', function () {
		var file_ = $('#certofconfirmation')[0].files[0];
		var source = window.URL.createObjectURL(file_);
	  		var file = $('#certofconfirmation');
		checkDocSel(file,file_,source);
	});
		$(document).on('click', '#btnprevrecommendation', function () {
		var file_ = $('#recommendation')[0].files[0];
		var source = window.URL.createObjectURL(file_);
	   		var file = $('#recommendation');
		checkDocSel(file,file_,source);
	});
		$(document).on('click', '#btnprevproofofenrollment', function () {
		var file_ = $('#proofofenrollment')[0].files[0];
		var source = window.URL.createObjectURL(file_);
			var file = $('#proofofenrollment');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertofadmission', function () {
		var file_ = $('#certofadmission')[0].files[0];
		var source = window.URL.createObjectURL(file_);
			var file = $('#certofadmission');
		checkDocSel(file,file_,source);
	});
	$(document).on('click', '#btnprevcertofgwa', function () {
		var file_ = $('#certofgwa')[0].files[0];
		var source = window.URL.createObjectURL(file_);
			var file = $('#certofgwa');
		checkDocSel(file,file_,source);
	});
</script>
</body>
</html>
