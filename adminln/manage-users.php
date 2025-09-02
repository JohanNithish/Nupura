<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

$category_name = addslashes($category_name);
$meta_title = addslashes($meta_title);
$meta_keywords = addslashes($meta_keywords);
$meta_description = addslashes($meta_description);


if($Submit=='Add')
{
     $Password_encode = encrypt_decrypt('encrypt', $user_password);

$insert_user=mysqli_query($conn,"INSERT INTO user set user_type = '1',  UserName = '$mobile', name = '$name', status = '$status',    password = '$Password_encode',   AddedDate = '$currentTime' ");

if($insert_user)
{
$msg = 'User Added Successfully';
header('Location:manage-users.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';

}

}

if($Submit=='Update')
{
	 $Password_encode = encrypt_decrypt('encrypt', $user_password);

$update_user=mysqli_query($conn,"update user set user_type = '1',   UserName = '$mobile', name = '$name', status = '$status',  password = '$Password_encode',   UpdatedDate = '$currentTime'  $subQry where id='$MenuId'");


if($update_user)
{
$msg = 'User Updated Successfully';
header('Location:manage-users.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';
}

}

if($act=='delete' && $id>0) 
{
$select_student_image=mysqli_query($conn,"select * from  student where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_student_image);

  
    
    $student_DeleteValues = mysqli_query($conn,"delete from user where id = '$ID' ");
   if($student_DeleteValues)
   {
      $alert_msg = 'Student Details Deleted Successfully';
      header('Location:manage-users.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:manage-users.php?alert_msg='.$alert_msg);
   }

}
 


?>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">User</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-af251c"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List User</li>
</ol>
</nav>
</div>
<div class="ms-auto">
<div class="col">
<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(0)">Add User</button>
<!-- Modal -->

</div>
</div>
</div>

<h6 class="mb-0 text-uppercase">List User</h6>
<hr/>
<?  $select_user=mysqli_query($conn,"select * from  user where user_type !=0 order by Id desc "); 

if(mysqli_num_rows($select_user)>>0){ 

?>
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
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th class="ds-none">SNO</th> 

<th>Name</th>

<th>Mobile & Password</th>


<th>Status</th>

<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_user=mysqli_fetch_array($select_user))

{ 
$SNo = $SNo + 1; 
$User_id=$row_user['Id'];
$user_type=$row_user['user_type'];
$UserName=$row_user['UserName'];
$mobile=$row_user['mobile'];
$email_id=$row_user['email_id'];
$name=$row_user['name'];
$status=$row_user['status'];
$created_datetime=$row_user['created_datetime'];
$password=$row_user['Password'];

$Password_decode = encrypt_decrypt('decrypt', $password);


if($status == 1){
$status='<span class="label-custom label label-default">Active</span>';
}else{
$status='<span class="label-danger label label-default">Inactive</span>'; 
}

if($user_type == 1){
$user_type='<span class="label-custom label label-default">Data Entry</span>';
}else if($user_type == '2'){
$user_type='<span class="label-danger label label-default">Approval</span>'; 
}else if($user_type == '5'){
$user_type='<span class="label-danger label label-default">Petition Entry</span>'; 
}else{
	$user_type='<span class="label-danger label label-default">Management</span>'; 

}
?>
<tr>
	<td class="ds-none"><?=$SNo; ?></td>
<? /* <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td> */ ?>

<td><?=$name; ?></td>
<td><b>Username :</b> <?=$UserName; ?><br><b>Password : </b> <?=$Password_decode; ?></td>

<td><?=$status; ?></td>

<td>
<div class="d-flex order-actions">

<a href="#" class="btn btn-add btn-sm" data-bs-toggle="modal" data-bs-target="#exampleExtraLargeModal" onClick="getedit(<?=$User_id; ?>)"><i class="bx bxs-edit"></i></a>
<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-users.php?act=delete&id=<?=$User_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<div class="modal fade" id="exampleExtraLargeModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-l">
<div class="modal-content">
<div class="modal-header">
<!-- <h5 class="modal-title">Add Menu</h5> -->
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">
<div><i class="bx bxs-user me-1 font-22 color-af251c"></i>
</div>
<h5 class="mb-0 text-primary color-af251c">Add Users</h5>
</div>
<hr>

<div id="output"></div>
</div>
</div>
</div>

</div>
</div>
</div>

<script>

function getedit(val){


$.ajax({
url: "ajax-modal.php", 
type: "POST",
data: "id="+val+"&act=users",
success: function(result){

$("#output").html(result);
}});
}

</script>	
<?php

}

include 'template.php';

?>