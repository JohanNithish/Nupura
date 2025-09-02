<!doctype html>
<html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>Video Gallery</title>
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
<h1 class="breadcumb-title">Gallery</h1>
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

<h2 class="sec-title3 h1 fnt-fam fnt-28">Our Video Gallery</h2>

</div>

</div>

<div class="gallerybtn filter-menu1 filter-menu-active wow fadeInUp wow-animated" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
<a href="gallery.php" >Photos</a> 
<a href="#" class="active">Videos</a> 
</div>
<div class="row">
 <? 
$select_gallery=mysqli_query($conn,"select * from  gallery  where 1=1 and type ='Video' $subqry order by id desc "); 
if(mysqli_num_rows($select_gallery)>>0){
?>
<?   
$SNo = 0;
while($row_gallery=mysqli_fetch_array($select_gallery))

{ 
$SNo = $SNo + 1; 
$gallery_id=$row_gallery['id'];
$title=$row_gallery['title'];

$youtube_url=$row_gallery['youtube_url'];
$status=$row_gallery['status'];
$description=$row_gallery['description'];
$created_datetime=$row_gallery['created_datetime'];
?>
<div class="col-md-6 col-lg-4 Business ">

<div class="cl-4-split">
<iframe width="100%" height="350px" src="https://www.youtube.com/embed/<?=$youtube_url?>">
</iframe>

</div>
</div><? } } ?>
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