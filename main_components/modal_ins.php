
 <!-- message modal -->
 <div class="modal fade" id="messagemodal">
    <div class="modal-dialog modal-md dialog-centered modal-lg">
      <div class="modal-content">
          <div class="modal-header">
                <h3>Message</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
         
        <textarea id="msgbox" class="form-control" disabled></textarea>
           </div>
           <div class="modal-footer">
              <input type="hidden" id="req_id">
              <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal"  >CLOSE</button>
              
          </div>
      </div>


    </div>


  </div>
  <!-- submit modal -->
  <div class="modal fade" id="submitmodal">
    <div class="modal-dialog modal-md dialog-centered modal-lg">
      <div class="modal-content">
          <div class="modal-header">
                <h3>Submit Requirements</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <tr>
              <th>Name: </th>  <td ><strong style="font-style: italic;" id="studname"> - </strong> </td>
        </tr>  
          
          <table class="table" id="reqtbl">
				<thead>
					<th><b>List of requirements</b></th>
					<th>Document</th>
					 
				</thead>
				<tbody>
         
        </tbody>
			</table>  
      <label>Notes/Comments</label>
      <textarea id="reqcomment" class="form-control"></textarea>
      <br/>
      <div id="error_req">

      </div>
 
           </div>
           <div class="modal-footer">
              <input type="hidden" id="req_id">
              <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal"  >CANCEL</button>
              <button type="button" class="btn btn-success btn-sm" id="btnsave">SUBMIT</button>
             
          </div>
      </div>


    </div>


  </div>
  <!-- add modal -->
  <div class="modal fade" id="previewmodal">
    <div class="modal-dialog modal-md dialog-centered modal-lg">
      <div class="modal-content">
          <div class="modal-header">
                <h3>Preview</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
              <div  id="prevmodalbody" class="container">
              <canvas id="pdfViewer" class="img-fluid"></canvas>
              </div>
              <img src="" id="imagepreview" height="700" width="600" style="max-width:100%;" >
            
           </div>
           <div class="modal-footer">
         
              <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal"  >CLOSE</button> 
             
          </div>
      </div>


    </div>


  </div>
  <!-- prev modal -->
  <div class="modal fade" id="detailsmodal">
    <div class="modal-dialog modal-md dialog-centered modal-lg">
      <div class="modal-content">
          <div class="modal-header">
                <h3>Student Details</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body"  style="overflow-x:scroll;">
            <table id="tblstudentdet"  class="table table-borderless table-sm">
              <tbody></tbody>
            </table>
           </div>
           <div class="modal-footer">
         
              <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal"  >CLOSE</button> 
             
          </div>
      </div>


    </div>


  </div>
    <!-- view modal -->
    <div class="modal fade" id="viewmodal">
    <div class="modal-dialog modal-md dialog-centered modal-lg">
      <div class="modal-content">
          <div class="modal-header">
                <h3>Requirements Details</h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
          <tr>
              <th>Name: </th>  <td ><strong style="font-style: italic;" id="studnameV"> - </strong> </td>
        </tr>  
          
          <table class="table" id="reqtbl">
				<thead>
					<th><b>List of requirements</b></th>
					<th>Document</th>
					 
				</thead>
				<tbody>
         
        </tbody>
			</table>  
      <label>Notes/Comments</label>
      <textarea id="reqcommentV" class="form-control" disabled></textarea>
      <br/>
      <div id="error_req">

      </div>
 
           </div>
           <div class="modal-footer">
              <input type="hidden" id="req_id_v">
              <button type="button" class="btn btn-danger btn-sm"  data-dismiss="modal">CLOSE</button>
             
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
            <img class="img-thumbnail" id= "output"  src="<?php echo $institution->picprofile; ?>" width="250px" height="250px">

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