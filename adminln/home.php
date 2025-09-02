<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';

$sel_total_std = mysqli_query($conn,"select * from student order by id desc");
$total_std = mysqli_num_rows($sel_total_std);

$sel_total_blog = mysqli_query($conn,"select * from blogs order by id desc");
$total_blog = mysqli_num_rows($sel_total_blog);

$sel_total_anc = mysqli_query($conn,"select * from announcement order by id desc");
$total_anc = mysqli_num_rows($sel_total_anc);
?>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

<div class="col">
<div class="card radius-10 bg-success Order">
<div class="card-body"><a href="manage-student.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Total Student</p>
<h4 class="my-1 text-white"><?=$total_std; ?></h4>

</div>
<div class="widgets-icons bg-white text-success ms-auto"><i class="fadeIn animated bx bx-comment-add"></i>
</div>
</div></a>
</div>
</div>
</div>

<div class="col">
<div class="card radius-10 bg-primary  Packed bg-gradient">
<div class="card-body">
<a href="list-blog.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Blogs</p>
<h4 class="my-1 text-white"><?=$total_blog; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="bx bx-book-open"></i>
</div>
</div></a>
</div>
</div>
</div>
<div class="col">
<div class="card radius-10 bg-danger Shipped bg-gradient">
<div class="card-body">
<a href="list-announcement.php">
<div class="d-flex align-items-center">
<div>
<p class="mb-0 text-white">Announcement</p>
<h4 class="my-1 text-white"><?=$total_anc; ?></h4>
</div>
<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bxs-bell-ring"></i>
</div>
</div></a>
</div>
</div>
</div>

</div>
   <?php
   
}

include 'template.php';

?>