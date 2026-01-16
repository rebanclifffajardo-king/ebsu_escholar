 
<!-- modal recover -->
 
<div class="modal fade" id="modalRecover">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Recover Applicant Data</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" style="overflow: auto; width: auto !important;">
          
              <div class="row" > <!---->
                  <div class="col-sm-12" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameAr" >
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                
                
              </div>
        


            
          
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-danger" id="btnSendRecover"><i class="fas fa-folder mr-2"></i> Remove from Archive</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->   
 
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
 
  