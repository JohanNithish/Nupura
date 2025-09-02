<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Test = $_GET['slug_url'];
$url = str_replace('-',' ',$Test);

$select_product_id=mysqli_query($conn,"select * from blogs where url='$url' limit 1"); 
$rows_R=mysqli_fetch_array($select_product_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

?>
<!DOCTYPE html>
<html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Blog Details</title>
  <meta name="author" content="">
  <meta name="description" content=""><meta name="keywords" content="">
  <meta name="robots" content="INDEX,FOLLOW">
  <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;500;600;700&amp;family=Fira+Sans:wght@400;500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
  <link rel="icon"  href="<?=get_absolute_directory_path()?>nupura-mist/images-mist/img/webimages/favicon.png">
  <link rel="stylesheet" href="<?=get_absolute_directory_path()?>nupura-mist/file-mist/css/app.min.css">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>nupura-mist/file-mist/css/fontawesome.min.css">
<link rel="stylesheet" href="<?=get_absolute_directory_path()?>nupura-mist/file-mist/css/style.css">



<style type="text/css">
 
  p:empty { display: none; }

	table {

  border-collapse: collapse;
 
  width: 100%;
  table-layout: fixed;
}

table caption {
  font-size: 1.5em;
  margin: .5em 0 .75em;
}

table tr {
  background-color: #f8f8f8;
  border: 1px solid #000;
  padding: .35em;
}

table th,
table td {
  padding: 10px;
  text-align: center;
  border: 1px solid #000;
}

table th {
  font-size: .85em;
  letter-spacing: .1em;
  text-transform: uppercase;
}

@media screen and (max-width: 600px) {
 table{
        overflow-x: auto !important;
        display: block;
        border-collapse: collapse;
 
  width: 100% !important;
    }
}
</style>
</head>

<body>

<? include "header.php" ?>

<div class="breadcumb-wrapper background-image" style="background-image: url(&quot;<?=get_absolute_directory_path()?>nupura-mist/images-mist/img/breadcumb/breadcumb-bg.jpg&quot;);">
<div class="container z-index-common">
<div class="breadcumb-content">
<h1 class="breadcumb-title">
Blog Details</h1>
<div class="breadcumb-menu-wrap">
<ul class="breadcumb-menu">
<li>
<a href="index.php">
Home</a>
</li>
<li>
Blog Details</li>
</ul>
</div>
</div>
</div>
</div>


<section class="vs-blog-wrapper blog-details padd-both-30">
<div class="container">
<div class="row gx-40">
<div class="col-lg-8">
<div class="vs-blog blog-single">
<div class="blog-img">
<img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="Blog Image">
</div>
<div class="blog-content">
<div class="blog-meta">
<a class="fnt-fam clr-000" href="#">
<i class="far fa-calendar"></i>
<?=date('F d', strtotime($created_datetime))?></a>
 <a class="fnt-fam clr-000" href="#">
 <i class="fa fa-user"></i>
by <?=$published_by; ?></a>
</div>
<h2 class="blog-title clr-000 fnt-fam fnt-20">
<?=$title; ?></h2>
<p class="fnt-fam clr-000"><?=$content; ?></p>
</div>

</div>
</div>
<div class="col-lg-4">
<aside class="sidebar-area">


<div class="widget">
<h3 class="widget_title fnt-fam">
Recent Posts</h3>

<div class="recent-post-wrap">
  <? 
$select_blog = mysqli_query($conn,"select * from blogs where status=1 and url !='$url' order by id desc limit 4");
if(mysqli_num_rows($select_blog) >> 0){
while($rows_blog = mysqli_fetch_array($select_blog)){
                     $blog_id=$rows_blog['id'];
                     $title=$rows_blog['title'];
                     $url=$rows_blog['url'];
                     $published_by=$rows_blog['published_by'];
                      $short_description=$rows_blog['short_description'];
                     $image1=$rows_blog['image1'];
                     $created_datetime=$rows_blog['created_datetime'];
                      $ProductSlog = str_replace(' ','-',$url);
?> 
<div class="recent-post">
<div class="media-img">
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>">
<img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="Blog Image">
</a>
</div>
<div class="media-body">
<h4 class="post-title">
<a class="text-inherit blogwordswrp-2 fnt-fam" href="<?=get_absolute_url('blog', $ProductSlog, '')?>">
<?=$title; ?></a>
</h4>
<div class="recent-post-meta fnt-fam ">
<a class="clr-000" href="<?=get_absolute_url('blog', $ProductSlog, '')?>">
<?=date('F d', strtotime($created_datetime))?></a>
</div>
</div>
</div>
<? } } ?>

</div>
</div>

</aside>
</div>
</div>
</div>
</section>



<? include "footer.php" ?>
<a href="<?=get_absolute_directory_path()?>#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>

<script src="<?=get_absolute_directory_path()?>nupura-mist/file-mist/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="<?=get_absolute_directory_path()?>nupura-mist/file-mist/js/app.min.js"></script>
    
  </script><script src="<?=get_absolute_directory_path()?>nupura-mist/file-mist/js/main.js"></script>
<script>
 $('strong').each(function() {
    var $this = $(this);
    if($this.html().replace(/\s|&nbsp;/g, '').length == 0)
        $this.remove();
});


  $('p').each(function() {
    var $this = $(this);
    if($this.html().replace(/\s|&nbsp;/g, '').length == 0)
        $this.remove();
});
  $('p:empty').hide()

</script>

</body>
</html>