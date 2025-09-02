<?
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
ob_start();
ob_clean();
session_start();
$Date=date('Y-m-d h:m:s',time());
$OrderDate = date('d-m-Y',strtotime($currentTime));

if($ID !='') {
$select_student_id=mysqli_query($conn,"select * from invoice where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_student_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}



if($act=='mail' && $id>0)
{    
    $select_student_info=mysqli_query($conn,"select * from student where contact_number='$contact_number' "); 
$rows_i=mysqli_fetch_array($select_student_info);



$Email=$rows_i['email'];



$courses=explode(',',$course);
$badges=explode(',',$badge);
$amounts=explode(',',$amount);

$SNo = 0;
for($i=0; $i < count($courses); $i++) {
$SNo = $SNo + 1;

$table .= '

           <tr >  
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:15px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;">'.$SNo.'</td>  

<td class="tb-spcl" style="width:40%; font-weight: normal;font-size:15px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:5px;text-align:center;">'.$courses[$i].' </td>
<td class="tb-spcl" style="width:30%; font-weight: normal;font-size:15px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;"> '.$badges[$i].' </td>

<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:15px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;text-align:center;padding:5px;margin:30px;"> '.$amounts[$i].' GBP</td>

</tr>
        
';
} 

$table_2 .= '<tr>
<td class="tb-spcl" colspan="2" style="width:30%;padding: 5px; font-weight: normal;font-size:15px;text-align:right;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b></b></td>  
<td class="tb-spcl" style="width:30%;padding: 5px; font-weight: normal;font-size:15px;text-align:center;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Grand Total</b></td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:15px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;"><b> '.$total.' GBP</b></td>  
</tr>';


$table_head='

<table width="70% border="0" align="left" cellpadding="0" cellspacing="0" style="margin-top:20px;">
         <tbody>


<tr style="background-color:#d76a25;">
<th style="width:10%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:15px;text-align:center;font-weight: bold;color:#fff;">S.no</th>
<th style="width:40%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:15px;font-weight: bold;text-align:center;color:#fff;"> Course</th> 
 
<th style="width:30%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:15px;font-weight: bold;text-align:center;color:#fff;">Batch </th> 

<th style="width:20%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:15px;text-align:center;font-weight: bold;color:#fff;"> Total</th>

</tr>


'.$table.'
'.$table_2.'
 </tbody>
       </table>
';


$htmlData   .=  '<table style="padding-bottom:5px;width: 70%;"><tr><td style="text-align:left;font-family:helvetica ; font-size:16px; font-weight: normal;width:47%;"><h5 style="font-size:20px;line-height:16px;color:grey;font-weight:600;margin-bottom: 0px;">INVOICE / RECEIPT</h5><h5 style="line-height:10px;color:#333;font-weight: normal;"><span style="color:#333;font-weight: normal;margin: 10px 0px;">Receipt No. </span>#'.$ID.'</h5></td><td style="text-align:left;width:25%;"><a href="#" target="_blank"><img src="nupura.mistsolutions.in/adminln/assets/images/Our/vc-green.png" width="100%;"></a></td></tr></table>';

$htmlData   .=  '<div style="width: 69%;border-top:1px solid #dff8f1;margin:0px;"> </div><table style="width: 70%;padding: 0px;"><tr><td style="text-align:left;width:60%;"><p class="adds-titl" style="line-height:18px;"><b>Nupura School of Arts,</b><br>4 Wix Road 
Basingstoke<br>RG24 9ZF</p><p class="adds-titl"><b>Invoice Date : </b> '.$OrderDate.'</p></td><td style="text-align:left;width:05%;"></td><td style="text-align:left;font-family:helvetica ; font-size:15px; width:35%;">
<p class="adds-titl" style="line-height:18px;"><b>Student Information:</b><br><b>Name :</b> '.$name.'<br><b>Phone :</b> '.$contact_number.'</p>
</td></tr></table>'.$table_head.'<table style="margin-top:20px;width:71%;"><tbody><tr><td class="tb-row" style="margin-top:20px;width:100%; font-size:14px;text-align:left;padding:15px;line-height:1.5;"><b><br>Account Details:</b> <br><b>Name : </b> Nupura school of Arts Limited<br><b>Sort code : </b> 04-00-03<br><b>Acct no : </b> 30835365</td></tr></tbody></table>'

;
// echo $htmlData;

        $subject="Invoice Details From ".$name;
        $to=$Email;
    
        // Additional headers
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= 'Sender: <noreply@nupura.mistsolutions.in>' . "\r\n";
        $headers .= 'From: '.$Email.' <noreply@nupura.mistsolutions.in>' . "\r\n";
        $headers .= 'Reply-To: '.$name.' <'.$Email.'>' . "\r\n";
            
        $res1=mail($to , $subject, $htmlData, $headers, '-fnoreply@nupura.mistsolutions.in');
       if($res1)
{
  $msg="Invoice Send Successfully !!!";
   header('location:invoice-generation.php?msg='.$msg);

 
 }
  else
  {
      $alert_msg = "Error Occured.Try Once Again";

     echo "<script>window.top.location.href ='invoice-generation.php'; window.close();</script>";
 }
}


echo $htmlData;

$title = addslashes($title);
$description = addslashes($description);
 include "image-upload-script.php";
if(isset($_POST['Submit']))
{

if($Submit=='Add')
{
  
 $select_student_name=mysqli_query($conn,"select * from  student where id='$name' "); 
 $name_rows=mysqli_fetch_array($select_student_name);
 $first_names=$name_rows['first_name'];
$last_names=$name_rows['last_name'];
 $full_name=$first_names . ' ' . $last_names;
 $contact_number=$name_rows['contact_number'];
 $course=$name_rows['course'];
 $badge=$name_rows['badge'];
 $amount=$name_rows['amount'];
$insert_student=mysqli_query($conn,"insert into invoice set name='$full_name', contact_number='$contact_number', course='$course', badge='$badge', total='$total', amount='$amount', status='$status', created_datetime='$currentTime' ");
     
   
     if($insert_student)
   {

      $msg = 'Invoice Added Successfully';
      header('Location:invoice-generation.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}

if($Submit=='Update')
{

 $select_student_name=mysqli_query($conn,"select * from  student where id='$name' "); 
 $name_rows=mysqli_fetch_array($select_student_name);
 $first_names=$name_rows['first_name'];
$last_names=$name_rows['last_name'];
 $full_name=$first_names . ' ' . $last_names;
 $contact_number=$name_rows['contact_number'];


   $update_student=mysqli_query($conn,"update invoice set name='$full_name', course='$course', contact_number='$contact_number', amount='$amount', bank_name='$bank_name', account_number='$account_number', ifsc_code='$ifsc_code', branch='$branch', status='$status', modified_datetime='$currentTime' where id='$ID' ");
   
      if($update_student)
   {
      $msg = 'Invoice Updated Successfully';
      header('Location:invoice-generation.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
    
   }

}

}



?>

<?


 
if($_POST['act']=='ust')
{
   ob_clean();
   if($id != '' && $amount_status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update invoice set amount_status = '$amount_status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from invoice where id = '$id'");
   if(mysqli_num_rows($rs_SelReg)>0)
   {
      $rows_Reg = mysqli_fetch_array($rs_SelReg);
   }        
   ?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['amount_status']?>')</script>
<?
   exit();
}

//ajax status activation ends
?>
<script language="javascript">

function chStatus(id,st){
      //alert(id);
             $.ajax({
            url:'invoice-generation.php',
            data:'act=ust&id='+id+"&amount_status="+st,      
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
     
      document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Paid</span>';
   }  
   else{
       document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Unpaid</span>';
     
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
  <body <? if($ID !='') { ?> onload ="getcoursename()" <? } ?>>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Invoice Generation </div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Generate Invoice</li>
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
                           
                          <h5 class="mb-0 text-uppercase">Student Info</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-3">
<label for="inputFirstName" class="form-label">Select Student</label>
<select class="form-select" name="name" id="name"  onChange="getcoursename(this.value);" required>
<option selected="">Select Student</option>
<? 
$sql=mysqli_query($conn,"select * from  student where status = '1' ORDER BY first_name asc"); 
while($row=mysqli_fetch_array($sql))
{
   $full_names=$row['first_name'] . ' ' . $row['last_name'];

?>

<option value="<?=$row['id']?>"<? if($full_names == $name) { ?>selected<? } ?>><? echo stripslashes($row['first_name']);?>&nbsp<? echo stripslashes($row['last_name']);?></option>
<?
}
?>  </select>

</div>
<div class="col-md-9">
</div>
                           <div class="col-md-6">
                           <span id="Coursename">

   

</span>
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
https://nupura.mistsolutions.in/adminln/invoice-generation.php?act=mail&id=4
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
<?  $select_student=mysqli_query($conn,"select * from invoice  where 1=1 $subqry order by id desc "); 
                        if(mysqli_num_rows($select_student)>>0){ 
                         ?>
<div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example2" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                   <th style="display:none">SNO </th>
                   <th >Date </th>
                           <th >Name</th>
                           <th >Course</th>
                           <th >Amount</th>
                           <th >Total</th>

                            <th>Payment Status</th>                      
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
                                 $name=$row_student['name'];
                             $course=$row_student['course'];
                             $amount=$row_student['amount'];
                             
                             $total=$row_student['total'];
                             $amount_status=$row_student['amount_status'];
                                 $status=$row_student['status'];
                                
                                 $created_datetime=$row_student['created_datetime'];
                                 ?>
                  <tr>
                     <td style="display:none"><?=$SNo;?></td>
                    <td><?=date('d-m-Y', strtotime($created_datetime))?></td>  
                     <td><?=$name;?></td>
                     
                     <td><?=str_replace(',', '<br>' , $course);?></td>
                     <td><?=str_replace(',', '&nbspGBP<br>' , $amount);?>&nbspGBP</td>
                     <td><?=$total;?>&nbspGBP</td>

                    <td><div id="spSt<?=$student_id?>"></div>
            <script>drwStatus('<?=$student_id?>', '<?=$amount_status?>')</script></td>
                      
                    <td>
                      <div class="d-flex order-actions">
                        <a href="export-invoice.php?id=<?=$student_id; ?>" target="_blank" class="btn btn-add btn-sm "  ><i class="lni lni-download"></i></a>
                                         

                        <a href="invoice-generation.php?act=mail&id=<?=$student_id ?>" class="btn btn-add btn-sm" ><i class="bx bx-mail-send"></i></a>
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
function getcoursename(val){

$.ajax({
url: "fetch-course.php", 
type: "POST",
data: "id="+val,
success: function(result){
$("#Coursename").html(result);
}});
}
</script>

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