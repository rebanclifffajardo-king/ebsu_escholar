 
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
                    <select  id="selstatus" class="custom-select select2" >
                        <option value="all">Select Status</option>
                        <option value="all"> All Status</option>
                        <option value="graduated" <?php echo (isset($_GET['selstatus']) && $_GET['selstatus']=='graduated')?'selected':''; ?> >Graduated</option>
                        <option value="disqualified" <?php echo (isset($_GET['selstatus']) && $_GET['selstatus']=='disqualified')?'selected':''; ?> >Disqualified</option>
                        <option value="lapse LOA" <?php echo (isset($_GET['selstatus']) && $_GET['selstatus']=='lapse LOA')?'selected':''; ?> >Lapse LOA</option>
                    </select>      
                </div> 
                <div class="form-group" id="filterSchool" >
                    <select  id="selschool" class="custom-select select2" >
                        <option value="all">Select School</option>
                        <option value="all"> All Schools</option>
                        <?php 
                          $sql = "SELECT * FROM tbl_school ";
                          $query = $conn->query($sql);
                          while($row = $query->fetch_assoc()){ 
                            $school_id = $row['Id'];
                            $school_name = $row['School_name'];
                          ?>
                          <option value="<?php echo $school_id; ?>" <?php echo (isset($_GET['school']) && $_GET['school']==$school_id)?'selected':''; ?>   ><?php echo $school_name; ?></option>
                        <?php
                      }
                        ?> </select>      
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