<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$appoinment_status=$_POST['appoinment_status'];

$update_gallery=mysqli_query($conn,"update setting set appoinment_status='$appoinment_status', modified_datetime='$currentTime' where id='1' ");
   
$select_setting=mysqli_query($conn,"select * from setting where id='1' ");
$row_setting=mysqli_fetch_array($select_setting);
$appoinment_status=$row_setting['appoinment_status']; 
if(mysqli_num_rows($select_setting)>>0){ 

  

?>
<div class="toggle" style="float:left;">
    <input type="radio" value="0" name="radio" onclick="getval(this.value);"<? if($appoinment_status == 0) { ?>checked<? } ?>>
    <input type="radio" value="1" name="radio" onclick="getval(this.value);"<? if($appoinment_status == 1) { ?>checked<? } ?>>
    <div class="toggle__pointer"></div>
  </div>
<? } ?>
