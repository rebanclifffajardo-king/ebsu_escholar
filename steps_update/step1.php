 
<div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">
<div class="container p-1 rounded col-sm-12" style="background-color: #4267b2;"><center><div style="color: white;"><h4><span class="fas fa-calendar"  ></span> Grades</h4></div></center></div>
	<div class="row justify-content-md-center">
        <div class="col-sm-6 p-2">
            <div class="container-fluid border  p-2" >
            <h5 class="border-bottom "><span class="fas fa-check-circle text-success"></span> Initial Requirement for Evaluation/Assessment:</h5>
                <div class="form-group"> 
              
                    <div class="form-inline mb-2"><b>* General Average Info&nbsp;</b>
                    <div class="form-group">
                    <div class="input-group">
                      <div class="popup" onclick="popupinfo()"><i class="fas fa-info-circle text-primary"></i>
                      <span class="popuptext  p-2" id="myPopup"><b>(The General Average must be <?php echo $scholarship->min_grade; ?> above)</b><br><br><b>Incoming Freshmen:</b><br>GPA based Form 138<br><br><b>For College Students:</b><br>Transcript of Records<br>1st Sem GPA<br>2nd Sem GPA</span>
                      </div>&nbsp;
                    </div>
                    </div>
                  </div>
                    <input type="number" id="genverage"  maxlength="5"   placeholder="(Required)" class="form-control  form-control-sm"  name="general_average" value="<?php echo $applicant->avg; ?>">
                </div>
               
             
                    <div class="form-group">
                    <label for="applicantgrade">* Attach the file(picture or pdf) of Card Report (Form 138) or TOR as a proof of General Average</label>
                    <div class="input-group input-group-sm">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input"  name="cardimage" id="applicantgrade"  >
                        <label class="custom-file-label" for="applicantgrade">Choose file</label>
                      </div>
                      <span class="input-group-append">
                        <button class="input-group-text" type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#previewcard">Preview</button>
                      </span>
                    </div>
                  </div>
                 
            </div>
     
        </div>
        <div class="col-sm-6 p-2">
        <center>
		<div class="container-fluid border  p-1" style="background-color: #f0f0f0;">
    <?php 
    if($applicant->newimagename<>''){
      ?>
      <img id= "output" class="border" src="https://ebsublob.blob.core.windows.net/ebsu/applicants_photo/<?php echo $applicant->newimagename; ?>" width=185 height=185 class="border">
      
      <?php
    }else{
      ?>
    <img id= "output" class="border" src="img/default/body/2x2 picture.png" width=185 height=185 class="border">

      <?php
    }

    ?>
			    
           
            <div style="font-size: 5px;width: 185px;"><input class="form-control form-control-sm p-0" id="applicantpict" onchange="validateimage(this);" type="file" name="file" accept="image/*" style="border-color: gray;" ></div>
			<small>Note: Please upload your 2x2 formal picture with white background</small>
			<br/><br/>
		</div>
		</center>
            
        </div>
    </div>

    <button class="btn btn-success btn-sm" id="btnGradeSave"  >Save Changes <i class="fas fa-save ml-1"></i> </button>
	<button class="btn btn-primary btn-sm" id="btnGrade"  >Next Step <i class="fas fa-forward"></i> </button>
	<button type="button" class="btn btn-success btn-sm float-right"   data-toggle="modal" data-dismiss="modal" data-target="#reviewinfo"><i class="fas fa-info-circle"></i> Review&nbsp;</button>
   
</div>