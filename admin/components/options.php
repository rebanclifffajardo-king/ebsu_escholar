<li class="nav-item dropdown">
<a class="nav-link"  data-toggle="dropdown" href="#" ><i
class="fas fa-th-large"></i>
</a>
<div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
<a href="index.php" class="dropdown-item <?php echo ($link=='index.php' || $link=='approved.php' || $link=='disapproved.php')?'active':''; ?>">
<i class="fas fa-users mr-2"></i> View Applicants 
</a>
<div class="dropdown-divider"></div>
<a href="manage.php" class="dropdown-item <?php echo ($link=='manage.php' || $link=='payment.php')?'active':''; ?>">
<i class="fas fa-folder-open mr-2"></i> Manage Schedule 
</a>
<div class="dropdown-divider"></div>
<a href="manage_institution.php" class="dropdown-item <?php echo ($link=='manage_institution.php' )?'active':''; ?>">
<i class="fas fa-folder mr-2"></i> Submitted Documents
</a>
<div class="dropdown-divider"></div>
<a href="notification.php" class="dropdown-item <?php echo ($link=='notification.php')?'active':''; ?>">
<i class="fas fa-paper-plane mr-2"></i> Notification 
</a>  
<div class="dropdown-divider"></div>
<a href="announcement.php" class="dropdown-item <?php echo ($link=='announcement.php' || $link=='news.php')?'active':''; ?>">
<i class="fas fa-bullhorn mr-2"></i> Announcement and News 
</a>  
<div class="dropdown-divider"></div>
<a href="appointment.php" class="dropdown-item <?php echo ($link=='appointment.php' )?'active':''; ?>">
<i class="fas fa-clock mr-2"></i> Appointment 
</a>
<div class="dropdown-divider"></div>
<a href="scholarship.php" class="dropdown-item <?php echo ($link=='scholarship.php')?'active':''; ?>">
<i class="fas fa-graduation-cap mr-2"></i> Scholarship 
</a>
<div class="dropdown-divider"></div>
<a href="schools.php" class="dropdown-item <?php echo ($link=='schools.php')?'active':''; ?>">
<i class="fas fa-school mr-2"></i> Schools 
</a>
<div class="dropdown-divider"></div>
<a href="courses.php" class="dropdown-item <?php echo ($link=='courses.php')?'active':''; ?>">
<i class="fas fa-book mr-2"></i> Courses 
</a>
<?php 
if($admin->admin_type=='Superadmin'){
?> 
<div class="dropdown-divider"></div>
<a href="admin_accounts.php" class="dropdown-item <?php echo ($link=='admin_accounts.php')?'active':''; ?>">
<i class="fas fa-users mr-2"></i> Admin Accounts
</a>
<?php 
}
?>
<div class="dropdown-divider"></div>
<a href="student_accounts.php" class="dropdown-item <?php echo ($link=='student_accounts.php' || $link=='student_accounts_unverified.php')?'active':''; ?>">
<i class="fas fa-users mr-2"></i> Student Accounts
</a>
<div class="dropdown-divider"></div>
<a href="alumni_accounts.php" class="dropdown-item <?php echo ($link=='alumni_accounts.php' || $link=='alumni_accounts_unverified.php' )?'active':''; ?>">
<i class="fas fa-graduation-cap mr-2"></i> Alumni Accounts
</a>  
<div class="dropdown-divider"></div>
<a href="institution_accounts.php" class="dropdown-item <?php echo ($link=='institution_accounts.php' )?'active':''; ?>">
<i class="fas fa-school mr-2"></i> Institution Accounts
</a>  
<div class="dropdown-divider"></div>
<a href="archived.php" class="dropdown-item <?php echo ($link=='archived.php')?'active':''; ?>">
<i class="fas fa-folder mr-2"></i> Archived Accounts
</a>
<div class="dropdown-divider"></div>
<a href="#" class="dropdown-item " id="btnLogout">
<i class="fa fa-sign-out-alt mr-2"></i> Logout 
</a>
</div> 

</li>