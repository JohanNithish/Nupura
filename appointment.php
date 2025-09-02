<?
ob_start();
ob_clean();
session_start();
include 'adminln/dilg/cnt/join.php';

extract($_REQUEST);
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$Act = $_GET['act'];

if(isset($_POST['Submit']))
{   

$insert_appointment=mysqli_query($conn,"update event set name = '$name', email = '$email', status = 'Booked', mobile = '$mobile' where id='$MenuId'");
if($insert_appointment)
{
$msg = 'Appointment Booked Successfully';
header('Location:appointment.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
 header('Location:appointment.php?msg='.$alert_msg);
}

}

?><!doctype html>
<html>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Appointment</title>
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
<link rel="stylesheet" href="adminln/assets/fullcalendar/css/fullcalendar.css" />
<style type="text/css">
.mar-3-0{
	margin: 0 0 0 auto;
}
.align-self-cent{
	align-self: center;
}
</style>
</head>
<body>
	<? include "header.php" ?>
<div class="breadcumb-wrapper" data-bg-src="nupura-mist/images-mist/img/breadcumb/breadcumb-bg.jpg">
<div class="container z-index-common">
<div class="breadcumb-content">
<h1 class="breadcumb-title">Appointment</h1>
<div class="breadcumb-menu-wrap"><ul class="breadcumb-menu">
<li>
	<a href="index.php">Home</a></li>
<li>
Appointment</li>
</ul>
</div>
</div>
</div>
</div>


<section class="about-us-session events pt-50 pb-50 mt-5">
<div class="container">

<div class="row align-self-center">
	<div class="col-md-2 col-sm-12 wow fadeInRight"></div>
<div class="col-md-8 col-sm-12 wow fadeInRight">
<? if($msg !=''){ ?>
<div lcass=""><h5 class="alert-success"><?=$msg; ?></h5></div>
<? } ?>
<? if($alert_msg !=''){ ?>
<div lcass=""><h5 class="alert-danger"><?=$alert_msg; ?></h5></div>
<? } ?>
<div id="calendar"></div>
</div>

</div>

</div>
</section>

<div class="modal fade " id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="opacity: 1;background: #000000c4;">
<div class="modal-dialog " role="document" style="top:20%;">
<div class="modal-content">

<div class="modal-body">
	<div class="dis-f ">
<h5 class="modal-title event-modal" id="exampleModalLabel">Appointment Details</h5><p class="app-details align-self-cent mar-3-0" id="showtime"></p>
</div>
<div class="row mt-20" id="event-details">
	
<form class="" action="#" method="POST">
<p class="app-details" id="showtime"></p>
<div class="row gx-20">
<div class="col-md-12 form-group">
	
<input type="hidden" name="MenuId" id="MenuId" >
<input type="text" name="name" id="name" placeholder="Your Name"> <i class="fa fa-user"></i>
</div>
<div class="col-md-6 form-group"><input type="text" name="mobile" id="phone" placeholder="Phone Number"> <i class="fa fa-phone-alt"></i>
</div>
<div class="col-md-6 form-group"><input type="email" name="email" id="email" placeholder="Email Address"> <i class="fa fa-envelope"></i>
</div>
<div class="col-12">
<button class="vs-btn vs-btn-new fnt-fam" name="Submit">Submit<i class="far fa-arrow-right"></i></button>
</div>

</div>
</form>
</div>
  <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="close()">Close</button>
      </div>
</div>
</div>
</div>

</div>




		<? include "footer.php" ?>
		<a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>
<script src="nupura-mist/file-mist/js/vendor/jquery-3.6.0.min.js"></script>
<script src="nupura-mist/file-mist/js/app.min.js"></script>
<script src="nupura-mist/file-mist/js/main.js"></script>

<script src="adminln/assets/fullcalendar/js/main.min.js"></script>

<script src="adminln/assets/fullcalendar/js/moment.min.js"></script>
<script src="adminln/assets/fullcalendar/js/fullcalendar.min.js"></script>
<script>
$(document).ready(function() {
var calendar = $('#calendar').fullCalendar({
editable:true,
eventStartEditable: false,
header:{
left:'prev,next ',
center:'title',
right:'month,agendaWeek,agendaDay'
},
events: 'adminln/calendar-load.php',
selectable:true,
selectHelper:true,

editable:true,
eventClick:function(event)
{
if(event.Status == 'Available'){
var start = event.start;

$('#exampleModal').show();
$('#showtime').html(''+moment(start).format('DD-MM-YY')+' | '+event.title+'');

$('#MenuId').val(event.id);
}
},

});
});

$("button[data-dismiss=modal]").click(function()
{
$('#exampleModal').hide();

});


</script>
	</body>

</html>