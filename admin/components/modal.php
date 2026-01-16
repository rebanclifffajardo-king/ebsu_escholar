<?php

                include 'notification_data.php';
                $notificationQual = getNotification('qualify', 'notification');
                $notificationApp = getNotification('approve', 'notification');
                $notificationDis = getNotification('disapprove', 'notification');
                
?>
         

<!-- modal requirements -->
      <div class="modal fade" id="modalReq">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="appName"></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="req_applicant_id">
                <table class="table">
                    <tr> <td>Submitted Online</td><td id="req_sub">-PM</td> </tr>
                    <tr> <td>Files</td><td id="btnViewFiles"></td> </tr>
                    <tr> <td>Validation Status</td><td id="req_val_stat"></td> </tr>
                    <tr> <td colspan=2>Validation CheckList</td> </tr>
                    <tr> <td colspan=2 id="reqList"> </td> </tr>
                </table>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="btnReqSave">Save changes</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    

<!-- modal qualify -->
 
<div class="modal fade" id="modalQualify">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Messages below will send upon <span class="text-success">Qualifying</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >

              <div class="row">
              <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameQ">
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                
            <table class="table border-left border-bottom">
              <tr>
                <th>Subject</th><td><span class="badge badge-success"> <?php  echo  $notificationQual->subject; ?></span></td>
              </tr>
              <tr>
               <th>Message</th>
               <td><?php echo  $notificationQual->message; ?>
               <br/>
               <a href="#" class="btn btn-outline-danger btn-xs"><i class="fas fa-bell mr-2"></i> Update Notification</a>
               </td>
              </tr>
              <tr>
                <th>Notify via</th>
                <td>
                    <div class="form-check">
                    <input type="checkbox"  name="chknotif" id="notification" class="form-check-input" checked>
                    <label class="form-check-label" for="notification">System</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotif" id="email" class="form-check-input" checked>
                    <label class="form-check-label" for="email">Email</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotif" id="sms" class="form-check-input" checked>
                    <label class="form-check-label" for="sms">SMS</label>
                    </div>

                </td>
              </tr>
            </table>

                  </div>
              </div>
         

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success" id="btnQualifyApp"><i class="fas fa-user-check mr-2"></i> Qualify</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->      
      

<!-- modal reevaulate -->
 
<div class="modal fade" id="modalEvaluate">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Messages below will send upon <span class="text-success">Re-Evaluating</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >

              <div class="row">
              <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameQ">
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                
            <table class="table border-left border-bottom">
              <tr>
                <th>Subject</th><td><span class="badge badge-success"> For Re-evaluating</span></td>
              </tr>
              <tr>
               <th>Message</th>
               <td><?php echo  $notificationQual->message; ?>
               <br/>
               <a href="#" class="btn btn-outline-danger btn-xs"><i class="fas fa-bell mr-2"></i> Update Notification</a>
               </td>
              </tr>
              <tr>
                <th>Notify via</th>
                <td>
                    <div class="form-check">
                    <input type="checkbox"  name="chknotifEval" id="notification" class="form-check-input" checked>
                    <label class="form-check-label" for="notification">System</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotifEval" id="email" class="form-check-input" checked>
                    <label class="form-check-label" for="email">Email</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotifEval" id="sms" class="form-check-input" checked>
                    <label class="form-check-label" for="sms">SMS</label>
                    </div>

                </td>
              </tr>
            </table>

                  </div>
              </div>
         

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success" id="btnEvaluateApp"><i class="fas fa-user-check mr-2"></i> Re-evaluate</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->      
      

<!-- modal appoint -->
 
<div class="modal fade" id="modalAppoint">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Create <span class="text-success">Appointment</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" style="overflow: auto; width: auto !important;">
          
              <div class="row" > <!---->
                  <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameA" >
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                    <table class="table border-right border-left border-bottom" id="tblAppSched">
                      <thead>
                      <tr> 
                        <th>Appointment Description</th>
                        <th>Date</th>
                        <th>Time</th>
                      </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td><textarea id="txtDescription" class="form-control"></textarea></td>
                          <td><input id="txtDate" type="date" class="form-control" /></td>
                          <td><input id="txtTime" type="time" class="form-control"/></td>
                        </tr>
                        <tr>
                        <th>Notification Content</th>
                        <td colspan=2>
                        <textarea id="txtNotificationAppoint" class="form-control" ></textarea></td>
                        </td>
                        </tr>
                      <tr>
                        <th>Notify Via</th>
                        <td colspan=2>
                            <div class="form-check">
                            <input type="checkbox"  name="chknotifAppoint" id="notification" class="form-check-input" checked>
                            <label class="form-check-label" for="notification">System</label>
                            </div>
                            <div class="form-check">
                            <input type="checkbox" name="chknotifAppoint" id="email" class="form-check-input" checked>
                            <label class="form-check-label" for="email">Email</label>
                            </div>
                            <div class="form-check">
                            <input type="checkbox" name="chknotifAppoint" id="sms" class="form-check-input" checked>
                            <label class="form-check-label" for="sms">SMS</label>
                            </div>
                        </td>
                      </tr>
                      </tbody>
                        
                      </table>
          
                  </div>
                
              </div>
        


            
          
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-warning" id="btnSendAppoint"><i class="fas fa-clock mr-2"></i> Send Appointment</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->   
       

<!-- modal archive -->
 
<div class="modal fade" id="modalArchive">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Set  <span class="text-danger">Archive</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" style="overflow: auto; width: auto !important;">
          
              <div class="row" > <!---->
                  <div class="col-sm-4" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameAr" >
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-7">
                      <div class="form-group" >
                <label for="selReason"> Select Reason:</label>
                    <select  id="selReason" class="custom-select select2" >
                          <option value="graduated">Graduated</option> 
                          <option value="disqualified">Disqualified</option>
                          <option value="lapse LOA">Lapsed LOA</option> 
                    </select>   
                </div>
          
                  </div>
                
              </div>
        


            
          
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-danger" id="btnSendArchive"><i class="fas fa-folder mr-2"></i> Send to Archive</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->   

<!-- modal notify -->
 
<div class="modal fade" id="modalNotif">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Send <span class="text-info">Notification</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" style="overflow: auto; width: auto !important;">
          
              <div class="row" > <!---->
                  <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameN" >
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                    <table class="table border-right border-left border-bottom" id="tblAppSched"> 
                      <tbody>
                        <tr>
                        <th>Subject</th>
                        <td>
                        <input type="text" id="txtSubject" class="form-control" /></td>
                        </td>
                        </tr>
                        <tr>
                        <th>Content</th>
                        <td>
                        <textarea id="txtNotificationN" class="form-control" rows=5></textarea></td>
                        </td>
                        </tr>
                      <tr>
                        <th>Notify Via</th>
                        <td>
                            <div class="form-check">
                            <input type="checkbox"  name="chknotifN" id="notification" class="form-check-input" checked>
                            <label class="form-check-label" for="notification">System</label>
                            </div>
                            <div class="form-check">
                            <input type="checkbox" name="chknotifN" id="email" class="form-check-input" checked>
                            <label class="form-check-label" for="email">Email</label>
                            </div>
                            <div class="form-check">
                            <input type="checkbox" name="chknotifN" id="sms" class="form-check-input" checked>
                            <label class="form-check-label" for="sms">SMS</label>
                            </div>
                        </td>
                      </tr>
                      </tbody>
                        
                      </table>
          
                  </div>
                
              </div>

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-info" id="btnSendNotif"><i class="fas fa-paper-plane mr-2"></i> Send Notification</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    


<!-- modal approve -->
 
<div class="modal fade" id="modalApprove">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Messages below will send upon <span class="text-primary">Approving</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >

              <div class="row">
              <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameA">
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                  
            <table class="table border-left border-bottom">
              <tr>
                <th>Subject</th><td> <span class="badge badge-primary"><?php  echo  $notificationApp->subject; ?></span></td>
              </tr>
              <tr>
               <th>Message</th>
               <td><?php echo  $notificationApp->message; ?>
               <br/>
               <a href="#" class="btn btn-outline-danger btn-xs"><i class="fas fa-bell mr-2"></i> Update Notification</a>
               </td>
              </tr>
              <tr>
                <th>Notify via</th>
                <td>
                    <div class="form-check">
                    <input type="checkbox"  name="chknotifApprove" id="notification" class="form-check-input" checked>
                    <label class="form-check-label" for="notification">System</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotifApprove" id="email" class="form-check-input" checked>
                    <label class="form-check-label" for="email">Email</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotifApprove" id="sms" class="form-check-input" checked>
                    <label class="form-check-label" for="sms">SMS</label>
                    </div>

                </td>
              </tr>
            </table>

                  </div>
              </div>
         

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="btnApproveApplicant"><i class="fas fa-check mr-2"></i> Approve</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->   


<!-- modal disapprove -->
 
<div class="modal fade" id="modalDisapprove">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Messages below will send upon <span class="text-danger">Disapproving</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >

              <div class="row">
              <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameD">
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                  
            <table class="table border-left border-bottom">
              <tr>
                <th>Subject</th><td> <span class="badge badge-danger"><?php  echo  $notificationDis->subject; ?></span></td>
              </tr>
              <tr>
               <th>Message</th>
               <td><?php echo  $notificationDis->message; ?>
               <br/>
               <a href="#" class="btn btn-outline-danger btn-xs"><i class="fas fa-bell mr-2"></i> Update Notification</a>
               </td>
              </tr>
              <tr>
               <th>Reason</th>
               <td>
                <select class="custom-select select2" id="selDisapprove">
                 <option value="">Failing Grades</option>
                 <option value="Failing Grades">Failing Grades</option>
                 <option value="Lack of Requirements">Lack of Requirements</option>
                 <option value="Other Reasons">Other Reasons</option>
                </select>
               </td>
              </tr>
              <tr>
                <th>Notify via</th>
                <td>
                    <div class="form-check">
                    <input type="checkbox"  name="chknotifDis" id="notification" class="form-check-input" checked>
                    <label class="form-check-label" for="notification">System</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotifDis" id="email" class="form-check-input" checked>
                    <label class="form-check-label" for="email">Email</label>
                    </div>
                    <div class="form-check">
                    <input type="checkbox" name="chknotifDis" id="sms" class="form-check-input" checked>
                    <label class="form-check-label" for="sms">SMS</label>
                    </div>

                </td>
              </tr>
            </table>

                  </div>
              </div>
         

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-danger" id="btnDisapproveApplicant"><i class="fas fa-check mr-2"></i> Disapprove</button>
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

  
<!-- modal preview -->
 
<div class="modal fade" id="modalPreview">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Preview Documents </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
              <div id="prevFile">
             
              </div>
 
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
             </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->

<!-- modal points -->
<div class="modal fade" id="modalPoint">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="pointAppName"></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="point_applicant_id">
                <table class="table">
                    <tr> <td>Grades</td><td id="point_grade">-</td> <td id="disPointGrade"><button class="btn btn-outline-warning btn-sm" id="btnEditPointGrade"><small>EDIT</small></button></td></tr>
                    <tr> <td>Economic Status</td><td id="point_eco_stat">-</td><td id="disPointES"><button class="btn btn-outline-warning btn-sm" id="btnEditPointES"><small>EDIT</small></button></td> </tr>
                    <tr> <td>Parent's Employment Status</td><td id="points_emp_stat">-</td><td id="disPointPES"><button class="btn btn-outline-warning btn-sm" id="btnEditPointPES"><small>EDIT</small></button></td> </tr>
                    <tr> <td>Number of Siblings</td><td id="points_siblings">-</td><td id="disPointSib"><button class="btn btn-outline-warning btn-sm" id="btnEditPointSib"><small>EDIT</small></button></td> </tr>
                    <tr> <td>Needs for Scholarship</td><td id="points_scholar">-</td><td id="disPointSch"><button class="btn btn-outline-warning btn-sm" id="btnEditPointSch"><small>EDIT</small></button></td> </tr>
                    <tr> <th colspan=2>Total Points</td><th  id="points_total">-</th></tr>
                   
                </table>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" id="btnPointSave">Save changes</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal --> 