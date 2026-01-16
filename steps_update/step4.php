     
<div id="parentdetails-part" class="content" role="tabpanel" aria-labelledby="parentdetails-part-trigger">
<div class="container border shadow p-1 rounded col-sm-12" style="background-color: #4267b2;"><center><div style="text-shadow: 0.5px 0.5px 0.5px black;color: white;"><h4><span class="fas fa-user-friends" style="font-size: 22px;" ></span> Parent's Confidential Statement</h4></div></center></div>
	<div class="row ">
	<div class="col-sm-6 p-3 border ">
		<h5 class="border-bottom " style="text-shadow: 0.5px 0.5px 0.5px silver;"><img src="img/default/body/father.png" width=28 height=28><b>* FATHER</b></h5>
		<div class="radio">
				<input type="radio" name="flivingradio"   <?php echo ($applicant->flivingradio=='Living')?'checked':''; ?>  value="Living" onclick="enable_disablefather('Living')"> Living &emsp;
				<input type="radio" name="flivingradio"  <?php echo ($applicant->flivingradio=='Deceased')?'checked':''; ?> value="Deceased" onclick="enable_disablefather('Deceased')"> Deceased
		</div>
		<div id="fclass">
		<div class="form-group">* Name:<input type="text" id="f_name" title="Only letters and Enter the full name of your father" pattern="[a-zA-Z .]{5,}" class="form-control form-control-sm  setfathernonvalue" name="fatherName" readOnly maxlength="50" value="<?php echo $applicant->f_name; ?>"> </div>
		<div class="form-group">* Address:<input type="text" id="f_address" title="Enter the complete Address of your father" pattern="[a-zA-Z0-9-., ]{5,}" class="form-control form-control-sm  setfathernonvalue" name="faddress" readOnly maxlength="80" value="<?php echo $applicant->f_address; ?>"></div>
		<div class="form-group">Occupation:<input type="text" title="Enter a complete name of Occupation" pattern="[a-zA-Z0-9-. ]{2,}" placeholder="(Optional)" id="f_occupation" class="form-control form-control-sm  setfathernonvalue" name="foccupation"  readOnly maxlength="30" value="<?php echo $applicant->f_occupation; ?>"></div>
		<div class="form-group">Educational Attainment:<input type="text" title="Enter a complete details of Educational Attainment" pattern="[a-zA-Z0-9-. ]{2,}" placeholder="(Optional)" id="f_education" class="form-control form-control-sm  setfathernonvalue" name="fattainment"  readOnly maxlength="30" value="<?php echo $applicant->f_education; ?>"></div>
		<div class="form-group">Annual Salaries/Wages:<input type="text" id="f_salary"  placeholder="(Optional)" class="form-control form-control-sm  setfathernonvalue" name="fwages"  readOnly maxlength="20" value="<?php echo $applicant->f_salary; ?>"></div>
		<div class="form-group">If you own a business (Your share):<input type="text" title="Enter a complete details of share" pattern="[a-zA-Z0-9 ]{2,}" placeholder="(Optional)" id="f_share" class="form-control form-control-sm  setfathernonvalue" name="fshare" readOnly maxlength="20" value="<?php echo $applicant->f_share; ?>"></div>
		<div class="form-group">Other Debts:<input type="text" id="f_debts" title="Enter a complete details of Debts" pattern="[a-zA-Z0-9 ]{2,}" placeholder="(Optional)" class="form-control form-control-sm  setfathernonvalue" name="fdebts" readOnly maxlength="30"  value="<?php echo $applicant->f_debts; ?>"></div>
		<center><h4>*Please type N/A for empty fields.</h4></center>
		</div>
</div>
<div class="col-sm-6 p-3 border">
		<h5 class="border-bottom " style="text-shadow: 0.5px 0.5px 0.5px silver;"><img src="img/default/body/mother.png" width=28 height=28><b> * MOTHER</b></h5>
		<div class="radio">
				<input type="radio" name="mlivingradio"  <?php echo ($applicant->mlivingradio=='Living')?'checked':''; ?> value="Living" onclick="enable_disablemother('Living')"> Living &emsp;
				<input type="radio" name="mlivingradio"  <?php echo ($applicant->mlivingradio=='Deceased')?'checked':''; ?> value="Deceased" onclick="enable_disablemother('Deceased')"> Deceased
		</div>
		<div id="mclass">
		<div class="form-group">* Name:<input type="text" title="Only letters and Enter the full name of your mother" pattern="[a-zA-Z .]{5,}" id="m_name" class="form-control form-control-sm  setmothernonvalue" name="motherName" maxlength="50" readOnly required value="<?php echo $applicant->m_name; ?>"></div>
		<div class="form-group">* Address:<input type="text" title="Enter the complete Address of your mother" pattern="[a-zA-Z0-9-., ]{5,}" id="m_address" class="form-control form-control-sm  setmothernonvalue" name="maddress" maxlength="80" readOnly required value="<?php echo $applicant->m_address; ?>"></div>
		<div class="form-group">Occupation:<input type="text" title="Enter a complete name of Occupation" pattern="[a-zA-Z0-9-. ]{2,}" placeholder="(Optional)" id="m_occupation" class="form-control form-control-sm  setmothernonvalue" name="moccupation" readOnly maxlength="30" value="<?php echo $applicant->m_occupation; ?>"></div>
		<div class="form-group">Educational Attainment:<input type="text" title="Enter a complete details of Educational Attainment" pattern="[a-zA-Z0-9-. ]{2,}" placeholder="(Optional)" id="m_education" class="form-control form-control-sm  setmothernonvalue" name="mattainment" readOnly maxlength="30" value="<?php echo $applicant->m_education; ?>"></div>
		<div class="form-group">Annual Salaries/Wages:<input type="text"  placeholder="(Optional)" id="m_salary" placeholder="0.00" class="form-control form-control-sm  setmothernonvalue" name="mwages" readOnly maxlength="20"  value="<?php echo $applicant->m_salary; ?>"></div>
		<div class="form-group">If you own a business (Your share):<input type="text" title="Enter a complete details of share" pattern="[a-zA-Z0-9 ]{2,}" placeholder="(Optional)" id="m_share" class="form-control form-control-sm  setmothernonvalue" name="mshare" readOnly maxlength="20"  value="<?php echo $applicant->m_share; ?>"></div>
		<div class="form-group">Other Debts:<input type="text" title="Enter a complete details of Debts" pattern="[a-zA-Z0-9 ]{2,}" placeholder="(Optional)" id="m_debts" class="form-control form-control-sm  setmothernonvalue" name="mdebts" readOnly maxlength="30" value="<?php echo $applicant->m_debts; ?>"></div>
		<center><h4>*Please type N/A for empty fields.</h4></center>
	</div>
		
</div>

<div class="col-sm-6 p-3">
	<div class="form-group border border p-3 rounded"><h6 style="text-shadow: 0.5px 0.5px 0.5px silver;"><span class="fas fa-home"></span><b> *  Home:</b></h6>
			<div class="radio">
				<div class="form-inline" style="margin:10px 0px;">
					<input type="radio" name="homeradio"   <?php echo ($applicant->homeradio=='Owned')?'checked':''; ?> value="Owned" onclick="document.getElementById('ypurchased').readOnly = false;document.getElementById('homeprice').readOnly = false;document.getElementById('amountrent').readOnly = true;document.getElementById('amountrent').value = 'N/A';document.getElementById('ypurchased').value = '';document.getElementById('homeprice').value = '';$('#amountrent').css('border-color','gray');">&nbsp;Owned&nbsp;
					<input type="text" id="ypurchased" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm col-sm-4 mr-2" placeholder="Year Purchased" name="hpurchase" readOnly required  value="<?php echo $applicant->ypurchased; ?>">
					<input type="text" id="homeprice"  class="form-control form-control-sm col-sm-4 " placeholder="Price" name="hprice" maxlength="20" readOnly required  value="<?php echo $applicant->homeprice; ?>" >
				</div>
				<div class="form-inline">
					<input type="radio" name="homeradio" <?php echo ($applicant->homeradio=='Rented')?'checked':''; ?> value="Rented" onclick="document.getElementById('amountrent').readOnly = false;document.getElementById('ypurchased').readOnly = true;document.getElementById('homeprice').readOnly = true;document.getElementById('ypurchased').value = 'N/A';document.getElementById('homeprice').value = 'N/A';document.getElementById('amountrent').value = '';$('#ypurchased').css('border-color','gray');$('#homeprice').css('border-color','gray');">&nbsp;Rented&nbsp;
					<input type="text" id="amountrent"  class="form-control form-control-sm col-sm-4 " placeholder="Amount of monthly rent" name="ramount" maxlength="20" readOnly required value="<?php echo $applicant->amountrent; ?>" >
				</div>
			</div>
		</div>
</div>
</div>
		<button class="btn btn-danger btn-sm" onclick="stepper.previous()"><i class="fas fa-backward"></i> Previous</button>
		<button class="btn btn-success btn-sm" id="btnParentSave"  >Save Changes <i class="fas fa-save ml-1"></i> </button>
		<button class="btn btn-primary btn-sm" id="btnParent">Next Step <i class="fas fa-forward"></i> </button>
		<button type="button" class="btn btn-default btn-sm float-right"   data-toggle="modal" data-dismiss="modal" data-target="#reviewinfo"><i class="fas fa-info-circle"></i> Review&nbsp;</button>
   
</div>