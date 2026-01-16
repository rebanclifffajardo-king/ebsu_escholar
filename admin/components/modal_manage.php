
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

   
<!-- modal student record -->
 
<div class="modal fade" id="studRecModal">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Student's Record</h4>
              <div class="dropdown">
                      <label class="dropdown-item dropdown-toggle" data-toggle="dropdown">Option</label>
                      <div class="dropdown-menu dropdown-menu-right" style="cursor:pointer">
                       <!-- <span class="dropdown-item" data-toggle="modal" >Transfer/Shift</span> 
                        <div class="dropdown-divider m-1"></div>-->
                        <span class="dropdown-item" data-toggle="modal" href="#modalLeave" >Request leave</span>
                        <span class="dropdown-item" data-toggle="modal" href="#modalStat" >Change status</span>
                      </div>
                    </div>
            </div>
            <div class="modal-body" style="overflow: auto; width: auto !important;">
            <div class="row">
                    <div class="col-sm-12">
                    
                    <table class="table table-sm"> 
                    
                        <tr> <td rowspan=5> <img id="infoImg" src="../img/profile_imgs/avatar.png" width="100" height="100" alt=""/></td> </tr>
                        <tr> <td>School ID</td><td>:</td> <td id="infoId">-</td>  </tr>
                        <tr> <td>Name</td><td>:</td> <td id="infoName">-</td>  </tr>
                        <tr> <td>Course</td><td>:</td> <td id="infoCourse">-</td>  </tr>  
                    </table>

                  </div>
                    <div class="col-sm-12">
                      <hr class="mb-1">
                      <div id="studRecCourseView">
                      <div class="border p-2" id="previous_school">
                        <div class="row">
                          <div class="col-sm-8">
                            <a href='#select'><b id="studSchool">-</b></a>
                              <br>
                              <small>
                              Course duration: <b id="studDur">-</b> | School System: <b id="studSemType">-</b>
                              </small>
                              <br>  
                             <div id="studStat"></div>
                          </div>
                          <div class="col-sm-4">
                            <a href="#" id="btnViewTuitRec"  target="_blank" class="btn btn-outline-success">VIEW TUITION RECORD</a>
                          </div>
                        </div>
                         
                       </div>

                      </div>
                      <div id="studRecCourse">
                      <div class="form-group" >
                        <label for="txtSchoolId">Enter school id:</label>
                          <input type="text" class="form-control" id="txtSchoolId"  placeholder="Enter school id ">
                        </div>
                        <div class="form-group" >
                        <label for="txtCourseDur">Enter course duration</label>
                          <input type="number" class="form-control" id="txtCourseDur"  placeholder="Enter number of years ">
                        </div>
                        <div class="form-group" >
                        <label for="selSemType">Select course type</label>
                            <select  id="selSemType"  class="custom-select select2" >
                                <option value="Semester">Semester</option>
                                <option value="Trisemester"> Trisemester</option> 
                            </select>      
                       </div>
                        <div class="form-group" >
                        <label for="txtSchYear">Enter school year</label>
                        <input type="text" class="form-control" id="txtSchYear" data-inputmask='"mask": "9999-9999"' data-mask placeholder="ex. (2023-2024)">
                        </div>
                        <div class="form-group" >
                          <label for="selYrLvl">Select Current Year Level</label>
                            <select  id="selYrLvl"  class="custom-select select2" >
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option> 
                                <option value="3">3rd Year</option> 
                                <option value="4">4th Year</option> 
                                <option value="5">5th Year</option> 
                            </select>      
                       </div>
                       <input type="hidden" id="txtSchId">
                       <input type="hidden" id="txtInfoId">
                       <div class="form-group" >
                        <label for="txtEnt">Enter initial entitlement amount</label>
                          <input type="number" class="form-control" id="txtEnt"  placeholder="Enter amount ">
                        </div>
                        
                        <button type="button" class="btn btn-info float-right"   id="btnSaveCourse"><i class="fas fa-save mr-2"></i> Save Changes</button>
         
                      </div>
                  </div>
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

<!-- modal leave -->
 
<div class="modal fade" id="modalLeave">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Request leave</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <input type="text" id="school_info_id" >
            <input type="text" id="leaveId" >

            <div class="form-group" >
              <label for="txtSchYearLeave">Enter school year</label>
              <input type="text" class="form-control" id="txtSchYearLeave" data-inputmask='"mask": "9999-9999"' data-mask placeholder="ex. (2023-2024)">
              </div>
              <div class="form-group" >
                  <select  id="selSemLeave" class="custom-select select2" >
                      <option value="1st">1st Semester</option>
                      <option value="2nd">2nd Semester</option>
                      <option value="Summer">Summer</option>
                  </select>      
                </div> 
                <div class="form-group" >
                  <label>Period of Leave</label>
                  <input type="text" class="form-control" id="daterangeLeave" placeholder="Select Date From-To"> 
                </div>

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-info" id="btnLeave"><i class="fas fa-paper-plane mr-2"></i> Proceed</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    

<!-- modal change status -->
 
<div class="modal fade" id="modalStat">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Change Status</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

            <input type="hidden" id="school_info_id_dis" >
            <input type="hidden" id="leaveId_dis" >
            <div class="form-group" >
              <label for="selStatDis">Select Status</label>
            
                  <select  id="selStatDis" class="custom-select select2" >
                      <option value="disqualified">Disqualified</option>
                      <option value="ongoing">On-going</option> 
                      <option value="ongoing">On-going</option> 
                  </select>      
                </div>
            <div class="form-group" >
              <label for="txtReason">Enter reason</label>
              <input type="text" class="form-control" id="txtReason" placeholder="ex. Failing Grade, Dropping">
              </div>
              <div class="form-group" >
              <label for="txtSchYearDis">Enter school year</label>
              <input type="text" class="form-control" id="txtSchYearDis" data-inputmask='"mask": "9999-9999"' data-mask placeholder="ex. (2023-2024)">
              </div>
              <div class="form-group" >
              <label for="selSemDis">Select Semester</label>
            
                  <select  id="selSemDis" class="custom-select select2" >
                      <option value="1st">1st Semester</option>
                      <option value="2nd">2nd Semester</option>
                      <option value="Summer">Summer</option>
                  </select>      
                </div> 

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-info" id="btnChangeStat"><i class="fas fa-paper-plane mr-2"></i> Proceed</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    

      
<!----------- Request Document modal------------>
<div class="modal fade" id="requestmodal"  >
  <div class="modal-dialog dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">Request Document to Institution
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form  >
      <div class="modal-body">
      <div class="row" > <!---->
                  <div class="col-sm-3" style="overflow-y: auto;; height: 60vh;">
                    <table class="table table-bordered " id="tblAppNameR" >
                      <thead>
                      <tr>
                      <th>Applicants</th>
                      </tr>
                      </thead>
                      <tbody></tbody>

                    </table>
                  </div>
                  <div class="col-sm-9">
                      <div class="form-group"  >Required Document/s:

                      <select id="doclist"  class="select2" multiple="multiple"   data-dropdown-css-class="select2-success" >
                      <?php
                      $sql = "SELECT * FROM tbl_inst_stud_req";
                      $query=$conn->query($sql);
                      while($row=$query->fetch_assoc()){
                      $id = $row['id'];
                      $docname = $row['docname']; 
                      ?>
                      <option value="<?php echo $docname ;?>"><?php echo $docname ;?></option>
                      <?php }?>
                      </select>
                      </div>

                      <div class="form-group">
                      Deadline:<input type="date" class="form-control" name="deadline" id="deadline" required>
                      </div>
                      <!--
                      <div class="form-group">
                      Request Letter:<input type="file" class="form-control" name="letter" id="letter" required>
                      </div>
                      -->
                      <div class="form-group">Message:<textarea class="form-control" name="message" id="message" required></textarea>
                      </div>
                  
                  </div>
                
              </div>
       
       
      
      </div>
      
      <div class="modal-footer">
          <button type="button" id="sendrequestbtn" class="btn btn-sm btn-primary">&nbsp;Send&nbsp;</button><button type="button" class="btn btn-sm btn-danger" data-dismiss="modal">Cancel</button>
      </div>
      </form>
    </div>
  </div>
</div>