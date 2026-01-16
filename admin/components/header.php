 
<aside class="main-sidebar sidebar-light-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">eScholar</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      

    <!--
        <div class="form-group" >
                      <label>Type of Scholarship</label>
                      <select  id="scholarship" class="custom-select select2 " >
                         <option value="all">All Programs</option>
                          <?php 
                          $sql = "SELECT id,title FROM tbl_scholarship";
                          $query = $conn->query($sql);
                          while($row = $query->fetch_assoc()){
                            $id = $row['id'];
                            $title = $row['title'];
                          ?>
                            <option value="<?php echo $id ?>"><?php echo $title ?></option>
                            <?php
                          }
                            ?>
                      </select>
           </div>
   -->
                      

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="#" class="nav-link"> 
              <p>
                Type of Scholarship
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
            <li class="nav-item">
                <a href="index.php?scholarid=all" class="nav-link">
                  <p>All Programs</p>
                </a>
              </li>
            <?php 
              $sql = "SELECT id,title FROM tbl_scholarship";
              $query = $conn->query($sql);
              while($row = $query->fetch_assoc()){
                $id = $row['id'];
                $title = $row['title'];
              ?>
               <li class="nav-item">
                <a href="<?php echo $link; ?>?scholarid=<?php echo $id; ?>" class="nav-link">
                  <p><?php echo $title ?></p>
                </a>
              </li>
                
                <?php
              }
                ?>
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link"> 
               <p>
              Filter by Column
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview  mt-3">
               <li class="nav-item">
               <div class="form-group" >
                  <select  id="seldistrict" class="custom-select select2"   >
                  <option value="all"> Select District</option>
                  <option value="all"> All Districts</option>
                    <?php 
                        $sql = "SELECT * FROM tbl_districtbarangay GROUP BY District";
                        $query = $conn->query($sql);
                        while($row = $query->fetch_assoc()){ 
                          $District = $row['District']; 
                        ?>
                        <option value="<?php echo $District; ?>" <?php echo (isset($_GET['district']) && $_GET['district']==$District)?'selected':''; ?>  ><?php echo $District; ?></option>
                      <?php
                    }
                      ?>
                  </select>   
                </div> 
               <div class="form-group" >     
                <select  id="selbarangay" class="custom-select select2" >
                    <option value="all">Select Barangay</option>
                    <option value="all"> All Barangays</option>
                    <?php 
                        $sql = "SELECT * FROM tbl_districtbarangay";
                        $query = $conn->query($sql);
                        while($row = $query->fetch_assoc()){
                          $Id = $row['Id']; 
                          $Barangay = $row['Barangay'];
                        ?>
                        <option value="<?php echo $Id; ?>" <?php echo (isset($_GET['barangay']) && $_GET['barangay']==$Id)?'selected':''; ?>   ><?php echo $Barangay; ?></option>
                      <?php
                    }
                      ?>
                </select>      
               </div> 
                <div class="form-group" >
                    <select  id="seltribe" class="custom-select select2" >
                        <option value="all">Select Tribe</option> 
                        <option value="all"> All Tribes</option>
                      <?php 
                          $sql = "SELECT tribe FROM tbl_applicant_personal_info WHERE tribe<>'' GROUP BY tribe ";
                          $query = $conn->query($sql);
                          while($row = $query->fetch_assoc()){ 
                            $tribe = $row['tribe'];
                          ?>
                          <option value="<?php echo $tribe; ?>" <?php echo (isset($_GET['tribe']) && $_GET['tribe']==$tribe)?'selected':''; ?>   ><?php echo $tribe; ?></option>
                        <?php
                      }
                        ?>
                    </select>      
                </div> 
                <div class="form-group" >
                    <select  id="selgender" class="custom-select select2" >
                        <option value="all">Select Gender</option>
                        <option value="all"> All Genders</option>
                        <option value="Male" <?php echo (isset($_GET['gender']) && $_GET['gender']=='Male')?'selected':''; ?> >Male</option>
                        <option value="Female" <?php echo (isset($_GET['gender']) && $_GET['gender']=='Female')?'selected':''; ?> >Female</option>
                    </select>      
                </div> 
                <div class="form-group" id="filterQual" >
                    <select  id="selqualification" class="custom-select select2" >
                        <option value="all">Select Qualification</option>
                        <option value="all"> All Qualifications</option>
                        <option value="yes" <?php echo (isset($_GET['qualification']) && $_GET['qualification']=='yes')?'selected':''; ?>  >Yes</option>
                        <option value="no"  <?php echo (isset($_GET['qualification']) && $_GET['qualification']=='no')?'selected':''; ?>  >No</option>
                    </select>      
                </div> 
                <div class="form-group" style="width: 100%;" >
                    <select  id="selcourse" class="custom-select select2" >
                        <option value="all">Select Course</option>
                        <option value="all"> All Courses</option>
                        <?php 
                          $sql = "SELECT * FROM tbl_course ";
                          $query = $conn->query($sql);
                          while($row = $query->fetch_assoc()){ 
                            $id = $row['id'];
                            $college = $row['college'];
                          ?>
                          <option value="<?php echo $id; ?>" <?php echo (isset($_GET['course']) && $_GET['course']==$id)?'selected':''; ?>    ><?php echo $college; ?></option>
                        <?php
                      }
                        ?>
                    </select>      
                </div> 
                <div class="form-group" >
                    <button id="loadbtn1" class="btn btn-success mb-3"> LOAD </button>  
                </div> 
              </li>
            
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link"> 
               <p>
               Filter by Date Range
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview mt-3">
               <li class="nav-item">
               <div class="form-group" >
              <label>Filter by Date Range</label>
              <input type="text" class="form-control" id="daterange" placeholder="Select Date From-To"> 
                <!--   <input type="date" class="form-control" id="datefrom">  
                <div class="form-group" >
                    <input type="date" class="form-control" id="dateto">
                </div>
                 -->
            
              </div>
              <div class="form-group" >
                  <button id="loadbtn2" class="btn btn-success   mb-3"> LOAD </button>  
              </div>
                
              </li>
            
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link"> 
               <p>
               Filter by Grade
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview mt-3">
               <li class="nav-item">
               <div class="form-group row">
                    <div class="col-sm-6">
                    <input type="number" class="form-control" id="txtMinGrade" value="<?php echo (isset($_GET['min']))?($_GET['min']):''; ?>" placeholder="MIN">
                    </div>
                    
                    <div class="col-sm-6">
                    <input type="number" class="form-control" id="txtMaxGrade" value="<?php echo (isset($_GET['max']))?($_GET['max']):''; ?>" placeholder="MAX">
                    </div>
             </div>
             <div class="form-group" >
                <input type="number" class="form-control" id="txtNumApplicant" value="<?php echo (isset($_GET['numApp']))?($_GET['numApp']):''; ?>" placeholder="Number of Applicants">
              </div>
              <div class="form-group" >
                  <button id="loadbtn3" class="btn btn-success   mb-3"> LOAD </button>  
              </div>
                
              </li>
            
              
            </ul>
          </li>
          <li class="nav-item">
            <a href="points.php" class="nav-link"> 
               <p>
               Filter by Points
                <i class="right fas fa-angle-right"></i>
              </p>
            </a>
             
          </li>
          <li class="nav-item">
              <div class="form-group" >
                  <button id="btnFilterReset" class="btn btn-danger m-3"> FILTER RESET </button>  
              </div>
          </li>
          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>