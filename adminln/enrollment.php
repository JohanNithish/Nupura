<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
$Date=date('Y-m-d h:m:s',time());
if(isset($_POST['Submit']))
{    
    

        $messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
 <tbody>
   <tr>
     <td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#009541;"><strong>Bright Minds Montessori</strong></td>
           </tr>
            <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="color:#f57900;font-size:16px;font-weight:bold"><strong> Website Enquiry Details From '.$name.' </strong></td>
           </tr>

         
          <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Child First Name</strong></td>
             <td width="70%">'.$name.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Child Last Name</strong></td>
             <td width="70%">'.$lname.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>DOB</strong></td>
             <td width="70%">'.$dob.'</td>
           </tr>
         
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Gender</strong></td>
             <td width="70%">'.$gender.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Parents First Name</strong></td>
             <td width="70%">'.$parents_name.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Parents Last Name</strong></td>
             <td width="70%">'.$last_parents_name.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Address</strong></td>
             <td width="70%">'.$address.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>City</strong></td>
             <td width="70%">'.$city.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>State</strong></td>
             <td width="70%">'.$state.'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Email id </strong></td>
             <td width="70%">'.$email.'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Mobile Number </strong></td>
             <td width="70%">'.$phone.'</td>
           </tr>
           
<tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Zip </strong></td>
             <td width="70%">'.$zip.'</td>
           </tr>
          
              
           
         </tbody>
       </table></td>
   </tr>
   <tr>
     <td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td>Warm Regards, </td>
             <td>&nbsp;</td>
           </tr>
           <tr>
             <td height="40">&nbsp;&nbsp;</td>
 <td><a href="https://brightmindsmontessoritx.com" target="_blank" style="color: #f57900;"><strong> Bright Minds Montessori</strong></a></td>
             <td>&nbsp;</td>
           </tr>
         </tbody>
       </table></td>
   </tr>
 </tbody>
</table>';
        $subject="Enquiry Details From ".$name;
        $to="brightmindsmontessoritx@gmail.com";
    
        // Additional headers
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= 'Sender: <noreply@brightmindsmontessoritx.com>' . "\r\n";
        $headers .= 'From: '.$name.' <noreply@brightmindsmontessoritx.com>' . "\r\n";
        $headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";
            
        $res1=mail($to , $subject, $messages, $headers, '-fnoreply@brightmindsmontessoritx.com');
       if($res1)
{
  $msg="Thanks for Applying with us. We will get back you shortly !!!";
  header('location:enrollment.php?msg='.$msg);
  
   
}
else
{
    $errors = "Error Occured.Try Once Again";
 
  // echo "<script>window.top.location.href ='career.php'; window.close();</script>";
}
}

//echo $messages;
?>
<!doctype html>
<html class="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>Enrollment</title>
<meta name="author" content="Bright Minds">
<meta name="description" content="Bright Minds">
<meta name="keywords" content="Bright Minds" >
<meta name="robots" content="INDEX,FOLLOW">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="shortcut icon" href="bright-mist/images-mist/img/webimages/favicon.png" type="image/x-icon">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&amp;family=Catamaran:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

<link rel="stylesheet" href="bright-mist/file-mist/css/bootstrap.min.css">
<link rel="stylesheet" href="bright-mist/file-mist/css/fontawesome.min.css">
<link rel="stylesheet" href="bright-mist/file-mist/css/magnific-popup.min.css">
<link rel="stylesheet" href="bright-mist/file-mist/css/slick.min.css">
<link rel="stylesheet" href="bright-mist/file-mist/css/style.css">

</head>
<body>

<? include "header.php" ?>

<!--======== About Section ========-->
<div class="breadcumb-wrapper" data-bg-src="bright-mist/images-mist/img/webimages/home/sub-banner.jpg">
<div class="container">
<div class="breadcumb-content">
<h1 class="breadcumb-title">Enrollment</h1>
<ul class="breadcumb-menu">
<li><a href="index.php">Home</a></li>
<li class="active">Enrollment</li>
</ul>
</div>
</div>
</div>

<section class="appointment-section space-bottom space-top-shape-plus padd-both-30">

<div class="container">
   
<div class="row gx-60 gy-30  flex-lg-row align-items-center">
<div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.1s">
   <div class="title-area">
<span class="sub-title sub-title-header text-center">Bright Minds Montessori</span>
<h2 class="sec-title fnt-35 text-center">Make an Appointment</h2>
</div>
<form action="#" method="POST" class="">
	<div class="text-center">
  <? if($msg !=''){ ?>
<div class="alert alert-success mt-3" role="alert"><?=$msg; ?></div>

<? } ?>
<? if($errors !=''){ ?>
<div class="alert alert-danger mt-3" role="alert"><?=$errors; ?></div>

<? } ?>
</div>
<div class="row gx-20">
<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">Child's First Name</label>
<input type="text" class="form-control" name="name" id="name" placeholder="Child's First Name *">
</div>
<div class="form-group col-sm-6">
  <label for="message" class="form-label conta-frm">Child's Last Name</label>
<input type="text" class="form-control" name="lname" id="lname" placeholder="Child's Last Name *">
</div>
<div class="form-group col-6">
  <label for="message" class="form-label conta-frm"> Parent's First Name</label>
<input type="text" class="form-control" name="parents_name" id="parents_name" placeholder="Enter Parent's First Name *">
</div>
<div class="form-group col-6">
  <label for="message" class="form-label conta-frm">Parent's Last Name</label>
<input type="text" class="form-control" name="last_parents_name" id="last_parents_name" placeholder="Enter  Parent's Last Name *">
</div>
<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">DOB</label>
<input type="date" class="form-control" name="dob" id="dob" placeholder="Birth Date">
</div>

<div class=" col-6">
	<label for="message" class="form-label conta-frm">Gender</label>
	
<div class="radio form-check form-check-inline">
    <input id="radio-1" name="gender" type="radio" checked>
    <label for="radio-1" class="radio-label clr-000">Male</label>
  </div>

  <div class="radio form-check form-check-inline">
    <input id="radio-2" name="gender" type="radio">
    <label  for="radio-2" class="radio-label clr-000">Female</label>
  </div>
</div>

<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">Address</label>
<input type="text" class="form-control" name="address" id="address" placeholder="Enter Address">
</div>
<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">City</label>
<input type="text" class="form-control" name="city" id="city" placeholder="City">
</div>
<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">State</label>
<select name="state" id="">
<option value="Please select state.">Please select state.</option>
<option value="Alabama">Alabama</option>
<option value="Alaska">Alaska</option>
<option value="Arizona">Arizona</option>
<option value="Arkansas">Arkansas</option>
<option value="California">California</option>
<option value="Colorado">Colorado</option>
<option value="Connecticut">Connecticut</option>
<option value="Delaware">Delaware</option>
<option value="District Of Columbia">District Of Columbia</option>
<option value="Florida">Florida</option>
<option value="Georgia">Georgia</option>
<option value="Hawaii">Hawaii</option>
<option value="Idaho">Idaho</option>
<option value="Illinois">Illinois</option>
<option value="Indiana">Indiana</option>
<option value="Iowa">Iowa</option>
<option value="Kansas">Kansas</option>
<option value="Kentucky">Kentucky</option>
<option value="Louisiana">Louisiana</option>
<option value="Maine">Maine</option>
<option value="Maryland">Maryland</option>
<option value="Massachusetts">Massachusetts</option><option value="Michigan">Michigan</option>
<option value="Minnesota">Minnesota</option>
<option value="Mississippi">Mississippi</option>
<option value="Missouri">Missouri</option>
<option value="Montana">Montana</option>
<option value="Nebraska">Nebraska</option>
<option value="Nevada">Nevada</option>
<option value="New Hampshire">New Hampshire</option><option value="New Jersey">New Jersey</option>
<option value="New Mexico">New Mexico</option>
<option value="New York">New York</option>
<option value="North Carolina">North Carolina</option>
<option value="North Dakota">North Dakota</option>
<option value="Ohio">Ohio</option>
<option value="Oklahoma">Oklahoma</option>
<option value="Oregon">Oregon</option>
<option value="Pennsylvania">Pennsylvania</option>
<option value="Puerto Rico">Puerto Rico</option>
<option value="Rhode Island">Rhode Island</option>
<option value="South Carolina">South Carolina</option>
<option value="South Dakota">South Dakota</option>
<option value="Tennessee">Tennessee</option>
<option value="Texas">Texas</option>
<option value="Utah">Utah</option>
<option value="Vermont">Vermont</option>
<option value="Virgin Islands">Virgin Islands</option>
<option value="Virginia">Virginia</option>
<option value="Washington">Washington</option>
<option value="West Virginia">West Virginia</option>
<option value="Wisconsin">Wisconsin</option>
<option value="Wyoming">Wyoming</option></select></div>
<div class="form-group col-sm-6">
  <label for="message" class="form-label conta-frm">Zip</label>
<input type="text" class="form-control" name="zip" id="zip" placeholder="Enter Zip">
</div>
<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">Email</label>
<input type="email" class="form-control" name="email" id="email" placeholder="Enter Email Address">
</div>
<div class="form-group col-sm-6">
	<label for="message" class="form-label conta-frm">Phone Number</label>
<input type="text" class="form-control" name="phone" id="phone" placeholder="Enter Phone Number">
</div>




<div class="col-12 text-center">
<button type="submit" name="Submit" class="vs-btn wave-btn marg-0-auto">Submit</button>
</div>
</div>

</form>




</div>
<div class="col-lg-5 wow fadeInRight" data-wow-delay="0.1s">
	<div class="row app-right">
<p class="clr-000 txt-jus">Invest in excellent quality education for your child’s future by enrolling them at Bright Minds Montessori. Fill up the form to start the enrollment process</p>

<p class="clr-000 fnt-we-600 txt-mb-center">Admission Forms</p>

<div class="text-center text-lg-start marg-btm-20">
<a download href="bright-mist/images-mist/img/webimages/admission_form.pdf" class="vs-btn-1">Download Form</a><img class="new-gi-1" src="bright-mist/images-mist/img/webimages/new.gif">

<p class="clr-000 fnt-we-600 txt-mb-center">Photo & Video Release Form</p>
<div class="text-center text-lg-start marg-btm-20">
<a download href="bright-mist/images-mist/img/webimages/photo_release.pdf" class="vs-btn-1">Download Form</a><img class="new-gi-1" src="bright-mist/images-mist/img/webimages/new.gif">
</div>
<p class="clr-000 fnt-we-600 txt-mb-center">Student Emergency Contact Form</p>
<div class="text-center text-lg-start marg-btm-20">
<a download href="bright-mist/images-mist/img/webimages/student_emergency_contact_form.pdf" class="vs-btn-1">Download Form</a><img class="new-gi-1" src="bright-mist/images-mist/img/webimages/new.gif">
</div>

<p class="clr-000 fnt-we-600 txt-mb-center">Operational Policy on Infant Safe Sleep</p>
<div class="text-center text-lg-start marg-btm-20">
<a download href="bright-mist/images-mist/img/webimages/operation-policy.pdf" class="vs-btn-1">Download Form</a><img class="new-gi-1" src="bright-mist/images-mist/img/webimages/new.gif">
</div>

<p class="clr-000 fnt-we-600 txt-mb-center">Statement of Health for Childcare</p>
<div class="text-center text-lg-start marg-btm-20">
<a download href="bright-mist/images-mist/img/webimages/statement-health-form.pdf" class="vs-btn-1">Download Form</a><img class="new-gi-1" src="bright-mist/images-mist/img/webimages/new.gif">
</div>



</div>

</div></div>
</div>
<div class="shape-mockup z-index-3 d-none d-hd-block" data-bottom="-8%" data-right="0%"><img src="bright-mist/images-mist/img/shape/rainbow-star.png" alt="shapes"></div>

<div class="shape-mockup moving d-none d-hd-block" data-top="22%" data-left="7%"><img src="bright-mist/images-mist/img/icon/note.png" alt="shapes"></div>
<div class="shape-mockup shapePulse d-none d-hd-block" data-bottom="20%" data-left="7%"><img src="bright-mist/images-mist/img/icon/bird.png" alt="shapes"></div>
</section>
<section class="padd-both-30">
<div class="container">
<div class="row app-right marg-tp-30">
<h4 class="text-center">Resources</h4>

<div class="resources-file">
<div class="text-center text-lg-start marg-btm-20">
<a target="_blank" href="https://www.hhs.texas.gov/node/208691" class="vs-btn-1">Minimum Standards</a>
</div>

<div class="text-center text-lg-start marg-btm-20">
<a href="https://www.txabusehotline.org/Login/Default.aspx" class="vs-btn-1">Texas Abuse Hotline Website </a>
</div>

<div class="text-center text-lg-start marg-btm-20">
<a target="_blank" href="https://childcare.hhs.texas.gov/Child_Care/Search_Texas_Child_Care/CCLNET/Source/TALibrary/TechnicalAssistance.aspx" class="vs-btn-1">Technical Assistance Library</a>
</div>
<div class="text-center text-lg-start marg-btm-20">
<a target="_blank" href="https://www.hhs.texas.gov/providers/protective-services-providers/child-care-regulation" class="vs-btn-1">Childcare Regulatory - Texas Health and Human Resources</a>
</div>

</div>
</div></div></section>

<? include "footer.php" ?>
<a href="#" class="scrollToTop scroll-btn"><i class="far fa-arrow-up"></i></a>
<script src="bright-mist/file-mist/js/jquery-3.5.0.min.js"></script>
<!-- Slick Slider -->
<script src="bright-mist/file-mist/js/slick.min.js"></script>
<!-- Bootstrap -->
<script src="bright-mist/file-mist/js/bootstrap.min.js"></script>
<!-- Magnific Popup -->
<script src="bright-mist/file-mist/js/jquery.magnific-popup.min.js"></script>
<!-- Isotope Filter -->
<script src="bright-mist/file-mist/js/imagesloaded.pkgd.min.js"></script>
<script src="bright-mist/file-mist/js/isotope.pkgd.min.js"></script>
<!-- Counter up  -->
<script src="bright-mist/file-mist/js/jquery.counterup.min.js"></script>
<!-- Parallax  -->
<script src="bright-mist/file-mist/js/parallax.min.js"></script>
<!-- Custom Carousel -->
<script src="bright-mist/file-mist/js/vscustom-carousel.min.js"></script>
<!-- Range Slider -->
<script src="bright-mist/file-mist/js/jquery-ui.min.js"></script>
<!-- WOW JS (Animation JS) -->
<script src="bright-mist/file-mist/js/wow.min.js"></script>
<!-- Form Js -->
<script src="bright-mist/file-mist/js/ajax-mail.js"></script>
<!-- Main Js File -->
<script src="bright-mist/file-mist/js/main.js"></script>

</body>
</html>