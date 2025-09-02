<?
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID = $_POST['id'];

if($_POST['act']=='users') 
{ 
if($ID !='0') {
$select_user=mysqli_query($conn,"select * from user where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_user);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$RandomPasss = encrypt_decrypt('decrypt', $Password);

}


?>
<form action="#" method="post" class="row g-3" enctype="multipart/form-data">


<div class="col-md-6">
<label for="inputMenu" class="form-label">Name</label>
<input type="text" class="form-control" id="name" name="name" value="<?=$name; ?>" placeholder="Name" required >
<input type="hidden" class="form-control"  name="MenuId" value="<?=$ID; ?>" placeholder="Menu" required>
</div>
<div class="col-md-6">
<label for="inputMenu" class="form-label">Mobile</label>
<input type="text" class="form-control" id="mobile" name="mobile" value="<?=$UserName; ?>" placeholder="Mobile" required >
</div>

<div class="col-md-6">
<label for="inputMenu" class="form-label">Password</label>
<input type="text" class="form-control" id="password" name="user_password" value="<?=$RandomPasss; ?>" placeholder="Password">
</div>

<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio1" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>

<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="inlineRadio2" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio2">Inactive</label>

</div>

</div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" value="<? if($ID !='0') {   echo  "Update"; } else echo "Add";?>" >
</div>
</form>

<? }  ?>
