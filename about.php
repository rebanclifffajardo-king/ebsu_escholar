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
      <div class="container-fluid">
        <div class="row">
        <div class="col-lg-4">
        
        <div class="card">
        <div class="card-header bg-custom text-white">
            <h4 class="card-title">Our Vision, Mission, Goals and Objectives</h4>
          </div>
          <div class="card-body" id="divAbout">
              <div class="post text-justify">
                <p>
                A Scholarship Program that continues to strive in making quality education accessible to the under-priviledged but deserving students, thereby providing them an equal opportunity to have a career of their own with the end view of alleviating the economic status of their respective families and subsequently bring about progress and prosperity in our society.
                <br/>
                We commit to transform our vision into reality by providing educational/financial assistance to the under-priviledged but deserving students of Davao City in pursuit of a better, higher and quality education. </p>
                
                </p>
              </div>
               
              
          </div>
        </div><!-- /.card -->
      </div>
      <!-- /.col-md-6 -->
      <div class="col-lg-8">
        <div class="card">
          <div class="container mt-3">
          <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="custom-content-below-about-tab" data-toggle="pill" href="#custom-content-below-about" role="tab" aria-controls="custom-content-below-about" aria-selected="true"><i class="fas fa-info-circle mr-1"></i> About EBSU</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="custom-content-below-whoweare-tab" data-toggle="pill" href="#custom-content-below-whoweare" role="tab" aria-controls="custom-content-below-whoweare" aria-selected="false"><i class="fas fa-users mr-1"></i> Who We Are</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="custom-content-below-whowedo-tab" data-toggle="pill" href="#custom-content-below-whowedo" role="tab" aria-controls="custom-content-below-whowedo" aria-selected="false"><i class="fas fa-hands-helping mr-1"></i> Who We Do</a>
                </li> 
              
          </ul>
              <div class="tab-content m-4" id="custom-content-below-tabContent">
                <div class="tab-pane fade show active text-justify" id="custom-content-below-about" role="tabpanel" aria-labelledby="custom-content-below-about-tab">
                 
                <center><h2><b>EDUCATIONAL BENEFIT SYSTEM UNIT (EBSU)</b></h2></center>
                  <br>
                  <p>&emsp;The Scholarship Program of the City Government of Davao was instituted in 2008, through Executive Order No. 17 series of 2008 title “An Order Instituting a Scholarship on Tertiary Education Program (STEP) and prescribing the guidelines, criteria and requirements in its implementation” signed by then City Mayor now President Rodrigo R. Duterte.</p>
                  <p>&emsp;The program has expanded and has further strengthened through Executive Order No. 19, series of 2011 signed by now Mayor Sara Z. Duterte. In the same year, Executive Order No. 27, series of 2011 created the Educational Benefit System Unit (EBSU) with the purpose of consolidating all programs of the City Government relative to the provision of educational assistance.</p>
                  <p>&emsp;In 2014, Executive Order No. 7 title “An Order Strengthening the Educational Assistance Program of the City Government of Davao”, was also enacted.</p> 
                  <p>&emsp;The Educational Benefit System Unit (EBSU) is tasked to handle the existing educational assistance programs of the City Government that includes the following:</p>
                  <p>
                    <ol>
                      <li>Scholarship on Tertiary Education Program (STEP),</li>
                      <li>Scholarship on Tertiary Education Program – Financial Assistance (STEP-FA);</li>
                      <li>Special Educational Assistance Program (SEAP);</li>
                      <li>Financial Assistance Program for Lumads students,</li>
                      <li>Medical and Law Educational Assistance Program;</li>
                      <li>Technical and Vocational Skills Training Program; and</li>
                      <li>Other Educational Assistance Program, such as:</li>
                      <ol type="a">
                        <li>Educational Assistance for persons with disability or person with special needs; and</li>
                        <li>Educational assistance for the 2003 twin bombing victims and their beneficiaries;</li>
                        <li>Educational assistance for the 2016 Roxas night market bombing victims and dependent.</li>
                      </ol>
                    </ol>
                
                    </p>
                
                  <p>&emsp;Last April 3, 2017, Mayor Sara Z. Duterte signed Executive Order No.11, Series of 2017, expanding the coverage of the Medical and Law Assistance Program to include not only those from the members of the indigenous peoples of Davao City but also those who may want to avail of and qualify under the program.</p> 
                  <p>&emsp;Again, in May 3, 2017, Mayor Sara Z. Duterte, signed Executive Order No. 23, Series of 2017, titled “An Order Creating the Special Educational Assistance Program of the City Government of Davao”. This educational assistance provides a maximum amount of Ten Thousand Pesos (Php 10,000.00) per school year and as long as the grantee has no failing grades, Incomplete (“INC”), or No Grade (“NG”), or unofficially dropped subjects in a given term in order to qualify for the program.</p>
                </div>
                <div class="tab-pane fade" id="custom-content-below-whoweare" role="tabpanel" aria-labelledby="custom-content-below-whoweare-tab">
                <center>
              <h2><b>WHO WE ARE</b></h2><br>
              <b >HON. SEBASTIAN Z. DUTERTE</b>
              <p style="font-size: 15px;">City Mayor</p>
          
              <b >VINCE JUL O. MALICAY</b>
              <p style="font-size: 15px;">Chief of Staff<br>
              Office of the City Mayor</p>

              <b >ATTY. JONAH MARGARETTE F. PRESTO</b>
              <p style="font-size: 15px;">Vice Chief of Staff<br>
              Office of the City Mayor</p>
              
              <b >EMILIO D. DOMINGO, JR.</b>
              <p style="font-size: 15px;">Technical Adviser for Special Concerns<br>
              In charge – Law and Medical Educational Assistance Program</p>
              
              <b >LYNNERIE FAITH T. GALOPE</b>
              <p style="font-size: 15px;">Program Assistant <br/>
              In charge – Technical/Vocational Skills Training Program<br>
              Financial Assistance Program for Lumad</p>
              
              <b >CHARLES NIÑO L. POLIQUIT</b>
              <p style="font-size: 15px;">Program Assistant<br>
              In charge – Scholarship on Tertiary Education Program</p>
              
              <b >ANNA JANE M. ESCOTON</b>
              <p style="font-size: 15px;">Information Technology Researcher<br>
              In charge – Scholarship on Tertiary Education Program</p>
              
              <b >JONALYN E. BALANDRA</b>
              <p style="font-size: 15px;">Record Custodian<br>
              In charge – Special Educational Assistance Program<br>
              Other Educational Assistance Program</p>
              
              <b >WARREN P. AMOR</b>
              <p style="font-size: 15px;">Information Technology Researcher<br>
              In charge – Special Educational Assistance Program<br>
              Other Educational Assistance Program</p>
              
              <b >CIPRIANO R. CAMILLION, JR.</b>
              <p style="font-size: 15px;">Driver/Messenger</p>
            </center>
               </div>
                <div class="tab-pane fade" id="custom-content-below-whowedo" role="tabpanel" aria-labelledby="custom-content-below-whowedo-tab">
                <div class="row">
              <div class="col-5 col-sm-3">
                <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
                  <a class="nav-link active" id="vert-tabs-step1-tab" data-toggle="pill" href="#vert-tabs-step1" role="tab" aria-controls="vert-tabs-step1" aria-selected="true">STEP 1</a>
                  <a class="nav-link" id="vert-tabs-step2-tab" data-toggle="pill" href="#vert-tabs-step2" role="tab" aria-controls="vert-tabs-step2" aria-selected="false">STEP 2</a>
                  <a class="nav-link" id="vert-tabs-step3-tab" data-toggle="pill" href="#vert-tabs-step3" role="tab" aria-controls="vert-tabs-step3" aria-selected="false">STEP 3</a>
                  <a class="nav-link" id="vert-tabs-step4-tab" data-toggle="pill" href="#vert-tabs-step4" role="tab" aria-controls="vert-tabs-step4" aria-selected="false">STEP 4</a>
                </div>
              </div>
              <div class="col-7 col-sm-9">
                <div class="tab-content" id="vert-tabs-tabContent">
                  <div class="tab-pane text-left fade show active" id="vert-tabs-step1" role="tabpanel" aria-labelledby="vert-tabs-step1-tab">
                  <div style="overflow: auto;">
                    <table class="table table-sm table-borderless" style="text-align: justify;">
                      <tbody>
                        <tr>
                      <td scope="col" width="100%" style="background-color:#4267b2;text-shadow:0.5px 0.5px 1px black;color: white;"><h2><b> STEP 1</b></h2></td>
                    </tr>
                      <tr>
                      <td scope="col" width="100%"> <h5><b>Submit initial requirement for Evaluation/Assessment</b></h5></td>
                    </tr>
                    <tr>
                      <td scope="row"> <h7><b>For STEP, STEPFA1 and STEPFA2 :</b></h7></td>
                    </tr>
                    <tr>
                      <td scope="row">a.  For incoming college freshmen – Form 138 or report card (Original copy);</td>
                    </tr>
                    <tr>
                      <td scope="row">b.  For college student – Transcript of records (Original copy).</td>
                    </tr>
                    <tr>
                      <td scope="row"> <h7><b>For MED and LAW :</b></h7></td>
                    </tr>
                    <tr>
                      <td scope="row">a.  Transcript of Records (Original copy);</td>
                    </tr>
                    <tr>
                      <td scope="row">b.  NMAT/PHILSAT result;</td>
                    </tr>
                    <tr>
                      <td scope="row">c.  Certification of General Weighted Average from school.</td>
                    </tr>
                    <tr>
                      <td scope="row"> <h7><b>For Technical and Vocational :</b></h7></td>
                    </tr>
                    <tr>
                      <td scope="row">a.  Form 138 or report card;</td>
                    </tr>
                    <tr>
                      <td scope="row">b.  Transcript of records or its equivalent.</td>
                    </tr>
                    <tr>
                      <td scope="row"> <h7><b>For Financial Assistance Program for Lumads :</b></h7></td>
                    </tr>
                    <tr>
                      <td scope="row">a.  For incoming college freshmen – Form 138 or report card (Original copy);</td>
                    </tr>
                    <tr>
                      <td scope="row">b.  For college student – Transcript of records (Original copy);</td>
                    </tr>
                    <tr>
                      <td scope="row">c.  Certificate of Confirmation from the NCIP.</td>
                    </tr>
                    </tbody>
                    </table><div style="height: 48%;"></div>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="vert-tabs-step2" role="tabpanel" aria-labelledby="vert-tabs-step2-tab">
                  <table class="table table-sm table-borderless" style="text-align: justify;">
                  <tbody>
                    <tr>
                  <td scope="col" width="100%" style="background-color:#4267b2;text-shadow:0.5px 0.5px 1px black;color: white;"><h2><b> STEP 2</b></h2></td>
                </tr>
                  <tr>
                  <td scope="col" width="100%"><h5><b>If qualified based on the submitted initial requirement;</b></h5></td>
                </tr>
                <tr><td scope="col" width="100%">
                  <ol type="a">
                  <li class="border-bottom">Provide application form to qualified applicants;<div style="height: 3px;"></div></li>
                  <li>Provide list of requirements to qualified applicants to be complied within Ten (10) working days.</li>
                </ol>
                  <ol style="list-style-type:square;">
                  <li>
                  <b>List of requirements for STEP, STEPFA1 and 2, Technical and Vocational and Financial Assistance for Lumads :</b></li><div style="height: 15px;"></div>
                  <ol>
                  <li class="border-bottom">Certificate of Residency issued by the Brgy. Capt. (Original copy)<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Certificate of Indigency or Eligibility issued by the City Social Services and Development Office. (Original copy)<div style="height: 5px;"></div></li>
                  <li class="border-bottom">Income Tax Returns of both parents, if both are working or Certificate of Tax Exemption from the BIR. (Photo copy)<div style="height: 5px;"></div></li>
                  <li class="border-bottom">Certificate of Good moral Character. (Photo copy)<div style="height: 5px;"></div></li>
                <strong><li class="border-bottom">For incoming college freshmen :</strong><div style="height: 5px;"></div>
                      a. Form 138 or Report card; (Photo copy)<div style="height: 5px;"></div></li>
                <strong><li class="border-bottom">For college students :</strong><div style="height: 5px;"></div>
                      a. Transcript of Record (Photo copy)<div style="height: 5px;"></div></li>
                <strong><li class="border-bottom">For ALS graduate :</strong><div style="height: 5px;"></div>
                      a. Alternative Learning System Accreditation & Equivalency Test<div style="height: 5px;"></div></li>
                  <li class="border-bottom">1 piece 2x2 I.D. picture.<div style="height: 5px;"></div></li>
                </ol>
                </ol>
                
                <ol style="list-style-type:square;">
                  <li><b>List of requirements for MED and LAW :</b></li><div style="height: 15px;"></div>
                  <ol>
                  <li class="border-bottom">Certificate of Residency issued by the Brgy. Capt. (Original copy);<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Certificate of Indigency or Eligibility issued by the City Social Services and Development Office. (Original copy);<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Income Tax Returns from the BIR of the applicants parents or legal guardian. (Photo copy);<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Certificate of Good moral Character. (Photo copy)<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Original Transcript of Records or certificate of Grades (or its equivalent for those entering the second year to fourth year levels);<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Certificate of Admission from the Davao City-based medical and law school;<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Medical Certificate issued by a government hospital;<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Statement of Assets and Liabilities of the applicant’s parent or legal guardian, where available;<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Family Data Sheet from the CSSDO;<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Certification from the medical or law school that the applicant has not availed of any other scholarship grant offered by or administered by the school;<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Sworn statement that the applicant has no parent or sibling who is already a grantee of any scholarship from the city government; and<div style="height: 3px;"></div></li>
                  <li class="border-bottom">Notarized contract between the City government of Davao and the grantee.<div style="height: 3px;"></div></li>
                </ol>
                </ol>
        
                </td></tr>
                </tbody>
                </table>
                   
                  </div>
                  <div class="tab-pane fade" id="vert-tabs-step3" role="tabpanel" aria-labelledby="vert-tabs-step3-tab">
                  <table class="table table-sm table-borderless">
                  <tbody>
                    <tr>
                  <td scope="col" width="100%" style="background-color:#4267b2;text-shadow:0.5px 0.5px 1px black;color: white;"><h2><b> STEP 3</b></h2></td>
                </tr>
                  <tr>
                  <td scope="col" width="100%"> <h5><b> After submission of all the requirements:</b></h5></td>
                </tr>
                <tr>
                  <td scope="row"> <h7><b>a.  Conduct interview for the following programs :</b></h7></td>
                </tr>
                <tr>
                  <td scope="row">1.  Scholarship on Tertiary Education Program (STEP);</td>
                </tr>
                <tr>
                  <td scope="row">2.  Law and Medical Educational Assistance Program;</td>
                </tr>
                <tr>
                  <td scope="row">3.  Other educational assistance program.</td>
                </tr>
                <tr>
                  <td scope="row"> <h7><b>b.  Conduct pre-qualifying exam for the following programs :</b></h7></td>
                </tr>
                <tr>
                  <td scope="row">1.  Financial Assistance Program for Lumads;</td>
                </tr>
                <tr>
                  <td scope="row">2.  Technical/Vocational Assistance Program.</td>
                </tr>
                  </tbody>
                  </table>
                  </div>
                  <div class="tab-pane fade" id="vert-tabs-step4" role="tabpanel" aria-labelledby="vert-tabs-step4-tab">
                  <table class="table table-sm table-borderless">
                  <tbody>
                  <tr>
                  <td scope="col" width="100%" style="background-color:#4267b2;text-shadow:0.5px 0.5px 1px black;color: white;"><h2><b> STEP 4</b></h2></td>
                </tr>
                <tr>
                  <td scope="row">1.  Released the names of qualified applicants.</td>
                </tr>
                <tr>
                  <td scope="row">2.  Conduct orientation.</td>
                </tr>
                <tr>
                  <td scope="row">3.  Prepare the Masterlist.</td>
                </tr>
                <tr>
                  <td scope="row">4.  Indorse the names of new scholars to their respective schools.</td>
                </tr>
                <tr>
                  <td scope="row">5.  Prepare vouchers for payment to schools.</td>
                </tr>
                          </tbody>
                        </table>
                  </div>
                </div>
              </div>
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
