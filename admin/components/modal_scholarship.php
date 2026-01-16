 
      <!-- modal  scholarship requirements-->         
      <div class="modal fade" id="modalReqScholarship">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title"><span id="modaltitleReq"></span> (Requirements) </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
            <input type="hidden" id="txtIdReq" >
            <table class="table table-borderless" id="reqList">
               
             </table>

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnUpdateReq"><i class="fas fa-save mr-2"></i> Update</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    
      <!-- modal edit scholarship -->         
      <div class="modal fade" id="modalEditScholarship">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Edit <span id="modaltitle">Scholarship</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
            <input type="hidden" id="txtId" >
            <div class="form-group" >
              <label for="txtTitle">Enter title</label>
              <input type="text" class="form-control" id="txtTitle" >
            </div>
            <div class="form-group" >
              <label for="txtDescription">Enter description</label>
              <input type="text" class="form-control" id="txtDescription" >
            </div>
            
            <div class="form-group" >
            <label for="selStatus"> Select Status</label>
                <select  id="selStatus" class="custom-select select2" >
                       <option value="Cut off">Cut off</option> 
                      <option value="On-going">On-going</option>
                    
                </select>   
            </div>
            <div class="form-group" >
              <label for="txtGrade">Enter minimum grade</label>
              <input type="number" class="form-control" id="txtGrade" >
            </div>

            <div class="row">
              <div class="col-sm-6">
                  <div class="form-group"  >
                  <div class="custom-file" >
                  <input type="file" class="custom-file-input" name="a_file" id="a_file" onchange="validateimage(this,'#a_output');">
                  <label class="custom-file-label"  for="a_file">Choose Image</label>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
              <img class="img-thumbnail" id="a_output"  src="../img/noimage.png" width="200px" height="200px" >
                  </center> 
                
              </div>
            </div>
         
           
            <div class="form-group">
                  <strong id="a_upload_status"></strong>
                  <div  class="progress-bar bg-primary progress-bar-striped" id="a_upload_progress"></div>
                  </div>
           
                  <div class="form-group" >
                  <label for="txtDateUntil">Open Until</label>
                  <input type="date" class="form-control" id="txtDateUntil" >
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
      <div class="modal fade" id="modalAddScholarship">
        <div class="modal-dialog">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Add <span id="modaltitle">Scholarship</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" > 
            <div class="form-group" >
              <label for="txtTitle_a">Enter title</label>
              <input type="text" class="form-control" id="txtTitle_a" >
            </div>
            <div class="form-group" >
              <label for="txtDescription_a">Enter description</label>
              <input type="text" class="form-control" id="txtDescription_a" >
            </div>
            
            <div class="form-group" >
            <label for="selStatus_a"> Select Status</label>
                <select  id="selStatus_a" class="custom-select select2" >
                <option value="Cut off">Cut off</option> 
                      <option value="On-going">On-going</option>
                     
                </select>   
            </div>
            <div class="form-group" >
              <label for="txtGrade_a">Enter minimum grade</label>
              <input type="number" class="form-control" id="txtGrade_a" >
            </div>

            <div class="row">
              <div class="col-sm-6">
                  <div class="form-group"  >
                  <div class="custom-file" >
                  <input type="file" class="custom-file-input" name="a_file_a" id="a_file_a" onchange="validateimage(this,'#a_output_a');">
                  <label class="custom-file-label"  for="a_file_a">Choose Image</label>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
              <img class="img-thumbnail" id="a_output_a"  src="../img/noimage.png" width="200px" height="200px" >
                  </center> 
                
              </div>
            </div>
         
           
            <div class="form-group">
                  <strong id="a_upload_status_a"></strong>
                  <div  class="progress-bar bg-primary progress-bar-striped" id="a_upload_progress_a"></div>
                  </div>
           
                  <div class="form-group" >
                  <label for="txtDateUntil_a">Open Until</label>
                  <input type="date" class="form-control" id="txtDateUntil_a" >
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