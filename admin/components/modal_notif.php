
<!-- modal notif -->
 
<div class="modal fade" id="modalNotif">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Auto Message</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">

             <input type="hidden" id="notif_id" > 
             <table class="table">
              <tr>
                <td>Type:</td><th id="notifType">-</th>
              </tr>  
              <tr>
                <td>Status:</td><th id="notifStat">-</th>
             </tr>   
             <tr>
                <td>Subject:</td><th id="notifSubj">-</th>
              </tr>
             </table>

              <div class="form-group" >
              <label for="txtNotifMsg">Enter Message</label>
              <textarea class="form-control" id="txtNotifMsg" cols="30" rows="10"></textarea>
                </div>
               

            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-info" id="btnSaveNotif"><i class="fas fa-paper-plane mr-2"></i> Save Changes</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal --> 