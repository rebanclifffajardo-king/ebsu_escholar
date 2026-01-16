<div id="education-part" class="content" role="tabpanel" aria-labelledby="education-part-trigger">
<div class="form-group ">
			<div class="container border shadow p-1 rounded col-sm-12" style="background-color: #4267b2;"><center><div style="color: white;"><h4><span class="fas fa-school"></span> Educational Background</h4></div></center></div><div style="height: 5px;"></div>
			<div style="overflow-x: auto; overflow-y: hidden;">
			<table class="table table-bordered text-nowrap" >
				<thead class="thead-light">
					<tr>
						<th rowspan="2" scope="col" class="border">Level</th>
						<th rowspan="2" scope="col" width="20%" class="border">NAME OF SCHOOL <br> (Write in Full)</th>
						<th rowspan="2" scope="col" class="border">DEGREE / COURSE</th>
						<th colspan="2" scope="col" style="font-size: 14px;">INCLUSIVE DATES OF ATTENDANCE</th>
						<th rowspan="2" scope="col" class="border">ACADEMIC HONORS  RECEIVED</th>
					</tr>
					<tr>
						<th align="center" width="12%" class="border">From</th>
						<th align="center" width="12%" class="border">To</th>
					</tr>
				</thead>
					<tbody>
						<tr>
							<th scope="row">* Elementary</th>
							<td><input type="text" id="elemschool" title="Enter a complete name of School" pattern="[a-zA-Z0-9-. ]{5,}" class="form-control form-control-sm " placeholder="(Required)" name="elem_school" maxlength="80" ></td>
							<td><input type="text" id="elemdeg" value="N/A" class="form-control form-control-sm  " placeholder="(Optional)" name="elem_degree" maxlength="50"></td>
							<td><input type="number" id="elemfrom"  title="Invalid year (from)" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm " placeholder="(Required)" name="elemfrom" ></td>
							<td><input type="number" id="elemto"  title="Invalid year (to)" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm " placeholder="(Required)" name="elemto" ></td>
							<td><input type="text" id="elemacad" class="form-control form-control-sm  " placeholder="(Optional)" name="elem_academic" maxlength="20"></td>
						</tr>
						<tr>
							<th scope="row">* Junior High School</th>
							<td><input type="text" id="secondschool" title="Enter a complete name of School" pattern="[a-zA-Z0-9-. ]{5,}" class="form-control form-control-sm " placeholder="(Required)" name="secondary_school" maxlength="80" ></td>
							<td><input type="text" id="seconddeg"  value="N/A"  placeholder="(Optional)" class="form-control form-control-sm " name="secondary_degree"></td>
							<td><input type="number" id="secondfrom"  title="Invalid year (from)" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm " placeholder="(Required)" name="secondaryfrom" ></td>
							<td><input type="number" id="secondto"  title="Invalid year (to)" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm " placeholder="(Required)" name="secondaryto" ></td>
							<td><input type="text" id="secondacad" class="form-control form-control-sm  " placeholder="(Optional)" name="secondary_academic" maxlength="20"></td>

						</tr>
						<tr>
							<th scope="row">* Senior High School</th>
							<td><input type="text" id="vocschool" title="Enter a complete name of School" pattern="[a-zA-Z0-9-. ]{5,}" class="form-control form-control-sm " placeholder="(Required)" name="tertiary_school" maxlength="80" ></td>
							<td><input type="text" id="vocdeg" class="form-control form-control-sm " placeholder="(GAS/HUMSS/ABM/STEM/TVL)" name="tertiary_degree"></td>
							<td><input type="number" id="vocfrom"  title="Invalid year (from)" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm " placeholder="(Required)" name="tertiaryfrom" ></td>
							<td><input type="number" id="vocto"  title="Invalid year (to)" maxlength="10" onkeypress='return event.charCode >= 48 && event.charCode <= 57' class="form-control form-control-sm  " placeholder="(Required)" name="tertiaryto" ></td>
							<td><input type="text" id="vocacad" class="form-control form-control-sm  " placeholder="(Optional)" name="tertiary_academic" maxlength="20"></td>
						</tr>
					</tbody>
			</table>
			<center><h4>*Please type N/A for empty fields.</h4></center>
				</br>
			</div>
		</div>	
		<button class="btn btn-danger btn-sm" onclick="stepper.previous()"><i class="fas fa-backward"></i> Previous</button>
		<button class="btn btn-primary btn-sm" id="btnEdBg" >Next Step <i class="fas fa-forward"></i> </button>
		<button type="button" class="btn btn-default btn-sm float-right"   data-toggle="modal" data-dismiss="modal" data-target="#reviewinfo"><i class="fas fa-info-circle"></i> Review&nbsp;</button>
   
</div>