<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$currentTime = date('Y-m-d H:i:s');
?>
<?
if(isset($_POST['Submit']))
{  
 

        $messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
 <tbody>
   <tr>
     <td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#009541;"><strong>Nupura School of Arts</strong></td>
           </tr>
            <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="color:#f57900;font-size:16px;font-weight:bold"><strong> Website Enquiry Details '.$name.' </strong></td>
           </tr>

          
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Name </strong></td>
             <td width="70%">'.$name.'</td>
           </tr>
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Phone Number</strong></td>
             <td width="70%">'.$phone.'</td>
           </tr>
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Email Address </strong></td>
             <td width="70%">'.$email.'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Service</strong></td>
             <td width="70%">'.$service.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Message</strong></td>
             <td width="70%">'.$message.'</td>
           </tr>

           
         </tbody>
       </table></td>
   </tr>
   <tr>
     <td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td>Warm Regards, </td>
             <td>&nbsp;</td>
           </tr>
           <tr>
             <td height="40">&nbsp;&nbsp;</td>
 <td><a href="#" target="_blank" style="color: #f57900;"><strong> Point Sales & Services</strong></a></td>
             <td>&nbsp;</td>
           </tr>
         </tbody>
       </table></td>
   </tr>
 </tbody>
</table>';
        $subject="Website Enquiry Details From ".$name;
        $to="preethikhaa@gmail.com";
    
        // Additional headers
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= 'Sender: <noreply@mistsolutions.in>' . "\r\n";
        $headers .= 'From: '.$name.' <noreply@mistsolutions.in>' . "\r\n";
        $headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";
            
        $res1=mail($to , $subject, $messages, $headers, '-fnoreply@mistsolutions.in');
       if($res1)
{
  $msg="Thanks for Applying with us. We will get back you shortly !!!";
  header('location:index.php?msg='.$msg);
  
   
}
else
{
    $errors = "Error Occured.Try Once Again";
 
  // echo "<script>window.top.location.href ='career.php'; window.close();</script>";
}
}

//echo $messages;
?>
<!doctype html>
<html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>Nupura</title><meta name="author" content="vecuro">
<meta name="description" content="">
<meta name="keywords" content="">
<meta name="robots" content="INDEX,FOLLOW">
<link rel="icon"  href="nupura-mist/images-mist/img/webimages/favicon.png">
<meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
<link rel="preconnect" href="https://fonts.googleapis.com/"><link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin><link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;500;600;700&amp;family=Fira+Sans:wght@400;500&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="nupura-mist/file-mist/css/app.min.css">
<link rel="stylesheet" href="nupura-mist/file-mist/css/fontawesome.min.css">
<link rel="stylesheet" href="nupura-mist/file-mist/css/style.css">
<style type="text/css">
	.pad-left-s{
		margin-top:0px !important ;

	}
</style>
</head>
<body class="home-four">

<? include "header.php" ?>
<? include "banner.php" ?>


<section class="beautypress-about-section padd-both-30">
<div class="container">
<div class="row">
<div class="col-md-12 col-sm-12 col-lg-6 col-xl-6">
<div class="beautypress-new-about-text-gruop">
<div class="beautypress-sub-heading beautypress-watermark-title dis-n" style="display: block;">
<h2 class="fnt-fam" data-title="Nupura">Nupura School of Arts</h2>
</div>
<div class="beautypress-sub-heading beautypress-watermark-title dis-b" style="display: none;">
<h2 class="fnt-fam" data-title="Nupura">Nupura School of Arts</h2>
</div>
<span class="beautypress-gradient-separetor"></span>
<p class="fnt-fam clr-000">Nupura School of Arts is a renowned institution specializing in Bharathanatyam, Carnatic Music, Art, and Coding for Robotics/Stem Education. Our commitment to cultural preservation and artistic excellence has made us a trusted destination for individuals seeking exceptional training and a deep understanding of Indian arts and traditions.</p>
<div class="about-btn mobile-center dis-n" style="display:block;">
<a href="contact.php" class="vs-btn fnt-fam vs-btn-new">Contact Us<i class="far fa-long-arrow-right"></i></a>
</div>
</div>
</div>
<div class="col-sm-12 col-md-12 col-lg-6 col-xl-6">
<div class="beautypress-new-about-img-wraper">
<div class="beautypress-new-about-img-group">
<div class="beautypress-new-single-about-img-group">
<div class="beautypress-new-single-about-img ">
<div class="beautypress-3d-project-card">
<img src="nupura-mist/images-mist/img/webimages/img-1.jpg" alt="">
</div>
</div>
</div>
<div class="beautypress-new-single-about-img-group">
<div class="beautypress-new-single-about-img beautypress-3d">
<div class="beautypress-3d-project-card">
<img src="nupura-mist/images-mist/img/webimages/img-2.jpg" alt="">
</div>
</div>
</div>
</div>
<div class="beautypress-new-about-img-group">
<div class="beautypress-new-single-about-img-group">
<div class="beautypress-new-single-about-img beautypress-3d">
<div class="beautypress-3d-project-card">
<img src="nupura-mist/images-mist/img/webimages/img-3.jpg" alt="">
</div>
</div>
</div>
<div class="beautypress-new-single-about-img-group">
<div class="beautypress-new-single-about-img beautypress-3d">
<div class="beautypress-3d-project-card">
<img src="nupura-mist/images-mist/img/webimages/img-4.jpg" alt="">
</div>
</div>
</div>
</div>
</div>
</div>

</div>
<div class="about-btn mb-txt-center dis-b marg-tp-20" style="display:none;">
<a href="contact.php" class="vs-btn fnt-fam vs-btn-new">Contact Us<i class="far fa-long-arrow-right"></i></a>
</div>
</div>
</section>


<section class=" padd-both-30">
<div class="container">
	<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20"><span class="sec-subtitle fnt-fam"> EXCELLENCE THROUGH ARTS</span>
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Our Services</h2>
</div>
</div>

</div>
<div class="row">
<div class="col-md-12 col-lg-4 self-center fw-column">
<div class="marg-tp-30"></div>
<div class="icon-box icon_left mobile-center  wow slideinleft wow-animated" data-wow-delay="0.12s" style="visibility: visible; animation-delay: 0.12s; animation-name: slideinleft;">
<div class="box_icon color-main">
<img src="nupura-mist/images-mist/img/webimages/home/dance.png" alt="">
</div>
<div class="box-wrap">
<h5 class="box-heading">
<a href="dance.php" class="fnt-fam fnt-we-600 clr-000">Bharathanatyam</a>
</h5>
<div class="box-content fnt-fam fnt-we-500">
Immerse yourself in the grace and beauty of Bharathanatyam</div>
</div>
</div>
<div class="icon-box icon_left mobile-center  wow slideinleft wow-animated" data-wow-delay="0.12s" style="visibility: visible; animation-delay: 0.12s; animation-name: slideinleft;">
<div class="box_icon color-main">
<img src="nupura-mist/images-mist/img/webimages/home/music.png" alt="">
</div>
<div class="box-wrap">
<h5 class="box-heading">
<a href="carnatic-music.php" class="fnt-fam fnt-we-600 clr-000">Carnatic Music</a>
</h5>
<div class="box-content fnt-fam fnt-we-500">
Discover the enchanting world of Carnatic Music
</div>
</div>
</div>
<!-- <div class="icon-box icon_left mobile-center wow slideinleft wow-animated" data-wow-delay="0.8s" style="visibility: visible; animation-delay: 0.8s; animation-name: slideinleft;">
<div class="box_icon color-main">
<img src="nupura-mist/images-mist/img/webimages/home/bollywood.png" alt="">
</div>
<div class="box-wrap">
<h5 class="box-heading">
<a href="dance.php" class="fnt-fam fnt-we-600 clr-000" >Bollywood Dance</a>
</h5>
<div class="box-content fnt-fam fnt-we-500">
Learn the perfect blend of traditional and contemporary dance styles
</div>
</div>
</div> -->

</div>

<div class="col-md-12 col-lg-4 self-center text-center fw-column wow fadeInUp wow-animated" data-wow-delay="1s" style="visibility: visible; animation-delay: 1s; animation-name: fadeInUp;">
<div class="divider-50 marg-tp-30 d-lg-none"></div>
<div class="img-wrap">
<img src="nupura-mist/images-mist/img/webimages//home/centre-img.png" alt="">
</div>
<div class="divider-50 marg-tp-30 d-lg-none"></div>
</div>

<div class="col-md-12 col-lg-4 fw-column self-center">
<div class="divider-30 marg-tp-30"></div>
<!-- <div class="icon-box icon_right mobile-center wow slideinright wow-animated" data-wow-delay="0.12s" style="visibility: visible; animation-delay: 0.12s; animation-name: slideinright;">
<div class="box_icon color-main">
<img src="nupura-mist/images-mist/img/webimages/home/music.png" alt="">
</div>
<div class="box-wrap">
<h5 class="box-heading">
<a href="carnatic-music.php" class="fnt-fam fnt-we-600 clr-000">Carnatic Music</a>
</h5>
<div class="box-content fnt-fam fnt-we-500">
Discover the enchanting world of Carnatic Music</div>
</div>
</div> -->
<div class="icon-box icon_right mobile-center wow slideinright wow-animated" data-wow-delay="0.12s" style="visibility: visible; animation-delay: 0.12s; animation-name: slideinright;">
<div class="box_icon color-main">
<img src="nupura-mist/images-mist/img/webimages/home/art.png" alt="">
</div>
<div class="box-wrap">
<h5 class="box-heading">
<a href="art-class.php" class="fnt-fam fnt-we-600 clr-000">Art Class </a>
</h5>
<div class="box-content fnt-fam fnt-we-500">
Unleash your creativity and explore the world of art
</div>
</div>
</div>
<div class="icon-box icon_right   mobile-center wow slideinright wow-animated" data-wow-delay="0.8s" style="visibility: visible; animation-delay: 0.8s; animation-name: slideinright;">
<div class="box_icon color-main">
<img src="nupura-mist/images-mist/img/webimages/home/robotics.png" alt="">
</div>
<div class="box-wrap">
<h5 class="box-heading">
<a href="coding-for-robotics.php" class="fnt-fam fnt-we-600 clr-000">Coding for Robotics </a>
</h5>
<div class="box-content fnt-fam fnt-we-500">
Embark on an exciting journey into the world of coding and robotics</div>
</div>
</div>

</div>
</div>
</div>
</section>

<section>
<div id="projectFacts" class="sectionClass marg-btm-20 z-index-common padd-both-30 bg-0b55d1">
<div class="container">
<div class="row justify-content-between gy-4">
  <div class="col-6 col-lg-auto">
<div class=>
	<div class="counter-media wow slideinleft wow-animated" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: slideinleft;">
	<div class="counter-media__icon counter-media__icon-count"><img src="nupura-mist/images-mist/img/webimages/banner/experience.png" alt="icon"></div>
	<div class="media-body"><span id="number1" class="counter-media__number h1 text-white fnt-30  fnt-fam">5</span>
		<span class="cls-rel"><span class="cls-absol">+</span></span>
		<p class="counter-media__title text-white fnt-14 line-hei-14 fnt-fam">Years Of Experience</p></div>
</div>

</div></div>

<div class="col-6 col-lg-auto">
<div class="item wow fadeInUpBig animated" style="visibility: visible;">
	<div class="counter-media wow slideinleft wow-animated" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 0.4s; animation-name: slideinleft;">
	<div class="counter-media__icon counter-media__icon-count"><img src="nupura-mist/images-mist/img/webimages/banner/arengetram.png" alt="icon"></div>
	<div class="media-body"><span id="number2" class="counter-media__number h1 text-white fnt-30 fnt-fam">50</span>
	<span class="cls-rel"><span class="cls-absol">+</span></span>		<p class="counter-media__title text-white fnt-14 line-hei-14 fnt-fam">Events </p></div>
</div>

</div></div>
<div class="col-6 col-lg-auto">
<div class="item wow fadeInUpBig animated" style="visibility: visible;">
	<div class="counter-media wow slideinleft wow-animated" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: slideinleft;">
	<div class="counter-media__icon counter-media__icon-count"><img src="nupura-mist/images-mist/img/webimages/banner/awards.png" alt="icon"></div>
	<div class="media-body"><span id="number3" class="counter-media__number h1 text-white fnt-30 fnt-fam">10</span>
		<span class="cls-rel"><span class="cls-absol">+</span></span>
		<p class="counter-media__title text-white fnt-14 line-hei-14 fnt-fam">Awards </p></div>
</div>

</div></div>
<div class="col-6 col-lg-auto">
<div class="item wow fadeInUpBig animated" style="visibility: visible;">
	<div class="counter-media wow slideinleft wow-animated" data-wow-delay="0.8s" style="visibility: visible; animation-delay: 0.8s; animation-name: slideinleft;">
	<div class="counter-media__icon counter-media__icon-count"><img src="nupura-mist/images-mist/img/webimages/banner/students.png" alt="icon"></div>
	<div class="media-body"><span id="number4" class="counter-media__number h1 text-white fnt-30 fnt-fam">700</span>
		<span class="cls-rel"><span class="cls-absol">&nbsp+</span></span>
		<p class="counter-media__title text-white fnt-14 line-hei-14 fnt-fam">Happy students</p></div>
</div>

</div></div>
</div>
</div>
</div>
</section>
<section class="padd-both-30">
<div class="container">
	<div class="title-area marg-btm-10"><span class="sec-subtitle text-center margin-bottom-0 fnt-fam">Latest Events</span>
	<h3 class="fnt-fam fnt-28 text-center marg-btm-30">Announcements</h3>
<div class="row">

	
<div class="col-lg-6 marg-btm-20">

	

<div class="test">

<ul class="pad-left-s">
	<? 
$select_annoucement = mysqli_query($conn,"select * from announcement where status=1 order by id desc ");
if(mysqli_num_rows($select_annoucement) >> 0){ 

 while($rows_announcement = mysqli_fetch_array($select_annoucement)){
$announcement_id=$rows_announcement['id'];
$tittle=$rows_announcement['tittle'];
$url=$rows_announcement['url'];
$type=$rows_announcement['type'];
$announcement_date=$rows_announcement['announcement_date'];
$is_new=$rows_announcement['is_new'];
$uploads=$rows_announcement['uploads'];
$description=$rows_announcement['description'];

?>
<li class="marg-bord-btm">
<h2 class="fnt-fam fnt-17"><?=$tittle;?></h2>
<div class="dis-f"> <p class="padd-left-scroll date-left fnt-fam  clr-000 fnt-we-600"><?=date('d', strtotime($announcement_date))?><br><?=date('M', strtotime($announcement_date))?></p>
	<? if($type=$url){ ?>
<a target="_blank" href="<?=$url;?>"> <p class="padd-left-scroll blogwordswrp-eventss fnt-fam clr-000"><?=$description;?>

<? if($is_new == '1'){ ?>
	<img class="new-gi" src="nupura-mist/images-mist/img/webimages/new.gif"><? }  ?>

</p></a>

<? } elseif($type=$uploads) { ?>
<a target="_blank" href="adminln/uploads/<?=$uploads; ?>"> 
	<p class="padd-left-scroll blogwordswrp-eventss fnt-fam clr-000"><?=$description;?>

	<? if($is_new == '1'){ ?>
		<img class="new-gi" src="nupura-mist/images-mist/img/webimages/new.gif"><? } ?>

		</p></a>
		 <? } ?>

</div>
</li>
<? } }  ?>

</ul>

</div>

</div>
<div class="col-lg-6 marg-btm-20">
	<div class="text-center ">
   <img class="border-r" src="nupura-mist/images-mist/img/webimages/home/announcement.jpg"> 
  </div>
</div>
</div>
</div>
</section>
<section class="video-presentation-area padd-both-20">
<div class="container">
<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20"><span class="sec-subtitle fnt-fam"> Ignite Your Passion for Dance</span>
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Our Videos</h2>
</div>
</div>

</div>

<div class="video-box">
<img src="nupura-mist/images-mist/img/webimages/vid-img.jpg" class="main-image" alt="image">

<a target="_blank" href="https://www.youtube.com/watch?v=B_uaV-gfEpw" class="video-btn popup-youtube">
<i class="fa fa-play"></i>
</a>

<div class="shape1"><img src="nupura-mist/images-mist/img/webimages/animation.png" alt="image"></div>

<div class="shape4"><img src="nupura-mist/images-mist/img/webimages/animation.png" alt="image"></div>
</div>


</div>

</section>


<section class="padd-both-30">
	<div class="container">
		<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20"><span class="sec-subtitle fnt-fam"> Nupura Where Art Comes to Life</span>
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Our Gallery</h2>
</div>
</div>

</div>
		<div class="row">

			             <? 
$select_gallery=mysqli_query($conn,"select * from  gallery  where status='1' and type='Photo' order by id desc limit 3"); 
if(mysqli_num_rows($select_gallery) >> 0){
?>
<?
$SNO=0; while($rows_gallery = mysqli_fetch_array($select_gallery)){
$SNO = $SNO+1;
$gallery_id=$rows_gallery['id'];
$category_names=$rows_gallery['category_names'];
$price=$rows_gallery['price'];
$image1=$rows_gallery['image1'];
$image2=$rows_gallery['image2'];
$image3=$rows_gallery['image3'];
$image4=$rows_gallery['image4'];
$image5=$rows_gallery['image5'];
$image6=$rows_gallery['image6'];
$image7=$rows_gallery['image7'];
$image8=$rows_gallery['image8'];
$image9=$rows_gallery['image9'];
$image10=$rows_gallery['image10'];

$created_datetime=$rows_gallery['created_datetime'];
?>
			<div class="col-lg-4 pos-rel">
<h4 class="clr-000 text-center fnt-fam fnt-17 marg-both-10"><?=$category_names; ?></h4>
<button class="btn-type left-arr" data-slick-prev="#projectslide<?=$SNO; ?>"><i class="far fa-arrow-left"></i></button> <button class="btn-type right-arr" data-slick-next="#projectslide<?=$SNO; ?>"><i class="far fa-arrow-right"></i></button>

<div class="vs-carousel"  data-slide-show="1" data-lg-slide-show="1" data-md-slide-show="1" data-sm-slide-show="1" data-slide-scroll="1" data-lg-slide-scroll="1" data-md-slide-scroll="1" data-sm-slide-scroll="1" id="projectslide<?=$SNO; ?>">

<?if($image1 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image1; ?>">
</div><? } ?>
<?if($image2 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image2; ?>">
</div><? } ?>
<?if($image3 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image3; ?>">
</div><? } ?>
<?if($image4 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image4; ?>">
</div><? } ?>
<?if($image5 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image5; ?>">
</div><? } ?>
<?if($image6 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image6; ?>">
</div><? } ?>
<?if($image7 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image7; ?>">
</div><? } ?>
<?if($image8 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image8; ?>">
</div><? } ?>
<?if($image8 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image9; ?>">
</div><? } ?>
<?if($image10 !=''){ ?>
<div class="text-center">
<img src="adminln/uploads/<?=$image10; ?>">
</div><? } ?>

</div>
</div>
<? } } ?>
			</div>

			
			<div class="about-btn text-center marg-tp-20 mobile-center">
<a href="gallery.php" class="vs-btn fnt-fam vs-btn-new">View More<i class="far fa-long-arrow-right"></i></a>

</div>
		</div>

</section>
<section class="padd-both-20">
	<div class="container wow fadeInUp" data-wow-delay="0.2s">
			<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20"><span class="sec-subtitle fnt-fam"> Guiding Dreams, Nurturing Talents</span>
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Team members</h2>
</div>
</div>

</div>
		<div class="row">
<div class="col-md-6 col-lg-4 col-xl-3">
<div class="team-style1">
<div class="team-img">
<a href="#">
<img src="nupura-mist/images-mist/img/webimages/banner/h1.jpg" alt="image"></a>
</div><div class="team-content"><h3 class="team-title"><a class="text-inherit fnt-fam">Preethikhaa Ravichanthaar
</a></h3>
</div>
</div>
</div>
<div class="col-md-6 col-lg-4 col-xl-3">
<div class="team-style1">
<div class="team-img">
<a href="#">
<img src="nupura-mist/images-mist/img/webimages/banner/h2.jpg" alt="image"></a>
</div><div class="team-content"><h3 class="team-title"><a class="text-inherit fnt-fam">Rekha Venkat
</a></h3>
</div>
</div>
</div>
<div class="col-md-6 col-lg-4 col-xl-3">
<div class="team-style1">
<div class="team-img">
<a href="#">
<img src="nupura-mist/images-mist/img/webimages/banner/h3.jpg" alt="image"></a>
</div><div class="team-content"><h3 class="team-title"><a class="text-inherit fnt-fam">Parimala Ramagundam
</a></h3>
</div>
</div>
</div>

<div class="col-md-6 col-lg-4 col-xl-3">
<div class="team-style1">
<div class="team-img">
<a href="#">
<img src="nupura-mist/images-mist/img/webimages/banner/h4.jpg" alt="image"></a>
</div><div class="team-content"><h3 class="team-title"><a class="text-inherit fnt-fam">Divya Kayambu
</a></h3>
</div>
</div>
</div>
<div class="about-btn mobile-center text-center">
<a href="our-team-details.php" class="vs-btn fnt-fam vs-btn-new ">Know More<i class="far fa-long-arrow-right"></i></a>
</div>
</div></div></section>
<section class="padd-both-20" data-bg-src="assets/img/bg/testi-bg-4-1.jpg">
	<div class="container wow fadeInUp" data-wow-delay="0.2s">
		<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20"><span class="sec-subtitle fnt-fam"> Happy  Students</span>
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Testimonials</h2>
</div>
</div>

</div>
				<div class="row testi-style2-slide vs-carousel" data-slide-show="2" data-md-slide-show="2"><div class="col-xl-6"><div class="testi-style2"><div class="testi-body">
					
				<div class="media-body"><p class="testi-text clr-000 fnt-fam">“Nupura's Bharatanatyam classes are pure artistry in motion. Every step tells a story.”</p>
				</div>
			</div>
				<h3 class="testi-name fnt-fam">Reba</h3>
				
			</div>
			</div>
				<div class="col-xl-6">
					<div class="testi-style2"><div class="testi-body">
				<div class="media-body"><p class="testi-text clr-000 fnt-fam">“As a beginner, I found Bharatanatyam at Nupura incredibly enriching. Their teaching style is exceptional. ”</p>
				</div>
			</div><h3 class="testi-name fnt-fam">Sowmiya</h3>
				
			</div>
			</div>
      <div class="col-xl-6">
          <div class="testi-style2"><div class="testi-body">
        <div class="media-body"><p class="testi-text clr-000 fnt-fam">“Nupura School made me fall in love with Bharatanatyam. Their dedication is inspiring ”</p>
        </div>
      </div><h3 class="testi-name fnt-fam">Nithya sri</h3>
        
      </div>
      </div>
			<div class="col-xl-6">
					<div class="testi-style2"><div class="testi-body">
				<div class="media-body"><p class="testi-text clr-000 fnt-fam">“Nupura's coding and robotics classes are mind-boggling. Learning tech here is an adventure!”</p>
				</div>
			</div><h3 class="testi-name fnt-fam">Suraj Randiv</h3>
				
			</div>
			</div>
			<div class="col-xl-6">
					<div class="testi-style2"><div class="testi-body">
				<div class="media-body"><p class="testi-text clr-000 fnt-fam">“Bollywood dance here is pure joy! High-energy moves, vibrant tunes, and a fantastic community.”</p>
				</div>
			</div><h3 class="testi-name fnt-fam">Priya Chandran</h3>
				
			</div>
			</div>
			<div class="col-xl-6">
					<div class="testi-style2"><div class="testi-body">
				<div class="media-body"><p class="testi-text clr-000 fnt-fam">“Intricate rhythms, emotional depth - classical music classes at Nupura are a musical treasure”</p>
				</div>
			</div><h3 class="testi-name fnt-fam">Rithika</h3>
				
			</div>
			</div>
				<div class="col-xl-6">
					<div class="testi-style2"><div class="testi-body">
					<div class="media-body"><p class="testi-text clr-000 fnt-fam">“Discovering classical music at Nupura has been a harmonious journey of melodies and emotions.”</p></div>
			</div>
				<h3 class="testi-name fnt-fam">Kaviya</h3>
			</div>
			</div>

      <div class="col-xl-6">
          <div class="testi-style2"><div class="testi-body">
          <div class="media-body"><p class="testi-text clr-000 fnt-fam">“Nupura's classical music classes touched my soul. A truly transformative musical experience. ”</p></div>
      </div>
        <h3 class="testi-name fnt-fam">Vishnu priya</h3>
      </div>
      </div>


      <div class="col-xl-6">
          <div class="testi-style2"><div class="testi-body">
          <div class="media-body"><p class="testi-text clr-000 fnt-fam">“Learning folk dances from different regions has been a joyful cultural journey. Thanks, Nupura.”</p></div>
      </div>
        <h3 class="testi-name fnt-fam">Ruvanthika</h3>
      </div>
      </div>

      <div class="col-xl-6">
          <div class="testi-style2"><div class="testi-body">
          <div class="media-body"><p class="testi-text clr-000 fnt-fam">“Folk dance at Nupura brings our culture to life. Dancing here feels like celebrating heritage.”</p></div>
      </div>
        <h3 class="testi-name fnt-fam">Nandhini Devi
</h3>
      </div>
      </div>


			</div>
			</div>
			</section>




<section class="vs-blog-wrapper padd-both-20">
	<div class="container wow fadeInUp" data-wow-delay="0.2s">
	<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20">
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Enquiry</h2>
</div>
</div>

</div>
<div class="row">
	<div class="col-lg-6">
		<div class="text-center dis-full-none">
			<img src="nupura-mist/images-mist/img/webimages/enquiry.png">
		</div>
	</div>
<div class="col-lg-6 ">
	<div class="contact-box">
		<h3 class="contact-box__title h4 fnt-fam">Drop us a mail</h3>
		<div class="text-center"><? if($msg !=''){ ?>
<div class="alert alert-success mt-3" role="alert"><?=$msg; ?></div>

<? } ?>
<? if($errors !=''){ ?>
<div class="alert alert-danger mt-3" role="alert"><?=$errors; ?></div>

<? } ?></div>
		<p class="contact-box__text fnt-fam">We’re Ready To Help You</p>
<form class="" action="#" method="POST">
<div class="row gx-20">
<div class="col-md-6 form-group fnt-fam">
<input type="text" name="name" id="name" placeholder="Your Name"> <i class="fa fa-user"></i>
</div>
<div class="col-md-6 form-group fnt-fam"><input type="email" name="email" id="email" placeholder="Email Address"> <i class="fa fa-envelope"></i>
</div>
<div class="col-md-6 form-group fnt-fam"><input type="text" name="phone" id="phone" placeholder="Phone Number"> <i class="fa fa-phone-alt"></i>
</div>
<div class="col-md-6 form-group fnt-fam">
	<select name="service" id="subject"><option selected="selected" disabled="disabled" hidden>Select Services</option>
	<option value="Dance">Dance</option>
	<option value="Carnatic Music">Carnatic Music</option>

	<option value="Arts Class">Arts Class</option><option value="Coding for Robotics">Coding for Robotics</option></select></div>

<div class="col-12 form-group fnt-fam"><textarea name="message" id="message" placeholder="Type Your Message"></textarea></div>
<div class="col-12 text-center">
<button class="vs-btn vs-btn-new fnt-fam" name="Submit">Submit Message<i class="far fa-arrow-right"></i></button>
</div>

</div>
</form>
	
	</div>
</div>

</div></div></div></section>
<section class="vs-blog-wrapper padd-both-20">
	<div class="container wow fadeInUp" data-wow-delay="0.2s">
	<div class="row justify-content-center justify-content-lg-between align-items-center">
	<div class="col-md-12 col-lg-12 text-center">
	<div class="title-area marg-btm-20"><span class="sec-subtitle fnt-fam"> Blog</span>
	<h2 class="sec-title3 h1 fnt-fam fnt-28">Latest Updates</h2>
</div>
</div>

</div>
<div class="row">

	<? 
$select_blog = mysqli_query($conn,"select * from blogs where status=1 order by id desc limit 3 ");
if(mysqli_num_rows($select_blog) >> 0){
?>
<? while($rows_blog = mysqli_fetch_array($select_blog)){
$blog_id=$rows_blog['id'];
$title=$rows_blog['title'];
$url=$rows_blog['url'];
$published_by=$rows_blog['published_by'];
$short_description=$rows_blog['short_description'];
$image1=$rows_blog['image1'];
$created_datetime=$rows_blog['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?>
	<div class="col-xl-4">
	<div class="vs-blog blog-style2">
	<div class="blog-img">
	<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><img src="adminln/uploads/<?=$image1; ?>" alt="" title="" class="w-100"></a>
<div class="blog-content">
	<div class="blog-meta fnt-fam">
	<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>">
<i class="far fa-calendar"></i>
<?=date('F d', strtotime($created_datetime))?></a>
<a href="blog.php">
 <i class="fa fa-user"></i>
by <?=$published_by;?></a>
</div>
<h3 class="blog-title mar-b h6">
<a class="fnt-fam clr-000 blogwordswrp" href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><?=$title; ?></a>
</h3>
<p class="blog-text fnt-fam clr-000 blogwordswrp-2 mar-b"><?=$short_description; ?></p>
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>" class="vs-btn fnt-fam style3">Read Details<i class="far fa-arrow-right"></i></a>
</div>
</div>
</div>
</div>

<? } } ?>





</div>
</div>
</section>
<? include "footer.php" ?>
<a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>
<script src="nupura-mist/file-mist/js/vertical-scroll.js"></script>
<script type="text/javascript">
	$(function(){
  var tickerLength = $('.test ul li').length;
  var tickerHeight = $('.test ul li').outerHeight();
  $('.test ul li:last-child').prependTo('.test ul');
  // $('.test ul').css('marginTop',-tickerHeight);
  function moveTop(){
    $('.test ul').animate({
      top : -tickerHeight
    },800, function(){
     $('.test ul li:first-child').appendTo('.test ul');
      $('.test ul').css('top','');
    });
   }
  setInterval( function(){
    moveTop();
  }, 5000);
  });
</script>
<script src="nupura-mist/file-mist/js/vendor/jquery-3.6.0.min.js"></script>
<script src="nupura-mist/file-mist/js/app.min.js"></script>
<script src="nupura-mist/file-mist/js/layerslider.utils.js"></script>
<script src="nupura-mist/file-mist/js/layerslider.transitions.js"></script>
<script src="nupura-mist/file-mist/js/layerslider.kreaturamedia.jquery.js"></script>
<script src="nupura-mist/file-mist/js/main.js"></script>

	<script type="text/javascript">

$.fn.jQuerySimpleCounter = function( options ) {
var settings = $.extend({
start:  0,
end:    100,
easing: 'swing',
duration: 400,
complete: ''
}, options );
var thisElement = $(this);
$({count: settings.start}).animate({count: settings.end}, {
duration: settings.duration,
easing: settings.easing,
step: function() {
var mathCount = Math.ceil(this.count);
thisElement.text(mathCount);
},
complete: settings.complete
});
};

$('#number1').jQuerySimpleCounter({end: 5,duration: 20000});
$('#number2').jQuerySimpleCounter({end: 50,duration: 20000});
$('#number3').jQuerySimpleCounter({end: 10,duration: 20000});
$('#number4').jQuerySimpleCounter({end: 700,duration: 20500});

$('.about-me-img').hover(function(){
$('.authorWindowWrapper').stop().fadeIn('fast').find('p').addClass('trans');
}, function(){
$('.authorWindowWrapper').stop().fadeOut('fast').find('p').removeClass('trans');
});

</script>
</script>
</body>

</html>