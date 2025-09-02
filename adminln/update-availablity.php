<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
include 'adminln/dilg/cnt/join.php';
include 'global-functions.php';
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Mobile = $_SESSION['mobile'];
if($_SESSION['mentor_type'] == "Mentee"){
 header('location:dashboard.php');
}

//$Emails ='sujith123tws@gmail.com, sujithmistsolutions@gmail.com';
if($Mobile =='' || $_SESSION['cohort_type'] != ""){
header('Location:user-login.php');
}
$ID=$_SESSION['MenId'];
$Sessid=$_GET['id'];
$sel_orders=mysqli_query($conn,"select * from registration where id = '$ID'"); 
if(mysqli_num_rows($sel_orders)>>0){ 
$rows_R=mysqli_fetch_array($sel_orders);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$user_ID=$rows_R['id'];
$MBL = $mobile;
$Mentee_mobile = $_SESSION['mobile'];
$Mentor_mobile = $MBL;
$Specialization=explode(',',$specialization);
$Industry=explode(',',$industry);
}
if(isset($_POST['Request']))
{
$session_time = $session_hr.':'.$session_min.' '.$session_am;
$end_time = $end_hr.':'.$end_min.' '.$end_am;

if($session_mode == '0'){
$no_of_mentees = 1;
}else{
$no_of_mentees = $no_of_mentees; 
}
if($session_id ==''){ 
$insert_session=mysqli_query($conn,"INSERT INTO sessions set mentor_mobile='$Mentor_mobile', end_time='$end_time', session_mode='$session_mode', noof_mentees='$no_of_mentees', session_hours='$session_hours', topic='$session_topic', session_date='$session_date', session_time='$session_time', created_datetime = '$currentTime'" );
$lsid = $conn->insert_id;
$update_lastsesid1=mysqli_query($conn,"update sessions set session_id='$lsid' where id='$lsid'" );

$sel_ments=mysqli_query($conn,"select * from registration where  is_active='1' and mobile != '$Mobile' group by mobile order by id asc"); 
$MentessEmails = array();
while($rowMents = mysqli_fetch_array($sel_ments)){
$MentessEmails[] =$rowMents['email']; 
}
$Emails = implode( ', ', $MentessEmails );

$to = '';
$subject = "ISBA - New Mentoring Session #".$lsid;
$messages='<html><body><table width="90%" bgcolor="#FFFFFF" style="border:1px solid #BCC2CF;">
<tr>
<td width="100%" align="center"><table width="90%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
        <td align="left" height="30" style="color:#000;">Dear ISBA Members,</td>
        </tr>
         <tr>
        <td align="left" height="30" style="color:#000;">Greetings!</td>
        </tr>

        <tr>
        <td align="left" height="30" style="color:#000;">We are happy to inform you that '.$name.' '.$lname.' has expressed his availability as a Mentor on ('.date('d M Y', strtotime($session_date)).') between ('.$session_time.' and '.$end_time.') on the topic ('.$session_topic.').</td>
        </tr>
 <tr>
        <td align="left" height="30" style="color:#000;">Kindly fix the appointment online through <a href="https://isba.in" target="_blank">https://isba.in</a> or <a href="https://isbamentoring.in" target="_blank">https://isbamentoring.in</a>
</td>
        </tr>
 <tr>
        <td align="left" height="40" style="color: #000;">Warm regards
<br></td>
        </tr>
        <tr>
        <td align="left">ISBA Secretariat</td>
        </tr>
<tr>
<td height="30">&nbsp;</td>
</tr>
</table></td>
</tr>
</table></body></html>';

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@isbamentoring.in>' . "\r\n";
$headers .= 'From: ISBA <noreply@isbamentoring.in>' . "\r\n";
//$headers .= 'Bcc: <support@vatsanfoods.com>' . "\r\n";
$headers .= "Bcc: ".$Emails."\r\n"; #Your BCC Mail List
$headers .= 'Reply-To: ISBA <support@isbamentoring.in>' . "\r\n";
$res=mail($to, $subject, $messages, $headers, '-fnoreply@isbamentoring.in');


}else{
 $insert_session=mysqli_query($conn,"update sessions set session_time='$session_time',session_mode='$session_mode', noof_mentees='$no_of_mentees', topic='$session_topic', end_time='$end_time', session_hours='$session_hours' where session_id='$session_id'" );
}
if($insert_session)
{


$msg = 'Availability Fixed Successfully!!!';
 header('Location:update-availablity.php?msg='.$msg);
}
else
{
$msg = 'Could not able to register your details, try once again!!!';
}
}
if($act='delete' && $Sessid !=''){
 $delete_session=mysqli_query($conn,"delete from sessions where session_id='$Sessid'" );
 if($delete_session){
  $msg = 'Availability Deleted Successfully!!!';
 header('Location:update-availablity.php?msg='.$msg);
 }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ISBA</title>
<link rel="shortcut icon" type="image/x-icon" href="assets/img/Our/logo-color.png">
<link href="assets/css/styles.css" rel="stylesheet">
<link href="assets/select/chosen.min.css" rel="stylesheet" type="text/css"/>
 <link rel="stylesheet" href="assets/fullcalendar/css/fullcalendar.css" />
</head>
<style>
.chosen-container{
	width: 100% !important;
}
</style>
<body>
<div class="preloader"></div>
<div id="main-wrapper">
<? include "header.php"; ?>
<!-- End Navigation -->
<div class="clearfix"></div>
<div class="goodup-dashboard-wrap gray px-4 py-4">
<div class="goodup-dashboard-content">
<div class="dashboard-widg-bar d-block">
<div class="row">
<div class="col-xl-5 col-lg-5">
<div class="dashboard-list-wraps bg-white rounded mb-4">
<div class="dashboard-list-wraps-head br-bottom py-3 px-3">
<div class="dashboard-list-wraps-flx">
<h4 class="mb-0 ft-medium fs-md"><i class="fas fa-user me-2 theme-cl fs-sm"></i>Profile</h4>	
</div>
</div>
<div class="dashboard-list-wraps-body py-3 px-3">
<div class="dashboard-bookings-wraps">
<!-- Single booking List -->
<div class="dsd-single-bookings-wraps pb-0">

<div class="dsd-single-book-caption">
<div class="dsd-single-book-title dsflx"><h5 class="align-self-center"><?=$name.' '.$lname; ?><br><span class="txt-design color-000"><?=$organization_name.'-'.$designation; ?></span></h5><div class="Goodup-location color-000"></div>
<div class="dsd-single-book-thumb ml-20"><img src="adminln/uploads/profile-images/<?=$profile_picture; ?>" class="img-fluid circle" alt=""></div>	</div>
<div class="ico-content">

</div>
<div class="pref-bx mt-20">
	<div class="dashboard-list-wraps-head br-bottom py-1 px-1">
<div class="dashboard-list-wraps-flx">
<h4 class="mb-0 ft-medium  ment-title">Preferences</h4>	
</div>
</div>
<div class="dsd-single-item"><span class="dsd-item-title">Mentoring Hours:</span><span class="dsd-item-info"> <?=$hours; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Preference on Industry:</span><span class="dsd-item-info"><?=$industry; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Mode :</span><span class="dsd-item-info"><?=$mode; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Specialization :</span><span class="dsd-item-info"><?=$specialization; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Stage :</span><span class="dsd-item-info"><?=$stage; ?></span></div>
</div>
<div class="dsd-single-descr">
<!-- <div class="dsd-single-item"><span class="dsd-item-title">Mobile number:</span><span class="dsd-item-info"><?=$MBL; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Email id:</span><span class="dsd-item-info"><?=$email; ?></span></div> -->
<div class="dsd-single-item"><span class="dsd-item-title">City:</span><span class="dsd-item-info"><?=$city; ?></span></div>


<div class="dsd-single-item"><span class="dsd-item-title">Linkedin  :</span><span class="dsd-item-info"><?=$linkedinn; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Years of Experience :</span><span class="dsd-item-info"><?=$experience; ?></span></div>
<div class="dsd-single-item"><span class="dsd-item-title">Brief Profile :</span><span class="dsd-item-info"><?=$description; ?></span></div>
</div>
<div class="dsd-single-book-footer">
<a href="edit-profile.php"  class="btn btn-aprd mr-1"><i class="fas fa-edit me-1"></i>Update Profile</a>

</div>
</div>
</div>

</div>
</div>
</div>
</div>
<div class="colxl-7 col-lg-7 col-md-12">
	<div class="dashboard-list-wraps-head br-bottom py-3 px-3 bg-fff">
<div class="dashboard-list-wraps-flx">
<h4 class="mb-0 ft-medium fs-md">Fix Your Availability</h4>	
</div>
</div>
<? if($msg !=''){ ?> <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">

<div class="text-white" style="font-size: 14px;"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 10px;"></button>
</div> <? } ?>
	<div class="card">
<div class="card-body">
<div class="table-responsive">
<div id='calendar'></div>
</div>
<div class="dsd-single-book-footer">
<p class="note-p colr-red"></p><p class="note-tit"> Completed</p>
<p class="note-p colr-orange ml-30"></p><p class="note-tit"> Committed</p><p class="note-p colr-green ml-30"></p><p class="note-tit"> Available</p></div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<? include "footer.php";  ?>
<!-- Log In Modal -->
<div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="loginmodal" aria-hidden="true">
<div class="modal-dialog login-pop-form" role="document">
<div class="modal-content" id="loginmodal">
<div class="modal-headers">
<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
<span class="ti-close"></span>
</button>
</div>

<div id="output">
<div class="modal-body p-5">
<div class="text-center mb-4">
<h4 class="m-0 ft-medium"><?=$name.' '.$lname; ?></h4>
</div>
<form action="#" class="submit-form" method="post" onsubmit="return validateForm(this)" enctype="multipart/form-data">
<div class="row">
  <div class="col-md-12">     
<div class="form-group">
<label class="mb-1 color-000">Date</label><br>
<label class="mb-1 color-000" id="sesdate">Date</label>
<input type="hidden" class="form-control rounded bg-light" name="session_date" id="session_date" required="">
<input type="hidden" name="session_id" id="session_id">
</div></div>
 <div class="col-md-12">      
<div class="form-group">
<label class="mb-1 color-000">Session Topic</label><br>
<input type="text" class="form-control rounded " name="session_topic" id="session_topics" required="">
</div></div>
<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12">
<label for="inputAddress" class="form-label color-000 width-100" >Session Type</label>
<div class="form-check-inline form-group">
<input class="form-check-input" type="radio" name="session_mode" id="session_mode" value="0" <? if($session_mode =='0' || $session_mode=='') { echo 'checked'; } ?> onclick="getsestype(0);">
<label class="form-check-label" for="session_mode">One to One
</label>
</div>
<div class="form-check-inline form-group">
<input class="form-check-input" type="radio" name="session_mode" id="address_type1" value="1" <? if($session_mode =='1') { echo 'checked'; } ?> onclick="getsestype(1);">
<label class="form-check-label" for="address_type1">One to Many</label>
</div>
</div>
<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 ds-none" id="NoofMents">
<div class="form-group">
<label class="mb-1 color-000">No of Members</label>
<select class="form-control" name="no_of_mentees" id="no_of_menteesS">
  <option value="" <? if($no_of_mentees ==''){ echo "selected"; } ?>>Select No</option>
<option value="5" <? if($no_of_mentees =='5'){ echo "selected"; } ?>>5</option>
<option value="10" <? if($no_of_mentees =='10'){ echo "selected"; } ?>>10</option>
<option value="15" <? if($no_of_mentees =='15'){ echo "selected"; } ?>>15</option>
<option value="20" <? if($no_of_mentees =='20'){ echo "selected"; } ?>>20</option>
<option value="25" <? if($no_of_mentees =='25'){ echo "selected"; } ?>>25</option>
</select>
</div>
</div>
<div class="col-md-6">			
<div class="form-group">
<label class="mb-1 color-000">Starting Time</label>
<div class="row timess">
<div class="col-md-4">	
<select class="form-control pad-select" name="session_hr" id="session_hr" required="" onchange="calculateTime();"><option value="">Hr</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
<option value="6">6</option>
<option value="7">7</option>
<option value="8">8</option>
<option value="9">9</option>
<option value="10">10</option>
<option value="11">11</option>
<option value="12">12</option>
</select></div>
<div class="col-md-4">	
<select class="form-control pad-select" name="session_min" id="session_min" required="" onchange="calculateTime();"><option value="">Min</option>
<option value="00">00</option>
<option value="05">05</option>
<option value="10">10</option>
<option value="15">15</option>
<option value="20">20</option>
<option value="25">25</option>
<option value="30">30</option>
<option value="35">35</option>
<option value="40">40</option>
<option value="45">45</option>
<option value="50">50</option>
<option value="55">55</option>

</select></div>
<div class="col-md-4">	
<input type="hidden" id="session_hours" name="session_hours" required>
<select class="form-control pad-select" name="session_am" id="session_am" onchange="calculateTime();" required><option value="AM">AM</option>
<option value="PM">PM</option>
</select></div></div>
</div></div>
<div class="col-md-6 pl-30">      
<div class="form-group">
<label class="mb-1 color-000">Ending Time</label>
<div class="row timess">
<div class="col-md-4">  
<select class="form-control pad-select" name="end_hr" id="end_hr" required="" onchange="calculateTime();"><option value="">Hr</option>
<option value="1">1</option>
<option value="2">2</option>
<option value="3">3</option>
<option value="4">4</option>
<option value="5">5</option>
<option value="6">6</option>
<option value="7">7</option>
<option value="8">8</option>
<option value="9">9</option>
<option value="10">10</option>
<option value="11">11</option>
<option value="12">12</option>
</select></div>
<div class="col-md-4">  
<select class="form-control pad-select" name="end_min" id="end_min" required="" onchange="calculateTime();"><option value="">Min</option>
<option value="00">00</option>
<option value="05">05</option>
<option value="10">10</option>
<option value="15">15</option>
<option value="20">20</option>
<option value="25">25</option>
<option value="30">30</option>
<option value="35">35</option>
<option value="40">40</option>
<option value="45">45</option>
<option value="50">50</option>
<option value="55">55</option>

</select></div>
<div class="col-md-4">  
<select class="form-control pad-select" name="end_am" id="end_am" required  onchange="calculateTime();"><option value="AM">AM</option>
<option value="PM">PM</option>
</select></div></div>
</div>
</div>
</div>
<div class="col-md-12 mb-3">
<div id="totalhrs"></div></div>
<div class="form-group">
<button type="submit" class="btn btn-primary pad-3" name="Request"><i class="bx bxs-lock-open"></i>Update Availability</button>
<span id="delete"></span>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
<!-- End Modal -->
<a id="tops-button" class="top-scroll" title="Back to top" href="#"><i class="ti-arrow-up"></i></a>
</div>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/slick.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/dropzone.js"></script>
<script src="assets/js/counterup.js"></script>
<script src="assets/js/lightbox.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/js/daterangepicker.js"></script>
<script src="assets/js/lightbox.js"></script>		
<script src="assets/js/jQuery.style.switcher.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/fullcalendar/js/main.min.js"></script>
<script src="assets/select/chosen.jquery.min.js" type="text/javascript"></script>
<script src="assets/fullcalendar/js/moment.min.js"></script>
<script src="assets/fullcalendar/js/fullcalendar.min.js"></script>
 
<script>
$(document).ready(function() {
   var calendar = $('#calendar').fullCalendar({
    editable:true,
    header:{
     left:'prev,next ',
     center:'title',
     right:'month,agendaWeek,agendaDay'
    },
    events: 'load.php?mentor=<?=$Mentor_mobile; ?>',
    selectable:true,
    selectHelper:true,
    select: function(start, end, allDay)
    {
    
    var now = new Date();
    CurrentDate =moment(now).format('YYYY-MM-DD');
    SelectDate =moment(start).format('YYYY-MM-DD');
if (SelectDate < CurrentDate) {
    $('#login').modal('hide');
}else{
$('#login').modal('show');
$('#session_date').val(moment(start).format('YYYY-MM-DD'));
$('#sesdate').html('<b>'+moment(start).format('DD-MM-YYYY')+'</b>');
$('#session_hr').val('');
$('#session_min').val('');
$('#session_topics').val('');
$('#session_am').val('AM');
$('#session_id').val('');
$('#delete').html('');
$('input:radio[id=session_mode]').prop('checked', true);
getsestype(0);
}
},
editable:true,
eventClick:function(event)
{
var id = event.id;
var status = event.status;
if(status == 'Completed' || status == 'Approved'){
 $('#login').modal('hide');
}else{
var start = event.start;
$('#session_date').val(moment(start).format('YYYY-MM-DD'));
$('#sesdate').html('<b>'+moment(start).format('DD-MM-YYYY')+'</b>');
$('#login').modal('show');
$('#delete').html('<a href="update-availablity.php?act=delete&id='+id+'" class="btn btn-danger pad-3 flt-right" ><i class="fas fa-trash"></i> Delete</a>');
$('#session_id').val(id);
 $.ajax({
url: "update-modal.php", 
type: "POST",
dataType: 'json', 
data: "id="+id+"&act=Update",
success: function(result){
$('#session_hr').val(result[0]);
$('#session_min').val(result[1]);
$('#session_am').val(result[2]);
 $('#session_topics').val(result[3]);

 $('#end_hr').val(result[4]);
$('#end_min').val(result[5]);
$('#end_am').val(result[6]);
$('#no_of_menteesS').val(result[8]);

SessionMode = result[7];
if(SessionMode == 0){
$('input:radio[id=session_mode]').prop('checked', true);
getsestype(0);
}else{
  $('input:radio[id=address_type1]').prop('checked', true);
  getsestype(1);
}

}});
 }    
    },
   });
  });
  </script>
  <script>
$(document).ready(function(){
  //Chosen
  $(".multipleChosen").chosen({
  	 // max_selected_options: 2, 
      placeholder_text_multiple: "Choose" //placeholder
  });
  //Select2
  $(".multipleSelect2").select2({
    placeholder: "What's your rating" //placeholder
  });
})

function calculateTime(id) {

starthr = $('#session_hr').val();
startmin = $('#session_min').val();
startam = $('#session_am').val();
endhr = $('#end_hr').val();
endmin = $('#end_min').val();
endam = $('#end_am').val();

if(starthr !='' && startmin !='' && startam !='' && endhr !='' && endmin !='' && endam !=''){

const timeStr = starthr+':'+startmin+' '+startam;
const secondTimeStr = endhr+':'+endmin+' '+endam;
const convertTime = timeStr => {
const [time, modifier] = timeStr.split(' ');
let [hours, minutes] = time.split(':');
if (hours === '12') {
hours = '00';
}
if (modifier === 'PM') {
hours = parseInt(hours, 10) + 12;
}
return `${hours}:${minutes}`;
};
var valuestart = convertTime(timeStr);
var valuestop = convertTime(secondTimeStr);
//create date format          
var timeStart = new Date("01/01/2007 " + valuestart);
var timeEnd = new Date("01/01/2007 " + valuestop);
var difference = timeEnd - timeStart;             
difference = difference / 60 / 1000;
hrs = new Date(difference * 60 * 1000).toISOString().substr(11, 5);
if(hrs !=''){
$('#totalhrs').html('<p class="total-hrs">Total Hours : '+hrs+' hrs</p>');
$('#session_hours').val(hrs);
}
}
}
function getsestype(type){
if(type == 1){
$("#NoofMents").show();
}else{
 $("#NoofMents").hide(); 
}
}
</script>
</body>
</html>