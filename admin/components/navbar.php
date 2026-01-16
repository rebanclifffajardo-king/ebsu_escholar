
<?php 
  $link = "";
  $url = $_SERVER['PHP_SELF'];
  $last_word_start = strrpos ( $url , "/") + 1;
  $last_word_end = strlen($url) - 1;
  $link = substr($url, $last_word_start, $last_word_end);

?>
<img src="../img/default/header/ebsu_banner.png" style="max-width: 100%;">
 
<nav class="main-header navbar navbar-expand navbar-primary navbar-dark">
                        
                        <ul class="navbar-nav">
                                               <li class="nav-item">
                                                 <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                                               </li>
                                      <!--      
                                               <li class="nav-item d-none d-sm-inline-block">
                                                 <a href="../index.php" class="nav-link">Home</a>
                                               </li>
                                               <li class="nav-item d-none d-sm-inline-block">
                                                 <a href="../about.php" class="nav-link">About</a>
                                               </li>
                                   <li class="nav-item d-none d-sm-inline-block">
                                                 <a href="../announcement.php" class="nav-link">Announcements</a>
                                               </li>
                                    -->
                                             </ul>
                       
                                         <!--          
                                   <form class="form-inline ml-3">
                                     <div class="input-group input-group-sm">
                                       <input id="searchinput" class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
                                       <div class="input-group-append">
                                         <button id="searchbtn" class="btn btn-navbar" type="button">
                                           <i class="fas fa-search"></i>
                                         </button>
                                       </div>
                                     </div>
                                   </form>
                               -->
                                <ul class="navbar-nav ml-auto">
                             <!-- Messages Dropdown Menu -->
                            <!-- Notifications Dropdown Menu -->
                           <!--

                             <li class="nav-item dropdown">
                               <a class="nav-link" data-toggle="dropdown" href="#" id="notifbadge"> 
                                 <i class="far fa-bell"></i> 
                                 <span class="badge badge-warning navbar-badge">3</span> 
                               </a>
                               <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                 <span class="dropdown-item dropdown-header">Notifications</span>
                             <div id="notifcontent">
                              <a href="#" class="dropdown-item">
                            
                                   <div class="media">
                                      <div class="media-body">
                                       <h3 class="dropdown-item-title">
                                        <i class="far fa-bell"></i>  No notifications yet.
                                         <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                                       </h3>
                       
                       
                                     </div>
                                   </div>
                                   
                                 </a>
                       
                             </div>
                                 <a id="notifbtn" href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
                               </div>
                             </li>


                        -->
                           
                              <?php include 'options.php' ?>
                           </ul>
                       
                       
                                           </nav>
                                      