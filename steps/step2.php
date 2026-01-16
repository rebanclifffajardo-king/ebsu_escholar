<div id="information-part" class="content" role="tabpanel" aria-labelledby="information-part-trigger">
<div class="container p-1 rounded col-sm-12" style="background-color: #4267b2;"><center><div style="color: white;"><h4><span class="fas fa-user" style="font-size: 22px;"></span> Personal Information</h4></div></center></div>

<div class="row justify-content-sm-center border">
<div class="col-sm-6 p-3 ">
  <div class="form-group">
  * Name:
 
  <div class="input-group mb-2">
     
    <input type="text" class="form-control form-control-sm col-sm-3.9 " id="lastname" placeholder="* Last Name"   name="lname" maxlength="50">
    <input type="text" class="form-control form-control-sm col-sm-3.9 " id="firstname" placeholder="* First Name" name="fname" maxlength="50">
    <input type="text" class="form-control form-control-sm col-sm-3.9 " id="middlename"   placeholder="Middle Name" name="mname" maxlength="50">
    <input type="text" class="form-control form-control-sm col-sm-1 " id="extension"  placeholder="Ext." name="exname" maxlength="5">
  </div>
   <small>Note:
    <ul>
      <li>leave blank if no middle name. </li>
      <li>leave blank if no extension. </li>
     </ul> </small>
  
  </div>
  <div class="form-group">* Date of Birth:
     
      <input type="date" class="form-control form-control-sm input-sm datepicker "  id="birtdate" name="datebirth" placeholder="Pick a date (Required)"  >
 
  </div>
  <div class="form-group">* Age:<input type="number"   class="form-control form-control-sm " id="txtAge" name="age" maxlength="5" min="18"></div>
  <div class="form-group">* Place of Birth:<input type="text" id="placebirth"  title="Enter your complete Place of Birth"  placeholder="(Required)" class="form-control form-control-sm " name="placebirth" maxlength="80"></div>
  <div class="form-group">
  * Sex:
    <div class="radio">
      <input type="radio"  name="sex" value="Male" id="sex_male"> <label for="sex_male">Male</label>&emsp;
      <input type="radio"  name="sex" value="Female" id="sex_female"> <label for="sex_female">Female</label>
    </div>
  </div>
  <hr/>
  <div class="form-group">
  * Status:
    <div class="radio ">
      <input type="radio" name="status"  value="Single" id="stats_single"> <label for="stats_single">Single</label>&emsp;
      <input type="radio" name="status"  value="Married" id="stats_married"> <label for="stats_married">Married</label>&emsp;
      <input type="radio" name="status"  value="Widow" id="stats_widow"> <label for="stats_widow">Widow</label>&emsp;
      <input type="radio" name="status"  value="Separated" id="stats_separated"> <label for="stats_separated">Separated</label>
    </div><hr class="" style="margin-top: 0.7px;margin-bottom: 1%;">
  </div>
  * Address:
  <div class="form-group">
    <input type="text" class="form-control form-control-sm "  title="Enter your complete Address"  placeholder="* Address" id="addressid" name="address" maxlength="50">
    <div style="height: 10px;"></div>

    <select  class="select2" id="district"  name="district" onchange="barangaylist();">
      <option value="" disabled selected>* Select a Cong. District (Required)</option>
      <option>District 1</option>
      <option>District 2</option>
      <option>District 3</option>
    </select><div style="height: 10px;"></div>

    <select  class="select2" id="barangay"  name="barangay">
        <option value="" disabled selected>* Select Barangay (Select district first)</option>
      </select>

  </div>
  <div class="form-row">
          <div class="col">
        <div class="form-group">* Religion:<input type="text" id="religionid"  title="Enter a correct Religion"  placeholder="(Required)" class="form-control form-control-sm " name="religion" maxlength="50"></div>
          </div>
        
          <div class="col">
        <div class="form-group">National ID:<input type="text" id="nationalid"  title="Enter your national ID"  placeholder="(if any)" class="form-control form-control-sm " name="nationalid" maxlength="50"></div>
  
          </div>
    </div>
    * Contact No.: <span id="errornumber"></span>
    <div class="form-row">
          <div class="col">
            <div class="input-group mb-2">
            <div class="input-group-prepend">
              <div class="input-group-text" id="mobilenoicon" style="border-color: gray;"><span class="fas fa-mobile-alt"></span></div>
            </div>
         <input type="text"   title="Mobile number must be 10 digits. Starts with 9" maxlength="10"  onkeypress='return event.charCode >= 48 && event.charCode <= 57' id="mobileno" placeholder="10 digits. Starts with 9" class="form-control form-control-sm " name="contact">
          </div>
          </div>
        
          <div class="col">
          <div class="input-group mb-2">
            <div class="input-group-prepend">
              <div class="input-group-text" id="telephonenoicon" style="border-color: gray;"><span class="fas fa-phone"></span></div>
            </div>
           <input type="text" title="Telephone no. (7 digits)"   class="form-control form-control-sm " placeholder="Telephone no. (7 digits)" name="telnumber" id="telephoneno" maxlength="7">
          </div>
          </div>
    </div>
    <center><h4>*Please type N/A for empty fields.</h4></center>
</div>
<div class="col-sm-6 p-3 border-left">
<div class="form-group">
  <div class="form-group">
  * Indigenous Culture:
  <?php
			if(strtolower($scholarship->id)=="3"){?>
				<div class="radio" >
					<input type="radio" name="indiradio" value="Yes" checked> Yes&emsp;
				</div>
			<?php
			}else{?>
				<div class="radio">
					<input type="radio" name="indiradio"  value="Yes" onclick="document.getElementById('tribu').disabled = false; "> Yes&emsp;
					<input type="radio" name="indiradio"  value="No" onclick="document.getElementById('tribu').disabled = true; document.getElementById('tribu').value = ''; $('#tribu').css('border-color', 'gray');"> No
				</div>
			<?php
			}
		?>
  </div>
  <div class="form-group">* Tribe:
		<?php
			if(strtolower($scholarship->id)=="3"){?>
				<select class="form-control form-control-sm gettxtval"  name="tribe" id="tribu">
					<option>Ata</option><option>Bagobo</option><option>Bagobo-Klata</option><option>Bagobo-Tagabawa</option><option>Mandaya</option><option>Matigsalug</option><option>Obu-Manobo</option><option>Tagabawa</option>
				</select>
			<?php
			}else{?>
				<select  class="select2"  name="tribe" id="tribu" disabled>
					<option value="" disabled selected>* Select a Tribe</option>
					<option>Ata</option><option>Bagobo</option><option>Bagobo-Klata</option><option>Bagobo-Tagabawa</option><option>Mandaya</option><option>Matigsalug</option><option>Obu-Manobo</option><option>Tagabawa</option>
				</select>
				<select hidden class="form-control form-control-sm" name="tribe" id="tribu">
					<option value=""></option>
				</select>
			<?php
			}
		?>
		</div>
  <div class="form-group">
  * Differently-Abled:
    <div class="radio">
      <input type="radio" name="diffabledradio"  value="Yes" onclick="document.getElementById('pungkol').readOnly = false;document.getElementById('pungkol').value = '';"> Yes&emsp;
      <input type="radio" name="diffabledradio"  value="No" onclick="document.getElementById('pungkol').readOnly = true; document.getElementById('pungkol').value = 'N/A';$('#pungkol').css('border-color', 'gray');"> No
    </div>
  </div>
  <div class="form-group">Type of Disability:<input type="text"  title="Enter a complete Type of Disability" id="pungkol" class="form-control form-control-sm " name="disability" maxlength="30" readonly required></div>
  <div class="form-group">* School intended to enroll in:
   
    <select class="select2"  id="schoolnames" name="schoolenroll">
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
  <div class="form-group">* Course intended to enroll in:
			<select  class="select2"   id="course" name="coursenroll" onchange="$('#fchildcourse').val($('#course option:selected').text())">
				<option value="" disabled selected>* Select course</option>
				<optgroup label="COLLEGE">
					<?php
					$courselist=$conn->query("SELECT * FROM tbl_course WHERE system='college' ORDER BY college ASC");
					if(mysqli_num_rows($courselist)>0){
						while($courserow=$courselist->fetch_array(MYSQLI_NUM)){?>
							<option value="<?php echo $courserow[0]; ?>"><?php echo $courserow[2]; ?></option>
							<?php
						}
					}else{?>
						<option value="" disabled>(No data found)</option>
						<?php
					}
					?>
				</optgroup>
				<optgroup label="TESDA">
					<?php
					$tesdarowlist=$conn->query("SELECT * FROM tbl_course WHERE system='tesda' ORDER BY college ASC");
					if(mysqli_num_rows($tesdarowlist)>0){
						while($tesdarow=$tesdarowlist->fetch_array(MYSQLI_NUM)){?>
							<option value="<?php echo $tesdarow[0]; ?>"><?php echo $tesdarow[2]; ?></option>
							<?php
						}
					}else{?>
						<option value="" disabled>(No data found)</option>
						<?php
					}
					?>
				</optgroup>
			?>
			</select>
		</div>
  <div class="form-group">
  * Employed:
    <div class="radio">
      <input type="radio" name="empedradio"  value="Yes" onclick="document.getElementById('emp').readOnly = false; document.getElementById('emp').value = '';document.getElementById('stu_income').readOnly = false; document.getElementById('stu_income').value = '';"> Yes&emsp;
      <input type="radio" name="empedradio"  value="No" onclick="document.getElementById('emp').readOnly = true; document.getElementById('emp').value = 'N/A';document.getElementById('stu_income').readOnly = true; document.getElementById('stu_income').value = '0';$('#emp').css('border-color', 'gray');$('#stu_income').css('border-color', 'gray');"> No
    </div>
  </div>
  <div class="form-group">Employer:<input type="text" title="Enter a complete name of Employer"    id="emp" class="form-control form-control-sm " name="employer" readOnly maxlength="50"></div>
  <div class="form-group">Student's Annual Income:<input type="text"  id="stu_income"  placeholder="0.00 (Optional)" class="form-control form-control-sm " name="income" maxlength="20" readOnly></div>
  <div class="form-group" id="scholarhip_id">
  * Are you a recipient of any other scholarship/grant with regard to this study?
    <div class="radio">
      <input type="radio" name="scholaradio"  value="Yes" onclick="document.getElementById('det').readOnly = false; document.getElementById('det').value = ''; "> Yes&emsp;
      <input type="radio" name="scholaradio"  value="No" onclick="document.getElementById('det').readOnly = true; document.getElementById('det').value = 'N/A';$('#det').css('border-color', 'gray');"> No
    </div>
    If YES, give details:
    <input type="text" id="det" title="Enter a complete details"   class="form-control form-control-sm "  name="details" readOnly maxlength="50">
  </div>
</div>
<center><h4>*Please type N/A for empty fields.</h4></center>
</div>
</div> 
<br>
<button class="btn btn-danger btn-sm" onclick="stepper.previous()"><i class="fas fa-backward"></i> Previous</button>
		<button class="btn btn-primary btn-sm" id="btnPersInfo" >Next Step <i class="fas fa-forward"></i></button>
		<button type="button" class="btn btn-default btn-sm float-right"   data-toggle="modal" data-dismiss="modal" data-target="#reviewinfo"><i class="fas fa-info-circle"></i> Review&nbsp;</button>
   
</div>