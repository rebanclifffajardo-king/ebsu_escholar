
<!-- modal edit payment -->
 
<div class="modal fade" id="modalPay">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Payment Entry </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
            <input type="hidden" id="txtId_e"  >
            <input type="hidden" id="txtSchId_e"  >
                 
            <div class="form-group" >
                  <label for=""> School Year:</label>
                  <input type="text" class="form-control classname" id="txtSy_e" readonly>
                     
                </div> 
                <div class="form-group" >
                  <label for=""> Semester:</label>
                  <input type="text" class="form-control classname" id="txtSem_e" readonly>
                
                </div> 
            
                  <div class="form-group">
                    <label for="">Enter Entitlement Amount</label>
                  <input type="number" class="form-control" id="txtEnt_e" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Tuition Amount</label>
                  <input type="number" class="form-control" id="txtTuition_e" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Allowance Amount</label>
                  <input type="number" class="form-control" id="txtAllowance_e" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Payment Date</label>
                  <input type="date" class="form-control" id="txtDatePay_e">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Grade Submission Date</label>
                  <input type="date" class="form-control" id="txtDateGrade_e">
                  </div>
                  
        

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success" id="btnUpdatePay"><i class="fas fa-save mr-2"></i> Save Changes</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    


<!-- modal add payment -->
 
<div class="modal fade" id="modalAdd">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Add New School Year Entry </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
            <input type="hidden" id="txtSchId"  >
                 
            <div class="form-group" >
                  <label for=""> Select School Year:</label>
                  <input type="text" class="form-control" id="txtSy"  data-inputmask='"mask": "9999-9999"' data-mask placeholder="ex. (2023-2024)">
                     
                </div> 
              <div class="form-group" >
                <label for=""> Select Semester:</label>
                <select  id="selSem" class="custom-select select2" >
                      <option value="1st">1st Semester</option>
                      <option value="2nd">2nd Semester</option>
                      <option value="Summer">Summer</option>
                        
                  </select>   
              
              </div> 
              <div class="form-group" >
                <label for=""> Select Year Level:</label>
                <select  id="selStanding" class="custom-select select2" >
                      <option value="1">1st Year</option>
                      <option value="2">2nd Year</option>
                      <option value="3">3rd Year</option>
                      <option value="4">4th Year</option>
                      <option value="5">5th Year</option>
                        
                  </select>   
              
              </div> 
            
                  <div class="form-group">
                    <label for="">Enter Entitlement Amount</label>
                  <input type="number" class="form-control" id="txtEnt" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Tuition Amount</label>
                  <input type="number" class="form-control" id="txtTuition" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Allowance Amount</label>
                  <input type="number" class="form-control" id="txtAllowance" placeholder="(Amount 0.00)">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Payment Date</label>
                  <input type="date" class="form-control" id="txtDatePay">
                  </div>
                  <div class="form-group">
                    <label for="">Enter Grade Submission Date</label>
                  <input type="date" class="form-control" id="txtDateGrade">
                  </div>
                  
        

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-success" id="btnSavePay"><i class="fas fa-save mr-2"></i> Save Changes</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    