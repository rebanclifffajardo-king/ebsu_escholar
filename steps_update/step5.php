<div id="children-part" class="content" role="tabpanel" aria-labelledby="children-part-trigger">
<div class="container border shadow p-1 rounded col-sm-12" style="background-color: #4267b2;"><center><div style="text-shadow: 0.5px 0.5px 0.5px black;color: white;"><h4><span class="fas fa-users"></span> Children/Siblings</h4></div></center></div><div style="height: 5px;"></div>
		
	<div style="overflow-x: auto; max-height: 300px;" id="msg" class="border rounded">
		<table class="table table-bordered text-nowrap"   id="dataTable">
			<thead class="thead-light" style="background-color: skyblue;">
				<tr>
					<th   scope="col" class="border">SIBLING NAME <br/> (Lastname, Firstname)</th>
					<th scope="col" class="border">AGE</th>
					<th scope="col" class="border">COURSE / YEAR GRADUATED</th>
					<th scope="col" class="border">OCCUPATION</th>
					<th scope="col" class="border"></th>
				</tr>
			</thead>
				<tbody>
					<?php
					$x=1;
					$num=0;?>
							 
					<?php
					while($row = mysqli_fetch_assoc($query_children)){

					$applicant->childname =  $row["name"];
					$applicant->childage =  $row["age"];
					$applicant->childcourseyr =  $row["courseandyear"];
					$applicant->childoccupation =  $row["occupation"];
					?>		
					<tr >
					<td><input type="text" class="form-control form-control-sm gettxtvalchild" title="Only letters and Enter the full name of Children" pattern="[a-zA-Z .]{5,}" value="<?php  echo $applicant->childname;?>" name="childname[]" maxlength="50" ></td>
						<td width="10%"><input type="number"   class="form-control form-control-sm gettxtvalchild" name="childage[]"  id="childage" maxlength="5" value="<?php  echo $applicant->childage;?>"></td>
						<td><input type="text" pattern="[a-zA-Z0-9 -./ ]{2,}" class="form-control form-control-sm gettxtvalchild" name="childcourseyr[]" maxlength="50"  id="fchildcourse" value="<?php  echo $applicant->childcourseyr;?>"></td>
						<td><input type="text" pattern="[a-zA-Z0-9-. ]{2,}" class="form-control form-control-sm gettxtvalchild" id="childrow" name="childoccupation[]" maxlength="30" value="<?php  echo $applicant->childoccupation;?>" ></td>
						<td><a href="#" id="btnRemove" class="btn btn-danger btn-xs"> <i class="fas fa-times"></i></td>
					
					</tr>
					<?php
						} 
						?>
				</tbody>
		</table>
	</div>
	
				&ensp;<button  type="button" id="btnAddRow" class="btn btn-outline-primary tn-primary btn-sm" style="margin-top: 10px;"><span class="fas fa-plus"></span> Add rows</button>
				<center><h4>*Please type N/A for empty fields.</h4></center>
<br/><br/>
 
<button class="btn btn-danger btn-sm" onclick="stepper.previous()"><i class="fas fa-backward"></i> Previous</button>
		<button class="btn btn-success btn-sm" id="btnChildrenSave"  >Save Changes <i class="fas fa-save ml-1"></i> </button>
		<button class="btn btn-primary btn-sm" id="btnChildren">Next Step <i class="fas fa-forward"></i> </button>
		<button type="button" class="btn btn-default btn-sm float-right"   data-toggle="modal" data-dismiss="modal" data-target="#reviewinfo"><i class="fas fa-info-circle"></i> Review&nbsp;</button>
   
	
</div>