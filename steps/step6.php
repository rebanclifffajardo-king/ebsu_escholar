<div id="requirements-part" class="content" role="tabpanel" aria-labelledby="requirements-part-trigger">
<div class="container border shadow p-1 rounded col-sm-12" style="background-color: #4267b2;"><center><div style="text-shadow: 0.5px 0.5px 0.5px black;color: white;"><h4><span class="fas fa-users"></span> Requirements</h4></div></center></div><div style="height: 5px;"></div>
	Please attach files (pictures or PDF) of the required documents below. (<small>Kindly upload a good quality of picture as much as possible.</small>)
        <div id="viewdata"></div>
	 
		<!-- My Account requirements -->
	 
		<table class="table table-sm">
				<thead>
					<th>#</th>
					<th><b>List of requirements</b></th>
					<th>Pictures</th>
					<!---<th>Submitted</th>-->
				</thead>
				<tbody>
		  		<?php
				$req_arr = array("certofresidency","certofindigency","certofmoral");
				$i=1;
				$sql="SELECT * FROM tbl_scholarship_requirements WHERE scholarship_id='$form_id'"; // Get requirement list //
				$query=$conn->query($sql); // Get requirement list //
				while($row=$query->fetch_assoc()){
					$certofresidency= $row['certofresidency']=="yes"?"* Certificate of Residency":"";
					$certofindigency= $row['certofindigency']=="yes"?"* Cert. of Indigency or Cert. of Eligibility":"";
					$certofmoral= $row['certofmoral']=="yes"?"* Cert. Good Moral Character":"";
					$certoftaxparents= $row['certoftaxparents']=="yes"?"* ITR or Cert. of Tax Exemption of both parents":"";
					$certofaccreditation= $row['certofaccreditation']=="yes"?"* Cert. of Accreditation & Equivalency":"";
					$salnofparents= $row['salnofparents']=="yes"?"* SALN of the applicant's parent or guardian":"";
					
					$familydatasheet= $row['familydatasheet']=="yes"?"* Family Data sheet from CSSDO":"";
					$medcert= $row['medcert']=="yes"?"* Medical Certificate issued by a government hospital":"";
					$certoflawschool= $row['certoflawschool']=="yes"?"* Certificate from the medical or law school that the applicant has not availed of any scholarship grant offered by or administered by the school.":"";
					$swornstatement= $row['swornstatement']=="yes"?"* Sworn statement that the applicant has no parent or sibling who is already a grantee of any scholarship from the City government.":"";
					$philsatresult= $row['philsatresult']=="yes"?"* NMAT RESULT":"";
					$birthcert= $row['birthcert']=="yes"?"* Birth Certificate":"";
					$certofconfirmation= $row['certofconfirmation']=="yes"?"* Cert. of Confirmation from the NCIP":"";
					$recommendation= $row['recommendation']=="yes"?"* Recommendation from the Principal":"";
					$proofofenrollment= $row['proofofenrollment']=="yes"?"* Proof of enrollment":"";
					$certofadmission= $row['certofadmission']=="yes"?"* Cert. of admission from medical or law school.":"";
					$certofgwa= $row['certofgwa']=="yes"?"* Cert. of GWA.":"";
				
					if($certofresidency<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td id="certofresidency_rqrd"><?php echo $certofresidency; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="certofresidency" id="certofresidency" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a type="button" class="btn btn-light btn-sm float-right" id="btnprevcertres"> Preview </a>
						</td>
		  			</tr>
					<?php
					}
					if($certofindigency<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td id="certofindigency_rqrd"><?php echo $certofindigency; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="certofindigency" id="certofindigency" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"  placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevcertofind"> Preview </a>
						</td>
		  			</tr>
					  <?php
					}
					if($certofmoral<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td id="certofmoral_rqrd"><?php echo $certofmoral; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="certofmoral" id="certofmoral" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevcertofmoral"> Preview </a>
						</td>
		  			</tr>
					  <?php
					}
					if($certoftaxparents<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td id="certoftaxparents_rqrd"><?php echo $certoftaxparents; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="certoftaxparents" id="certoftaxparents" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevcertoftax"> Preview </a>
						</td>
		  			</tr>
					  <?php
					}
					if($certofaccreditation<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td id="certofaccreditation_rqrd"><?php echo $certofaccreditation; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="certofaccreditation" id="certofaccreditation" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevcertofaccr"> Preview </a>
						</td>
		  			</tr>
					  <?php
					}
					if($salnofparents<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td  id="salnofparents_rqrd"><?php echo $salnofparents; ?> <br/><small><i>Note: if this document is not applicable, please upload any document (pdf) as a proof that the parents are not employees of government</i></small></td>
		  				<td class="setreqimage">
						  <input type="file" name="salnofparents" id="salnofparents" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevsaln"> Preview </a>
						</td>
		  			</tr>
		  			<?php
					}
					if($familydatasheet<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td  id="familydatasheet_rqrd"><?php echo $familydatasheet; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="familydatasheet" id="familydatasheet" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevfamilydatasheet"> Preview </a>
						</td>
		  			</tr>
		  			<?php
					}
					if($medcert<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td  id="medcert_rqrd"><?php echo $medcert; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="medcert" id="medcert" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevmedcert"> Preview </a>
						</td>
		  			</tr>
		  			<?php
					}
				  if($certoflawschool<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td  id="certoflawschool_rqrd"><?php echo $certoflawschool; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="certoflawschool" id="certoflawschool" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevcertoflawschool"> Preview </a>
						</td>
		  			</tr>
		  			<?php
					}
				  if($swornstatement<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td  id="swornstatement_rqrd"><?php echo $swornstatement; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="swornstatement" id="swornstatement" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*">
						  <a class="btn btn-light btn-sm float-right" id="btnprevswornstatement"> Preview </a>
						</td>
		  			</tr>
		  			<?php
					}
  				if($philsatresult<>""){
					?>
		  			<tr class="setreqrow">
		  				<td><?php echo ($i++).'.'; ?></td>
		  				<td  id="philsatresult_rqrd"><?php echo $philsatresult; ?></td>
		  				<td class="setreqimage">
						  <input type="file" name="philsatresult" id="philsatresult" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						  <a class="btn btn-light btn-sm float-right" id="btnprevphilsatresult"> Preview </a>
						</td>
		  			</tr>
		  			<?php
					}
				if($birthcert<>""){
				?>
				<tr class="setreqrow">
					<td><?php echo ($i++).'.'; ?></td>
					<td  id="birthcert_rqrd"><?php echo $birthcert; ?></td>
					<td class="setreqimage">
						<input type="file" name="birthcert" id="birthcert" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						<a class="btn btn-light btn-sm float-right" id="btnprevbirthcert"> Preview </a>
					</td>
				</tr>
				<?php
				}	
			if($certofconfirmation<>""){
				?>
				<tr class="setreqrow">
					<td><?php echo ($i++).'.'; ?></td>
					<td  id="certofconfirmation_rqrd"><?php echo $certofconfirmation; ?></td>
					<td class="setreqimage">
						<input type="file" name="certofconfirmation" id="certofconfirmation" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						<a class="btn btn-light btn-sm float-right" id="btnprevcertofconfirmation"> Preview </a>
					</td>
				</tr>
				<?php
				}	
			if($recommendation<>""){
				?>
				<tr class="setreqrow">
					<td><?php echo ($i++).'.'; ?></td>
					<td  id="recommendation_rqrd"><?php echo $recommendation; ?></td>
					<td class="setreqimage">
						<input type="file" name="recommendation" id="recommendation" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						<a class="btn btn-light btn-sm float-right" id="btnprevrecommendation"> Preview </a>
					</td>
				</tr>
				<?php
				}	
		if($proofofenrollment<>""){
				?>
				<tr class="setreqrow">
					<td><?php echo ($i++).'.'; ?></td>
					<td  id="proofofenrollment_rqrd"><?php echo $proofofenrollment; ?></td>
					<td class="setreqimage">
						<input type="file" name="proofofenrollment" id="proofofenrollment" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						<a class="btn btn-light btn-sm float-right" id="btnprevproofofenrollment"> Preview </a>
					</td>
				</tr>
				<?php
				}	
		if($certofadmission<>""){
				?>
				<tr class="setreqrow">
					<td><?php echo ($i++).'.'; ?></td>
					<td  id="certofadmission_rqrd"><?php echo $certofadmission; ?></td>
					<td class="setreqimage">
						<input type="file" name="certofadmission" id="certofadmission" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						<a class="btn btn-light btn-sm float-right" id="btnprevcertofadmission"> Preview </a>
					</td>
				</tr>
				<?php
				}	
		if($certofgwa<>""){
				?>
				<tr class="setreqrow">
					<td><?php echo ($i++).'.'; ?></td>
					<td  id="certofgwa_rqrd"><?php echo $certofgwa; ?></td>
					<td class="setreqimage">
						<input type="file" name="certofgwa" id="certofgwa" onchange="validateimage(this)" class="border border-secondary rounded shadow inputfile"   placeholder="Attached photo/pdf" accept="image/*,.pdf">
						<a class="btn btn-light btn-sm float-right" id="btnprevcertofgwa"> Preview </a>
					</td>
				</tr>
				<?php
				}	




		  		}

		  		?>
		  		 
		  		</tbody>
			</table>
			     <div id="statusResponse" style="float:right;"></div>
		 
				 <button class="btn btn-danger btn-sm" onclick="stepper.previous()"><i class="fas fa-backward"></i> Previous</button>
		<button type="button" class="btn btn-default btn-sm "   data-toggle="modal" data-dismiss="modal" data-target="#reviewinfo"><i class="fas fa-info-circle"></i> Review&nbsp;</button>
		<button class="btn btn-primary float-right btn-sm" id="btnsubmitreq">Submit <i class="fas fa-paper-plane"></i> </button>
		
</div>
