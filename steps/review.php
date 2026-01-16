 
  <div class="modal fade" id="reviewinfo" style="overflow-y: scroll;">
    <div class="modal-dialog modal-lg shadow">
       <div class="modal-content shadow">
          <div class="modal-header">
            <h5 class="modal-title">Review Application</h5>
            <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body" id="reviewinfo">
              <div class="border col-sm-3 rounded shadow" style="padding: 3px 3px;background-color: #00b300;color: white;text-shadow: 0.5px 0.5px 0.5px black;font-size: 18px;"><b>&nbsp;General Average: <span id="Get_avg"></span></b></div><div style="height: 5px;"></div>
                <CENTER><h5 style="background-color: #4267b2; padding: 3px 3px; color: white;text-shadow: 0.5px 0.5px 0.5px black;"><b><span class="glyphicon glyphicon-user"></span> PERSONAL INFORMATION</b></h5></CENTER><br>
                <div class="row">
                  <div class="col-sm-6">
                   <div style="overflow: auto;">
                    <table class="table table-stripped table-sm" border="0" style="font-size: 15px;">
                      <tr>
                        <th scope="row" style="text-align: left;" width="58%">Fullname&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td ><span class="setval" id="rev_lastname"></span>, <span class="setval" id="rev_firstname"></span> <span class="setval" id="rev_middlename"></span> <span class="setval" id="rev_extension"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Date of Birth &emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_bdate"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Age &nbsp; &nbsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_age"></span></td>
                    </tr>
                     <tr>
                       <th scope="row" style="text-align: left;" width="58%">Place of Birth &nbsp; &emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_bplace"></span></td>
                    </tr>
                     <tr>
                       <th scope="row" style="text-align: left;" width="58%">Gender &nbsp;&nbsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span id="setgender"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Status &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span id="setstatus"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Address &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_address"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Cong. District &nbsp; &emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_district"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Barangay &nbsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_barangay"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Religion &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_religion"></span></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Contact No. &emsp; &emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="glyphicon glyphicon-phone"> </span><span class="setval" id="rev_mobile"></span><br><span class="glyphicon glyphicon-phone-alt"> </span><span class="setval" id="rev_telephone"></span></td>
                    </tr>
                     <tr>
                       <th scope="row" style="text-align: left;" width="58%">Indigenous Culture &nbsp; &nbsp;&emsp;:</th>
                       <td><span id="Indigenous"></td>
                      <tr><th scope="row" style="text-align: left;" width="58%">Tribe &nbsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                      <td><span class="setval" id="rev_tribe"></td></tr>
                    </tr>
                    </table>
                  </div></div>
                  
                  <div class="col-sm-6">
                     <div style="overflow: auto;">
                    <table class="table table-stripped table-sm" border="0" style="font-size: 15px;">
                       <tr>
                        <th scope="row" style="text-align: left;" width="70%">Differently-Abled&emsp;&emsp;&nbsp; &emsp; &emsp;&emsp;:</th>
                        <td><span id="Differently-Abled"></td>
                       <tr><th scope="row" style="text-align: left;" width="58%">Type of Disability&nbsp; &emsp; &emsp;&emsp;&emsp;&emsp;:</th> 
                      <td><span class="setval" id="rev_disability"></td></tr>
                     </tr>
                     <tr>
                       <th scope="row" style="text-align: left;" width="58%">School attented to enroll in&emsp;:</th>
                       <td><span class="setval" id="rev_school"></td>
                    </tr>
                    <tr>
                       <th scope="row" style="text-align: left;" width="58%">Course attented to enroll in&emsp;:</th>
                       <td><span class="setval" id="rev_course"></td>
                    </tr>
                     <tr>
                        <th scope="row" style="text-align: left;" width="70%">Employed&emsp;&emsp;&nbsp; &emsp; &emsp;&emsp;&emsp;&emsp;&emsp;&nbsp;:</th>
                        <td><span id="Employed"></td>
                       <tr><th scope="row" style="text-align: left;" width="58%">Employer&emsp;&emsp;&nbsp; &emsp; &emsp;&emsp;&emsp;&emsp;&emsp; &nbsp;:</th>
                      <td><span class="setval" id="rev_employer"></td></tr>
                     </tr>
                     <tr>
                       <th scope="row" style="text-align: left;" width="58%">Student's Annual Income&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_student_income"></td>
                    </tr>
                     <tr>
                        <th scope="row" style="text-align: left;" width="70%">Are you a recipient of any other scholarship/grant with regard to this study?</th>
                        <td><br><span id="Scholarship"></td>
                       <tr><th scope="row" style="text-align: left;" width="58%">If YES, give details&emsp;&emsp;&nbsp; &emsp; &emsp;:</th> 
                      <td><span class="setval" id="rev_scholarship"></td></tr>
                     </tr>
                    </table>
                  </div> 


              </div>

                </div>

                <CENTER><h5 style="background-color: #4267b2; padding: 3px 3px; color: white;text-shadow: 0.5px 0.5px 0.5px black;"><b><span class="glyphicon glyphicon-education"></span> EDUCATIONAL BACKGROUND</b></h5></CENTER>
                <div style="overflow: auto;">
                  <table class="table table-stripped table-sm" border="0">
        <thead class="thead-light">
          <tr>
            <th rowspan="2" scope="col">Level</th>
            <th rowspan="2" scope="col">NAME OF SCHOOL <br> (Write in Full)</th>
            <th rowspan="2" scope="col">DEGREE / COURSE <br> (Write in Full)</th>
            <th colspan="2" scope="col">INCLUSIVE DATES OF ATTENDANCE</th>
            <th rowspan="2" scope="col">ACADEMIC HONORS  RECEIVED</th>
          </tr>
          <tr>
            <th align="center" width="14%">From</th>
            <th align="center" width="14%">To</th>
          </tr>
        </thead>
          <tbody>
            <tr>
              <th scope="row">Elementary</th>
              <td><span class="setval" id="rev_elem_school"></td>
              <td><span class="setval" id="rev_elem_degree"></td>
              <td><span class="setval" id="rev_elem_from"></td>
              <td><span class="setval" id="rev_elem_to"></td>
              <td><span class="setval" id="rev_elem_acad"></td>
            </tr>
            <tr>
              <th scope="row">Junior High School</th>
              <td><span class="setval" id="rev_sec_school"></td>
              <td><span class="setval" id="rev_sec_degree"></td>
              <td><span class="setval" id="rev_sec_from"></td>
              <td><span class="setval" id="rev_sec_to"></td>
              <td><span class="setval" id="rev_sec_acad"></td>
            </tr>
            <tr>
              <th scope="row">Senior High School</th>
              <td><span class="setval" id="rev_voc_school"></td>
              <td><span class="setval" id="rev_voc_degree"></td>
              <td><span class="setval" id="rev_voc_from"></td>
              <td><span class="setval" id="rev_voc_to"></td>
              <td><span class="setval" id="rev_voc_acad"></td>
            </tr>
          </tbody>
      </table>
                  
                </div>

                <CENTER><h5 style="background-color: #4267b2; padding: 3px 3px; color: white;text-shadow: 0.5px 0.5px 0.5px black;"><b><span class="glyphicon glyphicon-user" style="font-size: 18px;"></span><span class="glyphicon glyphicon-user" style="font-size: 14px;"></span> PARENT'S CONFIDENTIAL STATEMENT</b></h5></CENTER>
                <div class="row">
                  <div class="col-sm-6">
                    <h6 style="background-color: #DCDCDC; padding: 3px 3px;"><img src="img/default/body/father.png" width=25 height=25><b>FATHER</b></h6>
                    <div style="overflow: auto;">
                    <table class="table table-stripped table-sm" border="0" style="font-size: 15px;">
                      <tr>
                        <th scope="row" style="text-align: left;" width="58%">Status&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span id="F_Status"></td>
                        <tr>
                        <th scope="row" style="text-align: left;" width="58%">Name&emsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval"  id="rev_f_name"></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Address&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_f_address"></td>
                    </tr>
                      <tr>
                        <th scope="row" style="text-align: left;" width="58%">Occupation&emsp;&nbsp; &emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_f_occup" ></td>
                    </tr>
                     <tr>
                        <th scope="row" style="text-align: left;" width="58%">Educational Attainment &nbsp; :</th>
                       <td><span class="setval"  id="rev_f_educ" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Annual Salaries &emsp; &emsp;&emsp;&emsp;:</th>
                       <td><span class="setval"  id="rev_f_annual" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Share&emsp;&emsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval"  id="rev_f_share" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Other Debts&emsp; &emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval"  id="rev_f_debt" ></td>
                    </tr>
                    </tr>
                   <tr>
                        <th scope="row" style="text-align: left;" width="58%"></th>
                       <td><br></td>
                    </tr>
                    <tr>

                        <th scope="row" style="text-align: left;" width="58%"><span class="glyphicon glyphicon-home"></span> Home&nbsp; &emsp; &emsp; &emsp;&emsp;&emsp;&emsp;&nbsp;:</th>
                       <td><span id="Home"></td>
                       <tr><th scope="row" style="text-align: left;" width="58%">Year Purchased&emsp; &emsp;&emsp;&emsp;:</th>
                      <td><span id="YearPurchased"></td></tr>
                      <tr><th scope="row" style="text-align: left;" width="58%">Price&emsp;&emsp;&nbsp; &emsp; &emsp;&emsp;&emsp;&emsp;&emsp; &nbsp;:</th>                  
                      <td><span id="Pricehome"></td></tr>                       
                       <tr><th scope="row" style="text-align: left;" width="58%">Amount Monthly&emsp;&emsp;&emsp;&nbsp;:</th>
                        <td><span id="Rentedprice"></td></tr>                 
                    </tr>
                    </table></div>
                  </div>
                  <div class="col-sm-6">
                    <h6 style="background-color: #DCDCDC; padding: 3px 3px;"><img src="img/default/body/mother.png" width=25 height=25><b>MOTHER</b></h6>
                    <div style="overflow: auto;">
                <table class="table table-stripped table-sm" border="0" style="font-size: 15px;">
                      <tr>
                        <th scope="row" style="text-align: left;" width="58%">Status&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                        <td><span id="M_Status"></td>
                        <tr>
                        <th scope="row" style="text-align: left;" width="58%">Name&emsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval"  id="rev_m_name" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Address&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval"  id="rev_m_address" ></td>
                    </tr>
                      <tr>
                        <th scope="row" style="text-align: left;" width="58%">Occupation&emsp;&nbsp; &emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_m_occup" ></td>
                    </tr>
                     <tr>
                        <th scope="row" style="text-align: left;" width="58%">Educational Attainment &nbsp; :</th>
                       <td><span class="setval" id="rev_m_educ" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Annual Salaries &emsp; &emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_m_annual" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Share&emsp;&emsp; &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_m_share" ></td>
                    </tr>
                    <tr>
                        <th scope="row" style="text-align: left;" width="58%">Other Debts&emsp; &emsp;&emsp;&emsp;&emsp;&emsp;:</th>
                       <td><span class="setval" id="rev_m_debt" ></td>
                    </tr>
                    </tr>                    
                    </table></div>
                  </div>
                </div>
                 <center><h6 style="background-color: #DCDCDC; padding: 3px 3px;"><img src="img/default/body/children.png" width=28 height=24><b>CHILDREN</b></h6></center>
        <div id="childrenp">
        <table class="table table-sm" id="reviewtbl" >
          <thead class="thead-light">
            <tr>
              <th>Name</th>
              <th>Age</th>
              <th>Course&Year</th>
              <th>Occupation</th>
            </tr>
          </thead>
          <tbody  id="childtbody">
      
          </tbody>
        </table>
        </div>

          </div>
          <div class="modal-footer">
      <!--      <button type="button" class="btn btn-outline-primary btn-sm buttonsubmit shadow" onclick="$('#submitbtn').click();" ><span class="glyphicon glyphicon-send"></span> Submit</button> -->
            <button class="btn btn-outline-danger tn-primary btn-sm buttonsubmit shadow" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove"></span> Close</button>
          </div>
        </div>
    </div>
  </div>
 



