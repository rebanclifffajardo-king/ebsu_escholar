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
                <a href="manage.php?scholarid=all" class="nav-link">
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
                <a href="manage.php?scholarid=<?php echo $id; ?>" class="nav-link">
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
               
               <div class="form-group" style="width: 100%;" >
                    <select  id="selschool" class="custom-select select2" >
                        <option value="all">Select School</option>
                        <option value="all"> All Schools</option>
                        <?php 
                          $sql = "SELECT * FROM tbl_school ";
                          $query = $conn->query($sql);
                          while($row = $query->fetch_assoc()){ 
                            $id = $row['Id'];
                            $school = $row['School_name'];
                          ?>
                          <option value="<?php echo $id; ?>" <?php echo (isset($_GET['school']) && $_GET['school']==$id)?'selected':''; ?>    ><?php echo $school; ?></option>
                        <?php
                      }
                        ?>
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
                <div class="form-group" style="width: 100%;" >
                    <select  id="selyear" class="custom-select select2" >
                        <option value="all">Select School Year</option>
                        <option value="all"> All School Years</option>
                        <?php 
                          $sql = "SELECT DISTINCT(school_year) as school_year FROM tbl_user_school_year ORDER BY cast(school_year as UNSIGNED INTEGER) DESC ";
                          $query = $conn->query($sql);
                          while($row = $query->fetch_assoc()){  
                            $school_year = $row['school_year'];
                          ?>
                          <option value="<?php echo $school_year; ?>" <?php echo (isset($_GET['sy']) && $_GET['sy']==$school_year)?'selected':''; ?>    ><?php echo $school_year; ?></option>
                        <?php
                      }
                        ?>
                    </select>      
                </div> 
                <div class="form-group" style="width: 100%;" >
                    <select  id="selsem" class="custom-select select2" >
                        <option value="all">Select Semester</option>
                        <option value="all"> All Semesters</option>
                          <option value="<?php echo '1st'; ?>" <?php echo (isset($_GET['sem']) && $_GET['sem']=='1st')?'selected':''; ?>    ><?php echo '1st'; ?></option>
                          <option value="<?php echo '2nd'; ?>" <?php echo (isset($_GET['sem']) && $_GET['sem']=='2nd')?'selected':''; ?>    ><?php echo '2nd'; ?></option>
                          <option value="<?php echo '3rd'; ?>" <?php echo (isset($_GET['sem']) && $_GET['sem']=='3rd')?'selected':''; ?>    ><?php echo '3rd'; ?></option>
                          <option value="<?php echo 'Summer'; ?>" <?php echo (isset($_GET['sem']) && $_GET['sem']=='Summer')?'selected':''; ?>    ><?php echo 'Summer'; ?></option>
                      
                    </select>      
                </div>   
                <div class="form-group" >
                  <label>Schedule of Fees</label>
                  <input type="text" class="form-control" id="daterange" placeholder="Select Date From-To"> 
                </div>
                <div class="form-group" >
                  <label>Submission of Grades</label>
                  <input type="text" class="form-control" id="daterange1" placeholder="Select Date From-To"> 
                </div>
                <div class="form-group" style="width: 100%;" >
                    <select  id="selsubgrade" class="custom-select select2" >
                        <option value="all">Submitted Grade</option>
                        <option value="all"> All Grades</option>
                          <option value="<?php echo 'No'; ?>" <?php echo (isset($_GET['subgrade']) && $_GET['subgrade']=='No')?'selected':''; ?>    ><?php echo 'No'; ?></option>
                          <option value="<?php echo 'Yes'; ?>" <?php echo (isset($_GET['subgrade']) && $_GET['subgrade']=='Yes')?'selected':''; ?>    ><?php echo 'Yes'; ?></option> 
                      
                    </select>      
                </div>  
                <div class="form-group" >
                    <button id="loadbtn1" class="btn btn-success mb-3"> LOAD </button>  
                </div> 
              </li>
            
              
            </ul>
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