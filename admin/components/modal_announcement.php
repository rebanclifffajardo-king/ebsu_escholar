
   <!-- modal view mesage -->         
<div class="modal fade" id="modalViewMessage">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" style="overflow: auto; width: auto !important;">
          
                <table class="table border ">
                     
                      <tr>
                      <td>Message</td>
                      </tr>
                      <tr>
                      <th id="AnnMsg"></th>
                      </tr>
            

                    </table>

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
      
      <!-- modal edit mesage -->         
      <div class="modal fade" id="modalEditAnn">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Edit <span id="modaltitle">Announcement</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
            <input type="hidden" id="txtAnnId" >
            <div class="form-group" >
              <label for="txtAnnTitle">Enter title</label>
              <input type="text" class="form-control" id="txtAnnTitle" >
            </div>
            <div class="form-group" >
              <label for="txtAnnMsg">Enter message</label>
              <textarea id="txtAnnMsg"> </textarea>
           <!--   <textarea type="text" class="form-control" id="txtAnnMsg" rows="10"></textarea> -->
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
           

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnSaveAnn"><i class="fas fa-save mr-2"></i> Save Changes</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    

      <!-- modal add mesage -->         
      <div class="modal fade" id="modalAddAnn">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title">Add <span id="modaltitle1">Announcement</span> </h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body" >
           
            <div class="form-group" >
              <label for="txtAnnTitle_a">Enter title</label>
              <input type="text" class="form-control" id="txtAnnTitle_a" >
            </div>
            <div class="form-group" >
              <label for="txtAnnMsg_a">Enter message</label>
              <textarea id="txtAnnMsg_a"> </textarea>
            <!--  <textarea type="text" class="form-control" id="txtAnnMsg_a" rows="10"></textarea> -->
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
           

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button> 
              <button type="button" class="btn btn-info" id="btnSaveAnn_a"><i class="fas fa-save mr-2"></i> Save Changes</button>
            
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->    
