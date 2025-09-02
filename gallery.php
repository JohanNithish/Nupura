<!doctype html>
<html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>Gallery</title>
<meta name="author" content="">
<meta name="description" content=""><meta name="keywords" content="">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
<link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;500;600;700&amp;family=Fira+Sans:wght@400;500&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
<link rel="icon"  href="nupura-mist/images-mist/img/webimages/favicon.png">
<link rel="stylesheet" href="nupura-mist/file-mist/css/app.min.css">
<link rel="stylesheet" href="nupura-mist/file-mist/css/fontawesome.min.css">
<link rel="stylesheet" href="nupura-mist/file-mist/css/style.css">
</head>
<body>
<? include "header.php" ?>
<div class="breadcumb-wrapper" data-bg-src="nupura-mist/images-mist/img/breadcumb/breadcumb-bg.jpg">
<div class="container z-index-common">
<div class="breadcumb-content">
<h1 class="breadcumb-title">Photo Gallery</h1>
<div class="breadcumb-menu-wrap"><ul class="breadcumb-menu">
<li>
<a href="index.php">Home</a></li>
<li>
Gallery</li>
</ul>
</div>
</div>
</div>
</div>

<section class="padd-both-30">
<div class="container">
<div class="row justify-content-center justify-content-lg-between align-items-center">
<div class="col-md-12 col-lg-12 text-center">

<h2 class="sec-title3 h1 fnt-fam fnt-28">Our Photo Gallery</h2>

</div>

</div>

<div class="gallerybtn filter-menu1 filter-menu-active wow fadeInUp wow-animated" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
	
	<a href="#" class="active">Photos</a> 
	<a href="video-gallery.php" >Videos</a> 
	
</div>
<div class="row">

 <? 
$select_gallery=mysqli_query($conn,"select * from  gallery  where status='1' and type='Photo' order by id desc"); 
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

</div>

</section>

<? include "footer.php" ?>
<a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>
<script src="nupura-mist/file-mist/js/vendor/jquery-3.6.0.min.js"></script>
<script src="nupura-mist/file-mist/js/app.min.js"></script>
<script src="nupura-mist/file-mist/js/main.js"></script>

</body>

</html>