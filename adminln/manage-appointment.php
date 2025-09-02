<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Sessid=$_GET['sessionid'];
if($Submit=='Submit')
{
$session_time = $session_hr.':'.$session_min.' '.$session_am;

$insert_event=mysqli_query($conn,"INSERT INTO event set status = 'Available', time = '$session_time',  start_date = '$session_date',  created_by = ".$_SESSION['UID'].", created_datetime = '$currentTime'");
if($insert_event)
{
$msg = 'Appointment Added Successfully';
header('Location:manage-appointment.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}

}
if($Submit=='Update')
{


$update_event=mysqli_query($conn,"update event set time = '$session_time', feedback_url = '$feedback_url', register_form = '$register_form', payment_form = '$payment_form', description = '$description' where id='$session_id'");

if($update_event)
{
$msg = 'Event Updated Successfully';
header('Location:manage-appointment.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
// header('Location:manage-menu.php?msg='.$alert_msg);
}

}

if($act='delete' && $Sessid !=''){
$delete_session=mysqli_query($conn,"delete from event where id='$Sessid'" );
if($delete_session){
$msg = 'Event Deleted Successfully!!!';
header('Location:manage-appointment.php?msg='.$msg);
}
}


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
<link rel="stylesheet" href="assets/fullcalendar/css/fullcalendar.css" />
</head>

<div class="col-md-7" style="margin: 0 auto">
<div id="calendar"></div>
</div>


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
<div><i class="bx bxs-user me-1 font-22 color-0d6f00"></i>
</div>
<h5 class="mb-0 text-primary color-0d6f00">Appoinment Details</h5>
<div class="mar-3-0"><span id="showtime"></span>
</div>
</div>
<hr>

<form action="#" method="post" class="row g-3" enctype="multipart/form-data">

<div class="col-md-12">      
<div class="form-group">
<!-- <label class="mb-1">Event Date</label><br>
<label class="mb-1 color-000" id="sesdate">Date</label> -->
<input type="hidden" class="form-control rounded bg-light" name="session_date" id="session_date" required="">
<input type="hidden" name="session_id" id="session_id">
</div></div>

<span id="bookeddetails"></span>


<div class="col-md-6"  id="appoint-time">			
<div class="form-group">
<label class="mb-1 color-000">Time</label>
<div class="row timess">
	
<div class="col-md-4 mar-t-10">	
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
<div class="col-md-4 mar-t-10">	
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
<div class="col-md-4 mar-t-10">	
<input type="hidden" id="session_hours" name="session_hours" required>
<select class="form-control pad-select" name="session_am" id="session_am"  required><option value="AM">AM</option>
<option value="PM">PM</option>
</select></div></div>
</div></div>
<div class="col-12">
<input type="submit" name="Submit" class="btn btn-primary px-5" id="btnsubmit" value="Submit" >
<span id="delete"></span>

</div>
</form>
</div>
</div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
<!-- <button type="button" class="btn btn-primary">Save changes</button> -->
</div>
</div>
</div>
</div>

<script src="assets/js/jquery.min.js"></script>

<script src="assets/fullcalendar/js/main.min.js"></script>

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
events: 'calendar-load.php',
selectable:true,
selectHelper:true,
select: function(start, end, allDay)
{

var now = new Date();
CurrentDate =moment(now).format('YYYY-MM-DD');
SelectDate =moment(start).format('YYYY-MM-DD');
$('#btnsubmit').show();
$('#exampleExtraLargeModal').modal('show');
$('#session_date').val(moment(start).format('YYYY-MM-DD'));
$('#sesdate').html('<b>'+moment(start).format('DD-MM-YYYY')+'</b>');
$('#btnsubmit').val('Submit');
$('#hosted_by').val('');
$('#description').val('');
$('#title').val('');

$('#bookeddetails').hide();
$('#appoint-title').show();
$('#appoint-time').show();
$('#feedback_url').val('');
$('#register_form').val('');
$('#payment_form').val('');
$('#session_id').val('');
$('#showtime').html('');
$('#delete').html('');
},
editable:true,
eventDrop:function(event)
{
var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD HH:mm:ss");
var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD HH:mm:ss");
var title = event.title;
var id = event.id;
$.ajax({
url:"calendar-update.php",
type:"POST",
data:{title:title, start:start, end:end, id:id},
success:function()
{
calendar.fullCalendar('refetchEvents');
alert("Event Updated");
}
});
},
eventClick:function(event)
{

$('#bookeddetails').hide();
$('#exampleExtraLargeModal').modal('show');

var id = event.id;
var title = event.title;
var Status = event.Status;

var hosted_by = event.hosted_by;
var feedback_url = event.feedback_url;
var register_form = event.register_form;
var payment_form = event.payment_form;
var description = event.description;
var start = event.start;

$('#session_date').val(moment(start).format('YYYY-MM-DD'));
$('#sesdate').html('<b>'+moment(start).format('DD-MM-YYYY')+'</b>');
$('#session_id').val(id);
$('#showtime').html(''+moment(start).format('DD-MM-YY')+' | '+title+'');
if(Status == 'Booked'){
$('#bookeddetails').show();
 $('#bookeddetails').html('<b>Name : </b>'+event.Name+' <br> <b> Mobile: </b> '+event.Mobile +' <br> <b> Email: </b> '+event.Email+'</b>');
}
$('#hosted_by').val(hosted_by);
$('#description').val(description);
$('#title').val(title);
$('#titleshow').html(title);
$('#appoint-title').hide();
$('#appoint-time').hide();
$('#feedback_url').val(feedback_url);
$('#register_form').val(register_form);
$('#payment_form').val(payment_form);
$('#btnsubmit').hide();
 if(Status != 'Booked'){ 
$('#delete').html('<a href="manage-appointment.php?act=delete&sessionid='+id+'" class="btn btn-danger pad-3 flt-right" ><i class="bx bx-trash"></i> Delete</a>');
 } 

},
});
});
</script>
<script type="text/javascript">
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
</script>
<?php

}

include 'template.php';

?>