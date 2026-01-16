<!-- preview modal -->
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
   <!-- details modal -->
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
      <textarea id="reqcomment" class="form-control" disabled></textarea>
      <br/>
      <div id="error_req">

      </div>
 
           </div>
           <div class="modal-footer">
              <input type="hidden" id="req_id">
              <button type="button" class="btn btn-danger btn-sm" id="btnreturn"  >RETURN</button>
              <button type="button" class="btn btn-success btn-sm" id="btnapprove">APPROVE</button>
             
          </div>
      </div>


    </div>


  </div>