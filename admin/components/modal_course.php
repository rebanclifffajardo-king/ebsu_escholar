 
          
      <!-- modal edit scholarship -->         
      <div class="modal fade" id="modalEditCourse">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Edit <span id="modaltitle">Course</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
            <input type="hidden" id="txtId" >
            <div class="form-group" >
                <label for="txtCollege">Enter course name</label>
                <input type="text" class="form-control" id="txtCollege" >
              </div>
              <div class="form-group" >
            <label for="selType"> Select Type</label>
                <select  id="selType" class="custom-select select2" >
                       <option value="college">College</option> 
                      <option value="tesda">Tesda</option>
                    
                </select>   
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
 
 
      <!-- modal add scholarship -->         
      <div class="modal fade" id="modalAddCourse">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Add <span id="modaltitle">Course</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" > 
              <div class="form-group" >
                <label for="txtCollege_a">Enter course name</label>
                <input type="text" class="form-control" id="txtCollege_a" >
              </div>
              <div class="form-group" >
            <label for="selType_a"> Select Type</label>
                <select  id="selType_a" class="custom-select select2" >
                       <option value="college">College</option> 
                      <option value="tesda">Tesda</option>
                    
                </select>   
              </div>
              

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnSave"><i class="fas fa-save mr-2"></i> Save Changes</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    