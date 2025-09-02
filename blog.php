<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$currentTime = date('Y-m-d H:i:s');
?>

<!doctype html>
<html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Blog</title>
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
<h1 class="breadcumb-title">Blog</h1>
<div class="breadcumb-menu-wrap"><ul class="breadcumb-menu">
<li>
	<a href="index.php">Home</a></li>
<li>
Blog</li>
</ul>
</div>
</div>
</div>
</div>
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
$select_blog = mysqli_query($conn,"select * from blogs where status=1 order by id desc ");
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
<h3 class="blog-title h6">
<a class="fnt-fam clr-000 blogwordswrp" href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><?=$title; ?></a>
</h3>
<p class="blog-text fnt-fam clr-000 blogwordswrp-2"><?=$short_description; ?></p>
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
<script src="nupura-mist/file-mist/js/vendor/jquery-3.6.0.min.js"></script>
<script src="nupura-mist/file-mist/js/app.min.js"></script>
<script src="nupura-mist/file-mist/js/main.js"></script>

	</body>

</html>