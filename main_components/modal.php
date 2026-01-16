 
   <!-- Modal checkLogin -->
   <div id="modalCheckLogin" class="modal fade" data-backdrop="static">
   	<div class="modal-dialog modal-dialog-centered modal-sm">
   		<div class="modal-content">
   			<div class="modal-header text-center">
   				<h4 class="modal-title  w-100">User Login</h4>
        		</div>
   			<div class="modal-body text-center">
              <p>You must first be logged in to proceed!</p>     
              <a href="#" id="btnGoLogin" class="btn btn-success btn-sm">Login</a>  
   			</div>
   			<div class="modal-footer">
   				
   			</div>
   		</div>
   	</div>
   </div> 
 
   <!-- Modal login -->
   <div id="modalLogin" class="modal fade">
   	<div class="modal-dialog modal-dialog-centered modal-sm">
   		<div class="modal-content">
   			<div class="modal-header text-center">
   				<h4 class="modal-title  w-100">User Login</h4>
                   <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
   			</div>
   			<div class="modal-body">
               <div class="form-group">
                <input type="text" id="txtUsername"  class="form-control" placeholder="Enter Username">
              
                </div>
                <div class="form-group">
                <input type="password" id="txtPassword" class="form-control" placeholder="Enter Password">
               
                </div>
                
                <div class="social-auth-links text-center mb-3"> 
                        <a href="#" id="btnCheckLogin" class="btn btn-block bg-custom text-white">
                        LOGIN
                        </a>
                    
                </div>

                        <p class="mb-0">
                        Don't have an account? <a href="#" id="btnRegister" class="text-center"><u>Register here</u></a>
                        </p> 
                        <a href="institution.php"  class="text-success"><u>Login as Institution</u></a> 
   				
   			</div>
   			<div class="modal-footer">
   				  <a href="#" id="btnForgotPass" class="text-danger">Forgot Password?</a> 
   			</div>
   		</div>
   	</div>
   </div> 

   <!-- Modal forgot password -->
   <div id="modalForgotPass" class="modal fade">
   	<div class="modal-dialog modal-dialog-centered modal-sm">
   		<div class="modal-content">
   			<div class="modal-header text-center">
   				<h4 class="modal-title  w-100">Forgot Password</h4>
                   <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
   			</div>
   			<div class="modal-body"> 
               <div class="form-group">
                <label class="form-label">Enter your Registered Email Address</label>
                 
                    <input type="email" class="form-control" id="txtFEmail" placeholder="* Email Address">
                </div>
                <div class="social-auth-links text-center mb-3"> 
                        <a href="#" id="btnResetPassword" class="btn btn-block bg-custom text-white">
                        RESET PASSWORD
                        </a>
                    
                </div>
                <p>A Reset Password Instruction will be sent to your email.</p>
   			</div>
   			 
   		</div>
   	</div>
   </div> 
   <div class="modal fade" id="modalTerms"  tabindex="-1"  data-backdrop="static" >
  <div class="modal-dialog modal-lg" role="modal">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #4467b2">
        <h6 class="modal-title" style="color: white">Terms and Agreement</h6>
      </div>
      <div class="modal-body cstm_modal text-justify">
      	<p><b>Privacy and Policy</b><br>
        The EBSU-STEP scholarship programs operates this site. This page informs you of our policies regarding the collection, use and disclosure of Personal Information we receive from users of the Site. We use your Personal Information only for providing and improving the Site. By using the Site, you agree to the collection and use of information in accordance with this policy.</p>

		<p><b>Information Collection And Use</b><br>
		While using our Site, we may ask you to provide us with certain personally identifiable information that can be used to contact or identify you. Personally identifiable information may include, but is not limited to your name ("Personal Information").</p>

		<p><b>Security</b><br>
		The security of your Personal Information is important to us, but remember that no method of transmission over the Internet, or method of electronic storage, is 100% secure. While we strive to use commercially acceptable means to protect your Personal Information, we cannot guarantee its absolute security.
		<br>If you have any questions about this Agreement, please contact us.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success btn-md" id="btnagree" data-dismiss="modal" data-toggle="modal" data-target="#modalRegister" >I Agree</button>
        <button class="btn btn-danger btn-md" data-dismiss="modal" aria-hidden="true" onclick="notagree()">Cancel</button>
      </div>
    </div>
  </div>
</div>
 <!-- Modal register -->
 <div id="modalRegister" class="modal fade"  role="dialog" aria-labelledby="modalLabel" aria-hidden="true" style="overflow-y:scroll;">
   	<div class="modal-dialog modal-dialog-centered">
   		<div class="modal-content">
   			<div class="modal-header text-center"> 
   				<h4 class="modal-title w-100">Register Account</h4>
                   <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
   			</div>
   			<div class="modal-body">
              
                <div class="form-group">
                <label class="form-label">Full Name</label>
                 
                    <input type="text" class="form-control" id="txtFname_r" placeholder="* First Name">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" id="txtMname_r" placeholder="Middle Name">
                </div>
                <div class="row"> 
                    <div class="col-sm-9">
                        <div class="form-group">
                        <input type="text" class="form-control" id="txtLname_r" placeholder="* Last Name">
                    </div>         
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                        <input type="text" class="form-control" id="txtExt_r" placeholder="Ext. Jr">
                  </div> 
                    </div>  
                </div> 
               
                <label class="form-label">Contact Details</label>
              
                <div class="row"> 
                    <div class="col-sm-6">
                        <div class="form-group">
                        <input type="number" class="form-control" id="txtMobile_r" placeholder="* Mobile No. (10 digits)">
                        <small>(start with 9 for mobile)</small>
                    
                    </div>         
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                        <input type="number" class="form-control" id="txtTelephone_r" placeholder="Telephone No. (7 digits)">
                        <small>(leave blank if none)</small>
                    
                    </div> 
                    </div>  
                </div> 
                <div class="form-group">
                    <input type="email" class="form-control" id="txtEmail_r" placeholder="* Email Address">
                </div> 
                <div class="form-group">
                    <input type="text" class="form-control" id="txtFb_r" placeholder="* Facebook Link (ex. fb.com/myprofilelink)">
                </div>
                <label class="form-label">User Account</label>
                <div class="form-group">
                    <input type="text" class="form-control" id="txtUsername_r" placeholder="* Username">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="txtPassword_r" placeholder="* Password">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="txtCPassword_r" placeholder="* Confirm Password">
                </div>
              
                <div class="social-auth-links text-center mb-3"> 
                        <a href="#" id="btnCheckRegister" class="btn btn-block bg-custom text-white">
                        REGISTER
                        </a>
                    
                    </div>

                       
   			</div>
   			<div class="modal-footer">
               <a href="#" id="btnLoginBack" data-dismiss="modal">Back to Login</a> 
   			</div>
   		</div>
   	</div>
   </div> 

    <!-- Modal change picture -->
    <div id="modalChangePic" class="modal fade">
   <div class="modal-dialog modal-sm">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Change Profile Picture</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" > 
            <img class="img-thumbnail" id= "output"  src="<?php echo $user->picprofile; ?>" width="250px" height="250px">

            <br/> <br/>
            <div class="form-group"  >

            <div class="custom-file" >
            <input type="file" class="custom-file-input" name="file" id="file" onchange="validateimage(this);">
            <label class="custom-file-label"  for="file">Choose File</label>
            </div>
            </div>
            <div class="form-group">
            <strong id="upload_status"></strong>
            <div  class="progress-bar bg-primary progress-bar-striped" id="upload_progress"></div>
            </div>

             

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnSavePic"><i class="fas fa-save mr-2"></i> Save Changes</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
   </div>

   <!-- Modal preview -->
   <div id="previewcard" class="modal fade" data-backdrop="static" tabindex="-1" style="background-color: black;">
   <div class="modal-dialog  modal-dialog-centered" style="background-color: black;">
          <div class="modal-content"> 
            <div class="modal-body" style="background-color: black"> 
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="color: white;font-size:45px;">&times;</span>
              </button>
            <center>
                <img id="cardoutput" src="img/profile_pic/noimage.png" height="700" width="700" style="max-width:100%;">
                <canvas id="pdfViewer"></canvas>
            </center>
            

            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
   </div>
   <div class="modal fade" id="previewImgmodal"  role="dialog"  tabindex="-1" style="background-color: black;">
  <div class="modal-dialog  modal-dialog-centered" style="background-color: black;">
    <div  class="modal-content">
       
      <div class="modal-body" style="background-color: black">
	  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true" style="color: white;font-size:45px;">&times;</span>
        </button>
		<center>
	  <img src="" id="imagepreview" height="700" width="700" style="max-width:100%;" >
	  	<canvas id="pdfViewereq"></canvas></center>
      </div>
       
    </div>
  </div>
</div>


   <!-- Modal login Institution -->
   <div id="modalLoginIns" class="modal fade" data-backdrop="static" >
   	<div class="modal-dialog modal-dialog-centered modal-sm">
   		<div class="modal-content">
   			<div class="modal-header text-center">
   				<h4 class="modal-title  w-100">Institution Login</h4>
         	</div>
   			<div class="modal-body">
               <div class="form-group">
                <input type="text" id="txtUsername_ins"  class="form-control" placeholder="Enter Username">
              
                </div>
                <div class="form-group">
                <input type="password" id="txtPassword_ins" class="form-control" placeholder="Enter Password">
               
                </div>
                
                <div class="social-auth-links text-center mb-3"> 
                        <a href="#" id="btnCheckLogin_ins" class="btn btn-block bg-custom text-white">
                        LOGIN
                        </a>
                    
                </div>

                        <p class="mb-0">
                        Don't have an account? <a href="#"  class="text-center">Please contact the EBSU Office</a>
                        </p> 

                        <br/>
                        <a href="index.php" class="float-right">Go Back to Main</a>     
   			</div>
   			<div class="modal-footer">
       
   				  <a href="#" id="btnForgotPass_ins" class="text-danger">Forgot Password?</a> 
   			</div>
   		</div>
   	</div>
   </div> 

   <!-- Modal Qualify -->
   <div id="modalQualify" class="modal fade" data-backdrop="static" >
   	<div class="modal-dialog modal-dialog-centered modal-sm">
   		<div class="modal-content">
   			<div class="modal-header text-center">
   				<h4 class="modal-title  w-100">Check Your Qualification</h4>
         	</div>
   			<div class="modal-body">
          <h5 class="text-center">Do you want to check the recommended scholarship based on your initial information? </h5>
          </div>
          <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <a href="qualification.php" class="btn btn-info"  >Yes, Proceed</a>
            
            </div>
   		</div>
   	</div>
   </div> 


<!-- modal info -->
 
<div class="modal fade" id="modalInfo">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Applicant Information </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" id="printViewInfo">
 
              <div class="row" >  
              <div class="col-sm-12">
                    
                    <table class="table table-sm table-borderless"  style="font-size: 14px;"> 
                    
                         <tr> <td>Date of <span id="appInfoStat">Approval</span>:</td> <th  id="infoApproveDate">-</th>   
                         <td>Date of Filing:</td> <th  id="infoFileDate">-</th> 
                         </tr> 
                    </table>

                  </div> 
                  <div class="col-sm-12"> 
                      <div class="bg-primary"><h5 class="text-center"><i class="fas fa-id-card mr-2"></i> PERSONAL INFORMATION</h5></div>
                  </div>
                  <div class="col-sm-12">
                    
                    <table class="table table-sm"  style="font-size: 14px;"> 
                    
                        <tr> <td rowspan=6> <img id="infoImg" src="../img/profile_imgs/avatar.png" width="155" height="155" alt=""/></td> </tr>
                        <tr> <td>Full Name</td><td>:</td> <td id="infoName">-</td>  </tr>
                        <tr> <td>Age</td><td>:</td> <td id="infoAge">-</td>  </tr>
                        <tr> <td>Gender</td> <td>:</td><td id="infoGender">-</td>  </tr>
                        <tr> <td>Status</td><td>:</td> <td id="infoStatus">-</td>  </tr>
                        <tr> <td>Type of Scholarship</td><td>:</td> <td id="infoScholarship">-</td>  </tr>
                    </table>

                  </div>
               </div>
             
                <div class="row">
                    <div class="col-sm-6">
                    <table  class="table table-sm" style="font-size: 14px;">
                          <tbody>
                            <tr> 
                              <td>Address</td><td>:</td> <td id="infoAddress">-</td>  
                            </tr> 
                            <tr>   
                              <td>Barangay</td><td>:</td> <td id="infoBarangay">-</td>  
                            </tr> 
                            <tr>  
                              <td>Cong. District</td><td>:</td> <td id="infoDistrict">-</td>  
                            </tr> 
                            <tr>  
                              <td>Date of Birth</td><td>:</td> <td id="infoBirthdate">-</td>  
                            </tr> 
                            <tr>  
                              <td>Place of Birth</td><td>:</td> <td id="infoBirthplace">-</td>  
                            </tr> 
                            <tr>  
                              <td>Religion</td><td>:</td> <td id="infoReligion">-</td> 
                            </tr> 
                          
                            <tr>  
                              <td>Mobile No.</td> <td>:</td><td id="infoMobile">-</td> 
                            </tr> 
                            <tr>  
                              <td>Telephone No.</td><td>:</td> <td id="infoTelephone">-</td>
                            </tr> 
                            <tr>  
                              <td>Indigenous Culture</td><td>:</td> <td id="infoIndi">-</td> 
                            </tr> 
                            <tr id="infoIC">  
                              <td>Tribe</td><td>:</td> <td id="infoTribe">-</td> 
                            </tr> 
                          </tbody>
                        </table>
                    
                        
                    </div>
                    <div class="col-sm-6">
                    <table  class="table table-sm" style="font-size: 14px;">
                          <tbody>
                            <tr> 
                              <td>Differently-Abled</td><td>:</td> <td id="infoDisabled"></td>
                            </tr> 
                            <tr>   
                            <td>School attended to enroll in</td><td>:</td> <td id="infoSchool">-</td> 
                            </tr> 
                            <tr>  
                            <td>Course attended to enroll in</td><td>:</td> <td id="infoCourse"></td> 
                            </tr> 
                            <tr>  
                              <td>Employed</td><td>:</td> <td id="infoEmployed"></td> 
                            </tr> 
                            <tr id="infoEmp">  
                              <td>Employer</td><td>:</td> <td id="infoEmployer"></td> 
                            </tr> 
                            <tr>  
                              <td>Student's Annual Income</td><td>:</td> <td id="infoIncome">-</td> 
                            </tr> 
                          
                            <tr>  
                            <td>Are you a recipient of any other scholarship/grant with regard to this study?</td><td>:</td> <td id="infoRecipient">-</td> 
                            </tr> 
                            
                          </tbody>
                        </table>
                          
                    </div>

                </div>
                
                <div class="row" >
                  <div class="col-sm-12"> 
                      <div class="bg-primary"><h5 class="text-center"><i class="fas fa-graduation-cap mr-2"></i> EDUCATIONAL BACKGROUND</h5></div>
                  </div>   
                  <div class="col-sm-12">
                    <table class="table table-sm"  style="font-size: 14px;"> 
                    <thead> 
                    <tr>
                        <th rowspan="2">Level</th>
                        <th rowspan="2">Name of School</th>
                        <th rowspan="2">Course/Strand</th>
                        <th colspan="2">Inclusive Dates of Attendance</th>
                        <th rowspan="2">Academic Honors Received</th>
                      </tr>
                      <tr>
                        <th>From</th>
                        <th>To</th>
                    </tr> 
                    </thead>
                    <tbody>
                      <tr>
                        <td>Elementary</td>
                        <td id="infoPrevSchool">-</td>
                        <td id="infoStrand">-</td>
                        <td id="infoFrom">-</td>
                        <td id="infoTo">-</td>
                        <td id="infoAcad">-</td>
                      </tr>
                      <tr>
                        <td>Junior High School</td>
                        <td id="infoPrevSchool1">-</td>
                        <td id="infoStrand1">-</td>
                        <td id="infoFrom1">-</td>
                        <td id="infoTo1">-</td>
                        <td id="infoAcad1">-</td>
                      </tr>
                      <tr>
                        <td>Senior High School</td>
                        <td id="infoPrevSchool2">-</td>
                        <td id="infoStrand2">-</td>
                        <td id="infoFrom2">-</td>
                        <td id="infoTo2">-</td>
                        <td id="infoAcad2">-</td>
                      </tr>
                      <tr>
                        <td>General Average</td>
                        <td><span id="infoGrade"></span> &nbsp;&nbsp;&nbsp;<a id="btnInfoViewGrade" href="" target="_blank" class="btn btn-outline-success btn-xs"> VIEW CARD </a></td>
                         
                      </tr>
                    </tbody>
                    
                 
                    </table>

                  </div>
               </div>
               <div class="row">
               <div class="col-sm-12"> 
                      <div class="bg-primary"><h5 class="text-center"><i class="fas fa-users mr-2"></i> PARENT'S CONFIDENTIAL STATEMENT</h5></div>
                </div>   
                    <div class="col-sm-6">
                      <table  class="table table-sm" style="font-size: 14px;">
                            <tbody>
                              <tr> 
                                <td>Status</td><td>:</td> <td  id="infofStat">-</td>  
                              </tr> 
                              <tr>   
                                <td>Name</td><td>:</td> <td  id="infofName">-</td>  
                              </tr> 
                              <tr>  
                                <td>Address</td><td>:</td> <td  id="infofAdd">-</td>  
                              </tr> 
                              <tr>  
                                <td>Occupation</td><td>:</td> <td  id="infofOcc">-</td>  
                              </tr> 
                              <tr>  
                                <td>Educational Attainment</td><td>:</td> <td  id="infofEduc">-</td> 
                              </tr>  
                              <tr>  
                                <td>Annual Salary</td> <td>:</td><td  id="infofSalary">-</td> 
                              </tr> 
                              <tr>  
                                <td>Share</td><td>:</td> <td  id="infofShare">-</td>
                              </tr> 
                              <tr>  
                                <td>Other Debts</td><td>:</td> <td  id="infofDebts">-</td> 
                              </tr> 
                              <tr>  
                                <td>Home</td><td>:</td> <td  id="infoHome">-</td> 
                              </tr> 
                              <tr id="infoOwned">  
                                <td>Year Purchased </td><td>:</td> <td  id="infoYrPurchased">-</td> 
                              </tr>  
                              <tr>  
                                <td id="infoRented">Monthly Payment</td><td>:</td> <td  id="infoPayment">-</td> 
                              </tr> 
                            </tbody>
                          </table>  
                    </div>
                    <div class="col-sm-6">
                    <table  class="table table-sm" style="font-size: 14px;">
                            <tbody>
                              <tr> 
                                <td>Status</td><td>:</td> <td  id="infomStat">-</td>  
                              </tr> 
                              <tr>   
                                <td>Name</td><td>:</td> <td  id="infomName">-</td>  
                              </tr> 
                              <tr>  
                                <td>Address</td><td>:</td> <td  id="infomAdd">-</td>  
                              </tr> 
                              <tr>  
                                <td>Occupation</td><td>:</td> <td  id="infomOcc">-</td>  
                              </tr> 
                              <tr>  
                                <td>Educational Attainment</td><td>:</td> <td  id="infomEduc">-</td> 
                              </tr>  
                              <tr>  
                                <td>Annual Salary</td> <td>:</td><td  id="infomSalary">-</td> 
                              </tr> 
                              <tr>  
                                <td>Share</td><td>:</td> <td  id="infomShare">-</td>
                              </tr> 
                              <tr>  
                                <td>Other Debts</td><td>:</td> <td  id="infomDebts"></td> 
                              </tr>  
                            </tbody>
                          </table>  
                    </div>
   
                </div>

               <div class="row" >  
               <div class="col-sm-12"> 
                      <div class="bg-primary"><h5 class="text-center"><i class="fa fa-user-friends mr-2"></i> CHILDREN/SIBLINGS INFO</h5></div>
                </div>   
                  <div class="col-sm-12">
                    <table class="table table-sm" id="tblChildren" style="font-size: 14px;"> 
                    <thead> 
                    <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Course & Year</th>
                        <th>Occupation</th> 
                      </tr> 
                    </thead>
                    <tbody>
                       
                    </tbody>
                    
                 
                    </table>

                  </div>
               </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-default" id="btnPrintApp"><i class="fas fa-print mr-2"></i> Print</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    

