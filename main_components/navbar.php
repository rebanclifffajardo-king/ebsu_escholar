
<?php 
  $link = "";
  $url = $_SERVER['PHP_SELF'];
  $last_word_start = strrpos ( $url , "/") + 1;
  $last_word_end = strlen($url) - 1;
  $link = substr($url, $last_word_start, $last_word_end);

?>
<img src="img/default/header/ebsu_banner.png" style="max-width: 100%;">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand-md navbar-light navbar-white ">
    <div class="container-fluid">
      <a href="#" class="navbar-brand">
         <span class="brand-text font-weight-light"><b>eScholar</b></span>
      </a>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item " >
            <a href="index.php" class="nav-link <?php echo ($link=='index.php')?'active':''; ?>"><span class=" fa fa-home mr-1 text-primary"></span> HOME</a> <!-- <img src="img/default/header/home.png" height="30px" width="30px" class="mr-1">-->
          </li>
          <li class="nav-item">
            <a href="scholarship_application.php" class="nav-link <?php echo ($link=='scholarship_application.php')?'active':''; ?>"><span class=" fa fa-user-graduate mr-1 text-primary"></span> SCHOLARSHIPS</a> <!-- <img src="img/default/header/scholarship_icon.png" height="30px" width="30px" class="mr-1"> -->
          </li>
          <li class="nav-item">
            <a href="about.php" class="nav-link <?php echo ($link=='about.php')?'active':''; ?>"><span class=" fa fa-info-circle mr-1 text-primary"></span> ABOUT US</a> <!-- <img src="img/default/header/aboutus.png" height="30px" width="30px" class="mr-1"> -->
          </li>
          <li class="nav-item">
            <a href="faq.php" class="nav-link <?php echo ($link=='faq.php')?'active':''; ?>"><span class=" fa fa-question-circle mr-1 text-primary"></span> FAQS</a> <!-- <img src="img/default/header/faqs.png" height="30px" width="30px" class="mr-1"> -->
          </li>
          
        </ul>

    
      </div>

      <!-- Right navbar links -->
      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        
      <?php
      if(isset($_SESSION['logged']) && isset($_SESSION['type']) && $_SESSION['type']=='user'){
      ?>
         <!-- Notifications Dropdown Menu -->
         <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#" id="notifbadge"> 
            <i class="far fa-bell"></i> 
        <!--    <span class="badge badge-warning navbar-badge">3</span> -->
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">Notifications</span>
        <div id="notifcontent">
        <a href="#" class="dropdown-item">
              <!-- Message Start -->
              <div class="media">
                <div class="media-body">
                  <h3 class="dropdown-item-title">
                  <i class="far fa-bell"></i>  No notifications yet.
                    <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                  </h3>
  
  
                </div>
              </div>
              <!-- Message End -->
            </a>
  
        </div>
            <a id="notifbtn" href="notification.php" class="dropdown-item dropdown-footer">See All Notifications</a>
          </div>
        </li>
        <li class="nav-item dropdown">
        <a  href="#" id="" class="nav-link" data-toggle="dropdown" ><span class=" fa fa-user-circle mr-1"></span> Hello, <?php echo $user->name; ?>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="account.php" class="dropdown-item <?php echo ($link=='account.php' )?'active':''; ?>">
          <i class="fas fa-user mr-2 text-primary"></i> My Account 
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" id="btnLogout" class="dropdown-item ">
          <i class="fas fa-window-close mr-2 text-primary"></i> Logout 
          </a>
        </li>
          <?php
        }else if(isset($_SESSION['logged_ins'])){
          ?>
            <li class="nav-item dropdown">
            <a  href="#" id="" class="nav-link" data-toggle="dropdown" ><span class=" fa fa-user-circle mr-1"></span> Hello, <?php echo $institution->schoolname; ?>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
              <a href="institution_account.php" class="dropdown-item <?php echo ($link=='institution_account.php' )?'active':''; ?>">
              <i class="fas fa-folder mr-2 text-primary"></i> Submitted Documents 
              </a>
              <div class="dropdown-divider"></div>
              <a href="institution_myaccount.php" class="dropdown-item <?php echo ($link=='institution_myaccount.php' )?'active':''; ?>">
              <i class="fas fa-user mr-2 text-primary"></i> My Account 
              </a>
              <div class="dropdown-divider"></div>
              <a href="#" id="btnLogoutIns" class="dropdown-item ">
              <i class="fas fa-window-close mr-2 text-primary"></i> Logout 
              </a>
            </li>
              <?php
            }else{
          ?>
        <li class="nav-item">
        <a  href="#" id="btnLogin" class="nav-link" ><span class=" fa fa-user-lock mr-1"></span> LOGIN<!--  <img src="img/default/header/login.png" height="30px" width="30px" class="mr-1"> -->
        </a>
        </li>
        <?php 
        }
        ?>
      
      </ul>
    </div>
  </nav>
  <!-- /.navbar -->
