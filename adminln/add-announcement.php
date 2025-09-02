<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$filename5 = $_FILES['file5']['name'];
$filesize5 = $_FILES['file5']['size'];
$ext5 = strtolower(substr(strrchr($filename5, "."), 1));
$image_size5 = ($filesize5 / 1024);

if($filename5 != '')
{
if($ext5 == 'pdf')
{
$path5 = time().'_'.str_replace(" ","_",$filename5);
$image_path5 = "uploads/events-pdf/".$path5;
$up_path5 = "events-pdf/".$path5;
copy($_FILES['file5']['tmp_name'],$image_path5);
chmod($image_path5,0777);
$img_subqry .= ", uploads = '$up_path5'";

}
}
$tittle = addslashes($tittle);
$description = addslashes($description);



if(isset($_POST['Submit']))
{
if($Submit=='Add')
{
if($type == 'URL'){
$url = $url;
$uploads = '';

}
if($type == 'Uploads'){
$uploads = $uploads;
$url = '';
}

$insert_announcement=mysqli_query($conn,"insert into announcement set tittle = '$tittle', announcement_date = '$announcement_date',type = '$type', description = '$description',url = '$url', status = '$status',is_new= '$is_new', created_datetime = '$currentTime' $img_subqry ");

if($insert_announcement)
{

$msg = 'Announcement Added Successfully';
header('Location:list-announcement.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}

}

if($Submit=='Update')
{

$select_announcement_image=mysqli_query($conn,"select * from  announcement where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_announcement_image);

if($path5 !='')
{ 
if($img_rows['uploads'] !='')
{

unlink('uploads/'.$img_rows['uploads']);


}
}

if($type == 'URL'){
$url = $url;
$uploads = '';

}
if($type == 'Uploads'){
$uploads = $uploads;
$url = '';

}
$update_announcement=mysqli_query($conn,"update announcement set tittle = '$tittle', announcement_date = '$announcement_date',type = '$type', description = '$description',url = '$url', status = '$status',is_new= '$is_new', modified_datetime='$currentTime' $img_subqry where id='$ID' ");
if($update_announcement)
{
$msg = 'Announcement Updated Successfully';
header('Location:list-announcement.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($ID !='') {
$select_announcement_id=mysqli_query($conn,"select * from  announcement where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_announcement_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>
<style>

input:required:focus {
border: 2px solid red;
outline: none;
}

</style>
<body >

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Announcement</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Announcement</li>
</ol>
</nav>
</div>
</div>

<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Announcement Info</h5>
<hr/>
</div>
<hr>
<div class="row g-3">

<div class="col-md-6">
<label for="inputtext" class="form-label">Tittle</label>
<input type="text" class="form-control" id="tittle" name="tittle" placeholder="Tittle" value="<?=$tittle; ?>">
</div>

<div class="col-md-6">
<label for="inputtext" class="form-label">Events Date</label>
<input type="date" class="form-control" id="announcement_date" name="announcement_date"  value="<?=$announcement_date; ?>">
</div>

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Type</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type" value="URL" <? if($type =='URL' || $type=='')  { echo 'checked'; } ?>  onclick="doDisplay(this);">

<label class="form-check-label" for="inlineRadio1">URL</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="type" id="type" value="Uploads" <? if($type =='Uploads') { echo 'checked'; } ?> onclick="doDisplay(this);">
<label class="form-check-label" for="inlineRadio1">Uploads</label>

</div>
</div>



<div class="col-6" id="URL"  style="<? if($ID !=''){ if($type == 'URL' ){ echo "display:block"; } else { echo "display:none"; } } else{  echo "display:block"; } ?>">
<label for="inputtext" class="form-label">URL</label>
<input type="text" class="form-control"  name="url"  value="<?=$url; ?>">
</div>

<div class="col-6" id="Uploads" style="<? if($ID !=''){ if($type == 'Uploads'){ echo "display:block"; } else { echo "display:none"; } }else { echo "display:none"; } ?>">
<label for="inputLastName" class="form-label"> Upload <span class="color-red">(PDF only) </span></label>
<input class="form-control" type="file" id="file5" name="file5">
<div id="output5">
<? if($uploads !='') { if(file_exists('uploads/'.$thumb_image5)) { $thumb_img_src5 = 'uploads/'.$thumb_image5; } else { $thumb_img_src5 = 'uploads/'.$uploads; } ?>
<!-- <a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> </a> --><br> <img src="assets/images/Our/pdf.png" style=" max-height:100px;">
<? } ?>
</div>
</div>





<div class="col-12">
<label for="inputAddress" class="form-label">Description</label>
<textarea class="form-control" id="inputAddress" placeholder="Description..." rows="2" name="description" required><?=stripslashes($description)?></textarea>
</div>

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Is New</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="is_new" id="is_new" value="1" <? if($is_new =='1' || $is_new=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Yes</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="is_new" id="is_new" value="0" <? if($is_new =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">No</label>

</div>

</div>


<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
</div>
</div>
</div>

</div>  

<div class="row g-3">

<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

</div>
</div>
</form>

<script>
function doDisplay(radio)
{
switch (radio.value)
{
case "URL":
document.getElementById("URL").style.display = "inline";
document.getElementById("Uploads").style.display = "none";

break;
case "Uploads":
document.getElementById("URL").style.display = "none";
document.getElementById("Uploads").style.display = "inline";

break;

}
}
</script>

<?php
}
include 'template.php';
?>