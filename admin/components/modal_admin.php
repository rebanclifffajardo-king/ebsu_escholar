 
          
      <!-- modal edit admin -->         
      <div class="modal fade" id="modalEditAdmin">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Edit <span id="modaltitle">Admin Account</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
            <input type="hidden" id="txtId" >
            <div class="form-group" >
                <label for="txtFullName">Enter full name</label>
                <input type="text" class="form-control" id="txtFullName" >
              </div>
              <div class="form-group" >
                <label for="txtUsername">Enter username</label>
                <input type="text" class="form-control" id="txtUsername" >
              </div>
              
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnUpdate"><i class="fas fa-save mr-2"></i> Update</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    
 
 
      <!-- modal add admin -->         
      <div class="modal fade" id="modalAddAdmin">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Add <span id="modaltitle">Admin Account</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" > 
              <div class="form-group" >
                <label for="txtFullName_a">Enter full name</label>
                <input type="text" class="form-control" id="txtFullName_a" >
              </div>
              <div class="form-group" >
                <label for="txtUsername_a">Enter username</label>
                <input type="text" class="form-control" id="txtUsername_a" >
              </div>
              <div class="form-group" >
                <label for="txtPassword_a">Enter password</label>
                <input type="password" class="form-control" id="txtPassword_a" >
              </div>
             
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnSave"><i class="fas fa-save mr-2"></i> Register</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    

       <!-- modal add institution -->         
       <div class="modal fade" id="modalAddIns">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Add <span id="modaltitle">Institution Account</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" > 
            <div class="form-group">
              <label class="form-label">School name</label>
              <select class="select2"  id="school_id" name="school_id">
                  <option value="" disabled selected>* Select a School</option>
                  <?php
                    $query="SELECT * FROM tbl_school ORDER BY School_name ASC";
                    $schoolresult=$conn->query($query);
                    while ($schoolrow=$schoolresult->fetch_array(MYSQLI_NUM)) {?>
                        <option value="<?php echo $schoolrow[0]; ?>"><?php echo $schoolrow[1]; ?></option>
                        <?php
                    }
                    ?>
                  </select>
              
            </div>
            <div class="form-group">
               
                 
                    <input type="text" class="form-control" id="txtFname_i" placeholder="* First Name">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" id="txtMname_i" placeholder="Middle Name">
                </div>
                <div class="row"> 
                    <div class="col-sm-9">
                        <div class="form-group">
                        <input type="text" class="form-control" id="txtLname_i" placeholder="* Last Name">
                    </div>         
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                        <input type="text" class="form-control" id="txtExt_i" placeholder="Ext. Jr">
                  </div> 
                    </div>  
                </div> 
               
                <label class="form-label">Contact Details</label>
              
                <div class="row"> 
                    <div class="col-sm-6">
                        <div class="form-group">
                        <input type="number" class="form-control" id="txtMobile_i" placeholder="* Mobile No. (10 digits)">
                        <small>(start with 9 for mobile)</small>
                    
                    </div>         
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                        <input type="number" class="form-control" id="txtTelephone_i" placeholder="Telephone No. (7 digits)">
                        <small>(leave blank if none)</small>
                    
                    </div> 
                    </div>  
                </div> 
                <div class="form-group">
                    <input type="email" class="form-control" id="txtEmail_i" placeholder="* Email Address">
                </div> 
                <div class="form-group">
                    <input type="text" class="form-control" id="txtFb_i" placeholder="* Facebook Link (ex. fb.com/myprofilelink)">
                </div>
                <label class="form-label">Login Account</label>
                <div class="form-group">
                    <input type="text" class="form-control" id="txtUsername_i" placeholder="* Username">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="txtPassword_i" placeholder="* Password">
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" id="txtCPassword_i" placeholder="* Confirm Password">
                </div>
               
              
             
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnSaveIns"><i class="fas fa-save mr-2"></i> Create</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->  