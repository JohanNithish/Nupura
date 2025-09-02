<?php
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
$Pagename=basename($_SERVER['PHP_SELF']); 
$select_setting=mysqli_query($conn,"select * from setting where appoinment_status='1' ");
$appoinment_status=mysqli_num_rows($select_setting);


if($Pagename == 'blog-details.php'){
$pg_name= get_absolute_directory_path();
}else{
	$pg_name='';
}

?>

<div class="vs-menu-wrapper">
<div class="vs-menu-area text-center">
<button class="vs-menu-toggle"><i class="fa fa-times"></i>
</button>
<div class="mobile-logo"><a href="<?=$pg_name?>index.php">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/webimages/logo.png" alt="" class="logo" style="width:180px;"></a>
</div>
<div class="vs-mobile-menu">
<ul>
<li><a class="<? if($Pagename=='<?=$pg_name?>index.php') { ?> active <? } ?>" href="<?=$pg_name?>index.php">Home</a></li>
<li class="menu-item-has-children"><a class="<? if($Pagename=='<?=$pg_name?>about.php' || $Pagename=='<?=$pg_name?>our-team-details.php') { ?>active <? } ?>" href="#">About Us</a>
<ul class="sub-menu">
<li><a href="<?=$pg_name?>our-team-details.php">Our Team</a></li>
<li><a href="<?=$pg_name?>about.php">Know More</a></li>
</ul>
</li>
<li class="menu-item-has-children">
<a class="<? if($Pagename=='<?=$pg_name?>dance.php' || $Pagename=='<?=$pg_name?>carnatic-music.php' ||$Pagename=='art-class.php' || $Pagename=='<?=$pg_name?>coding-for-robotics.php') { ?>active <? } ?>" href="#">Services</a>
<ul class="sub-menu">
<li><a href="<?=$pg_name?>dance.php">Dance</a></li>
<li><a href="<?=$pg_name?>carnatic-music.php">Carnatic Music</a></li>
<li><a href="<?=$pg_name?>art-class.php">Art Class</a></li>
<li><a href="<?=$pg_name?>coding-for-robotics.php">Coding for Robotics / Stem Education</a></li>
</ul>
</li>
<li><a class="<? if($Pagename=='<?=$pg_name?>gallery.php') { ?> active <? } ?>" href="<?=$pg_name?>gallery.php">Gallery</a></li>
<?
if ($appoinment_status == 1){
 ?>
<li><a class="<? if($Pagename=='<?=$pg_name?>appointment.php') { ?> active <? } ?>" href="<?=$pg_name?>appointment.php">Appointment</a></li>
<? } ?>
<li><a class="<? if($Pagename=='<?=$pg_name?>blog.php') { ?> active <? } ?>" href="<?=$pg_name?>blog.php">Blog</a></li>
<li><a class="<? if($Pagename=='<?=$pg_name?>testimonial.php') { ?> active <? } ?>" href="<?=$pg_name?>testimonial.php">Testimonials</a></li>
<li><a class="<? if($Pagename=='<?=$pg_name?>contact.php') { ?> active <? } ?>" href="<?=$pg_name?>contact.php">Contact us</a></li>
</ul>
</div>
</div>
</div>
<div class="sidemenu-wrapper d-none d-lg-block">
<div class="sidemenu-content">
<button class="closeButton sideMenuCls"><i class="far fa-times"></i>
</button>
<div class="widget">
<div class="vs-widget-about">
<div class="footer-logo"><a href="<?=$pg_name?>index.php">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/webimages/logo.png" alt="" class="logo" style="width:180px;"></a>
</div>
<p class="footer-text">Intrinsicly evisculate emerging cutting edge scenarios redefine future-proof e-markets demand line</p>
<div class="footer-social">
<a href="<?=$pg_name?>#"><i class="fab fa-facebook-f"></i></a>
<a href="<?=$pg_name?>#"><i class="fab fa-twitter"></i></a>
<a href="<?=$pg_name?>#"><i class="fab fa-instagram"></i></a>
<a href="<?=$pg_name?>#"><i class="fab fa-behance"></i></a>
<a href="<?=$pg_name?>#"><i class="fab fa-youtube"></i></a>
</div>
</div>
</div>
<div class="widget"><h4 class="widget_title">Gallery Posts</h4>
<div class="sidebar-gallery">
<div class="gallery-thumb">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/widget/gal-1-1.jpg" alt="Gallery Image" class="w-100">
</div>
<div class="gallery-thumb">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/widget/gal-1-2.jpg" alt="Gallery Image" class="w-100">
</div>
<div class="gallery-thumb">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/widget/gal-1-3.jpg" alt="Gallery Image" class="w-100">
</div>
<div class="gallery-thumb">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/widget/gal-1-4.jpg" alt="Gallery Image" class="w-100">
</div>
<div class="gallery-thumb">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/widget/gal-1-5.jpg" alt="Gallery Image" class="w-100">
</div>
<div class="gallery-thumb">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/widget/gal-1-6.jpg" alt="Gallery Image" class="w-100">
</div>
</div>
</div>
<div class="widget">
<h3 class="widget_title">Office Maps</h3>
<div class="footer-map">
<iframe title="office location map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d163720.11965853968!2d8.496481908353967!3d50.121347879150306!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47bd096f477096c5%3A0x422435029b0c600!2sFrankfurt%2C%20Germany!5e0!3m2!1sen!2sbd!4v1651732317319!5m2!1sen!2sbd" width="200" height="180" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
</iframe>
</div>
</div>
</div>
</div>
<header class="vs-header header-layout5">


<div class="sticky-wrapper">
<div class="sticky-active">
<div class="menu-area">
<div class="container">
<div class="row align-items-center justify-content-between gx-40">
<div class="col-auto">
<div class="header-logo"><a href="<?=$pg_name?>index.php">
<img src="<?=$pg_name?>nupura-mist/images-mist/img/webimages/logo.png" alt="" class="logo" style="width:180px;"></a>
</div>
</div>
<div class="col text-end text-xl-center">
<nav class="main-menu menu-style4 d-none d-lg-block">
<ul>
<li><a class="<? if($Pagename=='index.php') { ?> active <? } ?>" href="<?=$pg_name?>index.php">Home</a></li>
<li class="menu-item-has-children"><a class="<? if($Pagename=='<?=$pg_name?>about.php' || $Pagename=='<?=$pg_name?>our-team-details.php') { ?>active <? } ?>" href="#">About Us</a>
<ul class="sub-menu">
<li><a href="<?=$pg_name?>our-team-details.php">Our Team</a></li>
<li><a href="<?=$pg_name?>about.php">Know More</a></li>
</ul>
</li>
<li class="menu-item-has-children">
<a class="<? if($Pagename=='dance.php' || $Pagename=='carnatic-music.php' ||$Pagename=='art-class.php' || $Pagename=='coding-for-robotics.php') { ?>active <? } ?>" href="#">Services</a>
<ul class="sub-menu">
<li><a href="<?=$pg_name?>dance.php">Dance</a></li>
<li><a href="<?=$pg_name?>carnatic-music.php">Carnatic Music</a></li>
<li><a href="<?=$pg_name?>art-class.php">Art Class</a></li>
<li><a href="<?=$pg_name?>coding-for-robotics.php">Coding for Robotics / Stem Education</a></li>
</ul>
</li>
<li><a class="<? if($Pagename=='gallery.php') { ?> active <? } ?>" href="<?=$pg_name?>gallery.php">Gallery</a></li>
<?
if ($appoinment_status == 1){
 ?>
<li><a class="<? if($Pagename=='appointment.php') { ?> active <? } ?>" href="<?=$pg_name?>appointment.php">Appointment</a></li>
<? } ?>
<li><a class="<? if($Pagename=='blog.php') { ?> active <? } ?>" href="<?=$pg_name?>blog.php">Blog</a></li>
<li><a class="<? if($Pagename=='testimonial.php') { ?> active <? } ?>" href="<?=$pg_name?>testimonial.php">Testimonials</a></li>
<li><a class="<? if($Pagename=='contact.php') { ?> active <? } ?>" href="<?=$pg_name?>contact.php">Contact us</a></li>
</ul>
</nav>
<button class="vs-menu-toggle d-inline-block d-lg-none"><i class="fa fa-bars"></i></button></div><div class="col-auto d-none d-xxxl-block">
<div class="header-info style2">

</div>
</div>

</div>
</div>
</div>
</div>
</div>
</header>