<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$title = addslashes($title);
$description = addslashes($description);
 
// include "image-upload-script.php";
if(isset($_POST['Submit']))
{

if($Submit=='Add')
{
if($course!=""){
$count_course= count($course);
for($i=0;$i<$count_course;$i++){
$j=$count_course-1;
if($j == $i){
$sepcial = '';
}else{
  $sepcial = ',';
}
$Course .= $course[$i].$sepcial;
$Badge .= $badge[$course[$i]].$sepcial;
$Amount .= $amount[$course[$i]].$sepcial;
}

$select_student_contact=mysqli_query($conn,"select * from  student where contact_number='$contact_number' ");
if(mysqli_num_rows($select_student_contact) == 0){

$insert_student=mysqli_query($conn,"insert into student set first_name='$first_name', last_name='$last_name', dob='$dob', age='$age', contact_number='$contact_number', email='$email', parent_name='$parent_name', address='$address', course='$Course', badge='$Badge', amount='$Amount', consent='$consent', status='$status', created_datetime='$currentTime'");
    if($insert_student)
 {

    $msg = 'Student Added Successfully';
   header('Location:manage-student.php?msg='.$msg);
 }
 else
 {
    $alert_msg = 'Could not able to add try once again!!!';
 }
}
else
 {
    $alert_msg = 'Student mobile number already exists!!!';
 }}
 else
 {
    $alert_msg = 'Select any course!!!';
 }
}

if($Submit=='Update')
{
$count_course= count($course);
for($i=0;$i<$count_course;$i++){
$j=$count_course-1;
if($j == $i){
$sepcial = '';
}else{
  $sepcial = ',';
}
$Course .= $course[$i].$sepcial;
$Badge .= $badge[$course[$i]].$sepcial;
$Amount .= $amount[$course[$i]].$sepcial;
}
$select_student_image=mysqli_query($conn,"select * from  student where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_student_image);


   $update_student=mysqli_query($conn,"update student set first_name='$first_name', last_name='$last_name', dob='$dob', age='$age', contact_number='$contact_number', email='$email', parent_name='$parent_name', address='$address', course='$Course', badge='$Badge', amount='$Amount', consent='$consent', status='$status', modified_datetime='$currentTime' where id='$ID' ");
      if($update_student)
   {
      $msg = 'Student Updated Successfully';
      header('Location:manage-student.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
    
   }

}

}

if($ID !='') {
$select_student_id=mysqli_query($conn,"select * from  student where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_student_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$COURSE = explode(',',$course);
$BATCH = explode(',',$badge);
$AMOUNT = explode(',',$amount);

for($i=0;$i<count($COURSE);$i++){ 
if($COURSE[$i] == 'Bharatanatyam'){
$bharathnatiyam_checked='checked';
$Barath_Batch=$BATCH[$i];
$Barath_amount=$AMOUNT[$i];

}
if($COURSE[$i] == 'Carnatic Music'){
$carnotic_checked='checked';
$Carnatic_Batch=$BATCH[$i];
$Carnatic_amount=$AMOUNT[$i];
}
if($COURSE[$i] == 'Art Class'){
$arts_checked='checked';
$Art_Batch=$BATCH[$i];
$Art_amount=$AMOUNT[$i];
}
if($COURSE[$i] == 'Coding for Robotics / Stem Education'){
$coding_checked='checked';
$Coding_Batch=$BATCH[$i];
$Coding_amount=$AMOUNT[$i];
}
}
}
?>

<?

if($act=='delete' && $id>0) 
{
$select_student_image=mysqli_query($conn,"select * from  student where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_student_image);

  
    
    $student_DeleteValues = mysqli_query($conn,"delete from student where id = '$ID' ");
   if($student_DeleteValues)
   {
      $alert_msg = 'Student Details Deleted Successfully';
      header('Location:manage-student.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:manage-student.php?alert_msg='.$alert_msg);
   }

}
 
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update student set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from student where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
   exit();
}

//ajax status activation ends
?>
<script language="javascript">

function chStatus(id,st){
      //alert(id);
             $.ajax({
            url:'manage-student.php',
            data:'act=ust&id='+id+"&status="+st,      
            type:'POST',
            success:function(data){
            //alert(data)  
            drwStatus(id, st)
            }        
         });
}//alert(act);


</script>
   <script>
function drwStatus(id, St){

   if(St=='1'){
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';
     
   }
}
 </script>



<style>
input:required:focus {
border: 2px solid red;
outline: none;
}
</style>
 <script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>
  <body>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Create Students</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Create Student</li>
                     </ol>
                  </nav>
               </div>
               <!-- <div class="ms-auto">
            <div class="col">
                   
                                        <input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<?// if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
                  </div>
          </div> -->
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
                           
                          <h5 class="mb-0 text-uppercase">Add Student</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-2">
                              <label for="inputtext" class="form-label">First Name</label>
                              <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" value="<?=$first_name; ?>" required>
                           </div>
                           <div class="col-md-2">
                              <label for="inputtext" class="form-label">Last Name</label>
                              <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" value="<?=$last_name; ?>" >
                           </div>


<div class="col-md-2">
   <label for="inputtext" class="form-label">Date of birth</label>
   <input type="date" class="form-control" id="dob" name="dob" placeholder="Date of birth" value="<?=$dob; ?>"required >
</div>
<div class="col-md-1">
   <label for="inputtext" class="form-label">Age</label>
   <input type="text" class="form-control" id="age" name="age" placeholder="Age" value="<?=$age; ?>" required>
</div>
<div class="col-md-2">
   <label for="inputtext" class="form-label">Contact Number</label>
   <input type="text" class="form-control" id="contact_number" name="contact_number" placeholder="Contact Number" value="<?=$contact_number; ?>"required >
</div>

<div class="col-md-2">
   <label for="inputtext" class="form-label">Email</label>
   <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?=$email; ?>"required >
</div>
<div class="col-md-2">
   <label for="inputtext" class="form-label">Parent name</label>
   <input type="text" class="form-control" id="parent_name" name="parent_name" placeholder="Parent name" value="<?=$parent_name; ?>" >
</div>
 
<div class="col-md-2">
                          
                    <label for="inputAddress" class="form-label width-100" >Consent for Photos</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="consent" id="consent1" value="Yes" <? if($consent =='Yes' || $consent=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="consent1">Yes</label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="consent" id="consent2" value="No" <? if($consent =='No') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="consent2">No</label>

                </div>

                  </div>

<div class="col-md-6 ">

                  </div>
<div class="col-md-6 mar-t-30 ">


 





<table id="" class="table table-bdr table-bordered" style="width:100%">
                <thead>
                  <tr>
                  
                   
                      <th style="width: 40%;">Course</th> 
                          <th style="width: 40%;">Badge</th>  
                        <th style="width: 20%;">Amount</th>  
                  </tr>
                </thead>
                <tbody>

                  <tr>
                    
                   
                    <td>



                      <input type="checkbox" class="form-check-input"  id="dance" name="course[]" value="Bharatanatyam" <?=$bharathnatiyam_checked;?> >
                    <label for="dance" class="form-label">Bharatanatyam</label></td>
                 
                    
                     <td><select class="form-select" name="badge[Bharatanatyam]" id="name"  onChange="" >
<option value="">Batch</option>

<option value="Sunday 9AM" <? if($Barath_Batch=='Sunday 9AM'){echo 'selected';}?>>Sunday 9AM</option>
<option value="Sunday 10AM"<? if($Barath_Batch=='Sunday 10AM'){echo 'selected';}?>>Sunday 10AM</option>
<option value="Sunday 11AM"<? if($Barath_Batch=='Sunday 11AM'){echo 'selected';}?>>Sunday 11AM</option>
<option value="Sunday 12AM"<? if($Barath_Batch=='Sunday 12AM'){echo 'selected';}?>>Sunday 12AM</option>
<option value="Monday 5AM"<? if($Barath_Batch=='Monday 5AM'){echo 'selected';}?>>Monday 5AM</option>
<option value="Monday 6AM"<? if($Barath_Batch=='Monday 6AM'){echo 'selected';}?>>Monday 6AM</option>
<option value="Tuesday 6AM"<? if($Barath_Batch=='Tuesday 6AM'){echo 'selected';}?>>Tuesday 6AM</option>
 </select></td> 
                     
                     
                     <td><input type="text" class="form-control" id="dance" name="amount[Bharatanatyam]" placeholder="Amount" value="<?=$Barath_amount?>" ></td>
                   
                    
            
                   
                  </tr>
                 <tr>
                  <td><input type="checkbox"  class="form-check-input" id="music" name="course[]" value="Carnatic Music" <?=$carnotic_checked;?>>
   
   <label for="music" class="form-label">Carnatic Music</label></td>
                  <td><select class="form-select" name="badge[Carnatic Music]" id="nsfdame"  onChange="getcoursename(this.value);" >
<option value="">Batch</option>

<option value="Monday 6PM-7PM"<? if($Carnatic_Batch=='Monday 6PM-7PM'){echo 'selected';}?>>Monday 6PM-7PM</option>

 </select></td>
                  <td><input type="text" class="form-control" id="codcarnatic_musicing" name="amount[Carnatic Music]" placeholder="Amount" value="<?=$Carnatic_amount?>"  > 
</td>
                 </tr>

                  <tr>
                  <td><input type="checkbox" class="form-check-input" id="art_class" name="course[]" value="Art Class" <?=$arts_checked;?>>
   
   <label for="art_class" class="form-label">Art Class</label></td>
                  <td><select class="form-select" name="badge[Art Class]" id="namsdfe"  onChange="getcoursename(this.value);" >
<option value="">Batch</option>

<option value="Saturday 12AM-1:30PM" <? if($Art_Batch=='Saturday 12AM-1:30PM'){echo 'selected';}?>>Saturday 12AM-1:30PM</option>

 </select></td>
                  <td><input type="text" class="form-control" id="art_class" name="amount[Art Class]" placeholder="Amount" value="<?=$Art_amount?>"  ></td>
                 </tr>

                  <tr>
                  <td><input type="checkbox" class="form-check-input" id="coding" name="course[]" value="Coding for Robotics / Stem Education" <?=$coding_checked;?>>
 
   <label for="coding" class="form-label">Coding for Robotics / Stem Education</label></td>
                  <td><select class="form-select" name="badge[Coding for Robotics / Stem Education]" id="name"  onChange="getcoursename(this.value);" >
<option value="">Batch</option>

<option value="Saturday 11PM-12PM"<? if($Coding_Batch=='Saturday 11PM-12PM'){echo 'selected';}?> >Saturday 11PM-12PM</option>

 </select></td>
                  <td> <input type="text" class="form-control" id="coding" name="amount[Coding for Robotics / Stem Education]" placeholder="Amount" value="<?=$Coding_amount?>" >
</td>
                 </tr>




                </tbody>
                
              </table>


    </div>

<div class="col-md-6">
  </div>
                      <div class="col-md-3">
   <label for="inputtext" class="form-label">Address</label>
<textarea  class="form-control" id="type" name="address" rows="3" cols="50" placeholder="Address" required ><?=$address; ?></textarea>
</div> 
 <div class="col-md-3">
                          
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
<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
    <a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>
<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>


 <hr/>
<?  $select_student=mysqli_query($conn,"select * from  student  where 1=1 $subqry order by id desc "); 
                        if(mysqli_num_rows($select_student)>>0){ 
                         ?>
<div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example2" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                  <th style="display:none">SNO </th>
                   
                           <th >Name</th>
                           <th >Contact Number</th>
                           <!-- <th >Email ID</th> -->
                           <th >Course</th>
                           <th >Status</th>                         
                           <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?   
                                 $SNo = 0;
                                 while($row_student=mysqli_fetch_array($select_student))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $student_id=$row_student['id'];
                                 $first_name=$row_student['first_name'];
                             $last_name=$row_student['last_name'];
                             $dob=$row_student['dob'];
                             $age=$row_student['age'];
                             $contact_number=$row_student['contact_number'];
                             $email=$row_student['email'];
                             $parent_name=$row_student['parent_name'];
                             $address=$row_student['address'];
                                 $course=$row_student['course'];
                                 $consent=$row_student['consent'];
                                 $status=$row_student['status'];
                                
                                 $created_datetime=$row_student['created_datetime'];
                                 ?>
                  <tr>
                    <td style="display:none"><?=$SNo;?></td>
                    
                     <td><?=$first_name;?>&nbsp<?=$last_name;?></td>
                     
                     <td><?=$contact_number;?></td>
                     <!-- <td><?=$email;?></td> -->
                   
                    
              <td><?=str_replace(',', '<br>' , $course);?></td>

                        <td><div id="spSt<?=$student_id?>"></div>
            <script>drwStatus('<?=$student_id?>', '<?=$status?>')</script></td>
                    <td>
                      <div class="d-flex order-actions">
                        <a href="student-view.php?id=<?=$student_id; ?>" class="btn btn-add btn-sm "  ><i class="lni lni-eye"></i></a>
                         <a href="manage-student.php?id=<?=$student_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

                        <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='manage-student.php?act=delete&id=<?=$student_id ?> ' }"><i class="bx bxs-trash"></i></a>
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





<script>  
$(document).ready(function(){

    $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:500,
      height:500,
      type:'square' //circle
    },
    boundary:{
      width:550,
      height:530
    }
  });

  // $('#upload_image').on('change', function(){
   
  // });


  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){

    var ID =$("#idval").val();
      $.ajax({
        url:"upload.php",
        type: "POST",
        data:{"image": response,"ID": ID},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image'+ID).html(data);
        }
      });
    })
  });

});  


function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);
var reader = new FileReader();
reader.onload = function (event) {
$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
}
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
    $('#uploadimageModal').modal('hide');

}
function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}
</script>
<?php
}
include 'template.php';
?>