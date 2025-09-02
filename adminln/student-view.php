<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
include "image-upload-script.php";
$ID=$_GET['id'];
$msg=$_GET['msg'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$currentdate = date('Y-m-d');

if($ID !='') {
$select_student_id=mysqli_query($conn,"select * from  student where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_student_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
?>
<style>
p{
	margin-bottom: 5px;
}
</style>
<div id="ClientNameVCB">
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Student Info</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Student Info</li>
</ol>
</nav>
</div>
</div>
<form action="#" method="post" enctype="multipart/form-data" onsubmit="return validateForm(this)" name="form1">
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
<div class="col-xl-6 ">
<div class="card border-top border-0 border-4 ">
<div class="card-body p-5">
<div class="row g-3">
<h5>Student Details</h5>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">First Name</h6>
</div>

<div class="col-md-6">
 <p for="client_name" class="client"><?=$first_name; ?></p>
</div> 

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Last Name</h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$last_name; ?></p>
</div>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">DOB</h6>
</div>

<div class="col-md-6">
 <p for="client_name" class="client"><?=date('d-m-Y', strtotime($dob))?></p>
</div> 

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Age</h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$age; ?></p>
</div>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Contact Number</h6>
</div>

<div class="col-md-6">
 <p for="client_name" class="client"><?=$contact_number; ?> </p>
</div> 

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Email ID</h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$email; ?></p>
</div>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Parent name</h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$parent_name; ?>  </p>
</div>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Address</h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$address ; ?></p>
</div>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Course</h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$course ; ?></p>
</div>

<div class="col-md-6">
<h6 for="inputFirstName" class="form-label">Consent for Photos </h6>
</div>

<div class="col-md-6">
<p for="client_name" class="client"><?=$consent; ?> </p>
</div>



 
</div>
  </div>
  </div>
  </div>

  


 
</div>
</div>

</form>
<script>
function getclilentvcb(val){

$.ajax({
url: "fetch-client-vcb.php", 
type: "POST",
data: "company_name="+val,
success: function(result){
$("#ClientNameVCB").html(result);
}});
}
</script>
<?php
}
include 'template.php';
?>