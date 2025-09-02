<?
$Pagename=basename($_SERVER['PHP_SELF']);
$user_type=$_SESSION["user_type"];
?>

<div class="sidebar-wrapper" data-simplebar="true">
<div class="sidebar-header">
<div style="margin: 0 auto;">
 <? 
if($_SESSION['USERTYPE'] != 1){
?>
<a href="home.php"><? } ?>	<img src="assets/images/Our/vc-green.png" style="width:140px;"> <? 
if($_SESSION['USERTYPE'] != 1){
?></a><? } ?>
</div>

<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
</div>
</div>
<!--navigation-->
<ul class="metismenu" id="menu">
<? 
if($_SESSION['USERTYPE'] != 1){
?>
<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
<a href="home.php">
<div class="parent-icon"><i class='bx bx-home-circle'></i>
</div>
<div class="menu-title">Dashboard</div>
</a>
</li>
<li class="<? if($Pagename=='manage-users.php') { ?>mm-active<? } ?>">
<a href="manage-users.php">
<div class="parent-icon"><i class="bx bxs-user-account"></i>
</div>
<div class="menu-title">Manage User</div>
</a>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Manage Gallery</div>
</a>
<ul>
<li class="<? if($Pagename=='add-gallery.php') { ?>mm-active<? } ?>"> <a href="add-gallery.php"><i class="bx bx-right-arrow-alt"></i>Photo Gallery</a>
</li>
<li class="<? if($Pagename=='add-video.php') { ?>mm-active<? } ?>"> <a href="add-video.php"><i class="bx bx-right-arrow-alt"></i>Video Gallery</a></li>

</ul>
</li>
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-circle-plus"></i>
</div>
<div class="menu-title">Manage Announcement</div>
</a>
<ul>
<li class="<? if($Pagename=='add-announcement.php') { ?>mm-active<? } ?>"> <a href="add-announcement.php"><i class="bx bx-right-arrow-alt"></i>Add Announcement</a>
</li>
<li class="<? if($Pagename=='list-announcement.php') { ?>mm-active<? } ?>"> <a href="list-announcement.php"><i class="bx bx-right-arrow-alt"></i>List Announcement</a></li>
</ul>
</li>





<li class="<? if($Pagename=='manage-student.php') { ?>mm-active<? } ?>">
<a href="manage-student.php">
<div class="parent-icon"><i class="lni lni-user"></i>
</div>
<div class="menu-title">Student Registration</div>
</a>
</li>



<li class="<? if($Pagename=='invoice-generation.php') { ?>mm-active<? } ?>">
<a href="invoice-generation.php">
<div class="parent-icon"><i class="lni lni-keyword-research"></i>
</div>
<div class="menu-title">Invoice Generation</div>
</a>
</li>

<li class="<? if($Pagename=='manage-appointment.php') { ?>mm-active<? } ?>">
<a href="manage-appointment.php">
<div class="parent-icon"><i class="lni lni-calendar"></i>
</div>
<div class="menu-title">Manage Appointment</div>
</a>
</li>



<? } ?>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-layout"></i>
</div>
<div class="menu-title">Manage Blog</div>
</a>
<ul>
<li class="<? if($Pagename=='add-blog.php') { ?>mm-active<? } ?>"> <a href="add-blog.php"><i class="bx bx-right-arrow-alt"></i>Add Blog</a>
</li>
<li class="<? if($Pagename=='list-blog.php') { ?>mm-active<? } ?>"> <a href="list-blog.php"><i class="bx bx-right-arrow-alt"></i>List Blog</a></li>
</ul>
</li>

<? /*
<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Panel Clean</div>
</a>
<ul>
<li class="<? if($Pagename=='add-panel-clean.php') { ?>mm-active<? } ?>"> <a href="add-panel-clean.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean Input</a>
</li>
<li class="<? if($Pagename=='panel-clean-list.php') { ?>mm-active<? } ?>"> <a href="panel-clean-list.php"><i class="bx bx-right-arrow-alt"></i>Panel Clean List </a></li>
</ul>
</li> */ ?>



<li class="<? if($Pagename=='change-password.php') { ?>mm-active<? } ?>">
<a href="change-password.php">
<div class="parent-icon"><i class="lni lni-key"></i>
</div>
<div class="menu-title">Change Password</div>
</a>
</li>

<li>
<a href="logout.php">
<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
</div>
<div class="menu-title">Logout</div>
</a>
</li>
</ul>
<!--end navigation-->
</div>