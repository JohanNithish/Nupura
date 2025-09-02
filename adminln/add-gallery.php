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



if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}
if($filetext2 !=''){
$img_subqry .= ", image2 = '$filetext2'";
$img_subqry .= ", thumb_image2 = '$filetext2'";
}
if($filetext3 !=''){
$img_subqry .= ", image3 = '$filetext3'";
$img_subqry .= ", thumb_image3 = '$filetext3'";
}
if($filetext4 !=''){
$img_subqry .= ", image4 = '$filetext4'";
$img_subqry .= ", thumb_image4 = '$filetext4'";
}
if($filetext5 !=''){
$img_subqry .= ", image5 = '$filetext5'";
$img_subqry .= ", thumb_image5 = '$filetext5'";
}
if($filetext6 !=''){
$img_subqry .= ", image6 = '$filetext6'";
$img_subqry .= ", thumb_image6 = '$filetext6'";
}
if($filetext7 !=''){
$img_subqry .= ", image7 = '$filetext7'";
$img_subqry .= ", thumb_image7 = '$filetext7'";
}
if($filetext8 !=''){
$img_subqry .= ", image8 = '$filetext8'";
$img_subqry .= ", thumb_image8 = '$filetext8'";
}
if($filetext9 !=''){
$img_subqry .= ", image9 = '$filetext9'";
$img_subqry .= ", thumb_image9 = '$filetext9'";
}
if($filetext10 !=''){
$img_subqry .= ", image10 = '$filetext10'";
$img_subqry .= ", thumb_image10 = '$filetext10'";
}
if($Submit=='Add')
{
   $insert_gallery=mysqli_query($conn,"insert into gallery set category_names='$category_names', type='Photo', status = '$status', created_datetime = '$currentTime' $img_subqry ");
  
      if($insert_gallery)
   {

      $msg = 'Photos Added Successfully';
      header('Location:add-gallery.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}

if($Submit=='Update')
{

$select_gallery_image=mysqli_query($conn,"select * from  gallery where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_gallery_image);


if($filetext1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
}
}
if($filetext2 !='')
{ 
if($img_rows['image2'] !='')
{

unlink('uploads/'.$img_rows['image2']);
}
}
if($filetext3 !='')
{ 
if($img_rows['image3'] !='')
{

unlink('uploads/'.$img_rows['image3']);
}
}
if($filetext4 !='')
{ 
if($img_rows['image4'] !='')
{

unlink('uploads/'.$img_rows['image4']);
}
}
if($filetext5 !='')
{ 
if($img_rows['image5'] !='')
{

unlink('uploads/'.$img_rows['image5']);
}
}
if($filetext6 !='')
{ 
if($img_rows['image6'] !='')
{

unlink('uploads/'.$img_rows['image6']);
}
}
if($filetext7 !='')
{ 
if($img_rows['image7'] !='')
{

unlink('uploads/'.$img_rows['image7']);
}
}
if($filetext8 !='')
{ 
if($img_rows['image8'] !='')
{

unlink('uploads/'.$img_rows['image8']);
}
}
if($filetext9 !='')
{ 
if($img_rows['image9'] !='')
{

unlink('uploads/'.$img_rows['image9']);
}
}
if($filetext10 !='')
{ 
if($img_rows['image10'] !='')
{

unlink('uploads/'.$img_rows['image10']);
}
}
   $update_gallery=mysqli_query($conn,"update gallery set category_names='$category_names', status = '$status', modified_datetime='$currentTime' $img_subqry where id='$ID' ");
      if($update_gallery)
   {
      $msg = 'Photo Updated Successfully';
      header('Location:add-gallery.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
    
   }

}

}

if($ID !='') {
$select_gallery_id=mysqli_query($conn,"select * from  gallery where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_gallery_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>

<?

if($act=='delete' && $id>0) 
{
$select_gallery_image=mysqli_query($conn,"select * from  gallery where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_gallery_image);

    
if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
if($img_rows['image2'] !='')
{
unlink('uploads/'.$img_rows['image2']);
unlink('uploads/'.$img_rows['thumb_image2']);

}
if($img_rows['image3'] !='')
{
unlink('uploads/'.$img_rows['image3']);
unlink('uploads/'.$img_rows['thumb_image3']);

}
if($img_rows['image4'] !='')
{
unlink('uploads/'.$img_rows['image4']);
unlink('uploads/'.$img_rows['thumb_image4']);

}
if($img_rows['image5'] !='')
{
unlink('uploads/'.$img_rows['image5']);
unlink('uploads/'.$img_rows['thumb_image5']);

}
if($img_rows['image6'] !='')
{
unlink('uploads/'.$img_rows['image6']);
unlink('uploads/'.$img_rows['thumb_image6']);

}
if($img_rows['image7'] !='')
{
unlink('uploads/'.$img_rows['image7']);
unlink('uploads/'.$img_rows['thumb_image7']);

}
if($img_rows['image8'] !='')
{
unlink('uploads/'.$img_rows['image8']);
unlink('uploads/'.$img_rows['thumb_image8']);

}
if($img_rows['image9'] !='')
{
unlink('uploads/'.$img_rows['image9']);
unlink('uploads/'.$img_rows['thumb_image9']);

}
if($img_rows['image10'] !='')
{
unlink('uploads/'.$img_rows['image10']);
unlink('uploads/'.$img_rows['thumb_image10']);

}
    
    $gallery_DeleteValues = mysqli_query($conn,"delete from gallery where id = '$ID' ");
   if($gallery_DeleteValues)
   {
      $alert_msg = 'Gallery Details Deleted Successfully';
      header('Location:add-gallery.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:add-gallery.php?alert_msg='.$alert_msg);
   }

}
 
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update gallery set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from gallery where id = '$id'");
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
            url:'add-gallery.php',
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
               <div class="breadcrumb-title pe-3">Gallery</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add Gallery</li>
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
                           
                          <h5 class="mb-0 text-uppercase">Gallery Info</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-6">
                              <label for="inputtext" class="form-label">Category Name</label>
                              <input type="text" class="form-control" id="category_names" name="category_names" placeholder="Category Name" value="<?=$category_names; ?>" >
                           </div>
                           



<div class="col-md-6">
<label for="inputLastName" class="form-label">Image <span class="color-red"> (Use compressed image only 500 * 500)</span></label>
<input class="form-control" type="file" id="file1" name="file1" <? if($image1 =='') { echo "required"; } ?> onchange="preview(1)">
<input type="text" name="filetext1" value="<?=$profile_picture; ?>" class="form-control input-hidden" id="profile_images1" placeholder="profile_images" <? if($image1 =='') { echo "required"; } ?>>

<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br> <img src="<?=$thumb_img_src1?>" style=" max-height:100px;"> 
<? } ?></div>
<div id="uploaded_image1"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 2</label>
<input class="form-control" type="file" id="file2" name="file2" onchange="preview(2)">
<input type="hidden" name="filetext2" value="<?=$profile_picture; ?>" class="form-control" id="profile_images2" placeholder="profile_images" >
<br>
<div id="output2">
<? if($image2 !='') { if(file_exists('uploads/'.$thumb_image2)) { $thumb_img_src2 = 'uploads/'.$thumb_image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,2)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src2?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image2"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 3</label>
<input class="form-control" type="file" id="file3" name="file3" onchange="preview(3)">
<input type="hidden" name="filetext3" value="<?=$profile_picture; ?>" class="form-control" id="profile_images3" placeholder="profile_images" >
<br>
<div id="output3">
<? if($image3 !='') { if(file_exists('uploads/'.$thumb_image3)) { $thumb_img_src3 = 'uploads/'.$thumb_image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,3)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src3?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image3"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 4</label>
<input class="form-control" type="file" id="file4" name="file4" onchange="preview(4)">
<input type="hidden" name="filetext4" value="<?=$profile_picture; ?>" class="form-control" id="profile_images4" placeholder="profile_images" >
<br>
<div id="output4">
<? if($image4 !='') { if(file_exists('uploads/'.$thumb_image4)) { $thumb_img_src4 = 'uploads/'.$thumb_image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,4)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src4?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image4"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 5</label>
<input class="form-control" type="file" id="file5" name="file5" onchange="preview(5)">
<input type="hidden" name="filetext5" value="<?=$profile_picture; ?>" class="form-control" id="profile_images5" placeholder="profile_images" >
<br>
<div id="output5">
<? if($image5 !='') { if(file_exists('uploads/'.$thumb_image5)) { $thumb_img_src5 = 'uploads/'.$thumb_image5; } else { $thumb_img_src5 = 'uploads/'.$image5; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src5?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image5"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 6</label>
<input class="form-control" type="file" id="file6" name="file6" onchange="preview(6)">
<input type="hidden" name="filetext6" value="<?=$profile_picture; ?>" class="form-control" id="profile_images6" placeholder="profile_images" >
<br>
<div id="output6">
<? if($image6 !='') { if(file_exists('uploads/'.$thumb_image6)) { $thumb_img_src6 = 'uploads/'.$thumb_image6; } else { $thumb_img_src6 = 'uploads/'.$image6; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,6)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src6?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image6"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 7</label>
<input class="form-control" type="file" id="file7" name="file7" onchange="preview(7)">
<input type="hidden" name="filetext7" value="<?=$profile_picture; ?>" class="form-control" id="profile_images7" placeholder="profile_images" >
<br>
<div id="output7">
<? if($image7 !='') { if(file_exists('uploads/'.$thumb_image7)) { $thumb_img_src7 = 'uploads/'.$thumb_image7; } else { $thumb_img_src7 = 'uploads/'.$image7; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,7)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src7?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image7"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 8</label>
<input class="form-control" type="file" id="file8" name="file8" onchange="preview(8)">
<input type="hidden" name="filetext8" value="<?=$profile_picture; ?>" class="form-control" id="profile_images8" placeholder="profile_images" >
<br>
<div id="output8">
<? if($image8 !='') { if(file_exists('uploads/'.$thumb_image8)) { $thumb_img_src8 = 'uploads/'.$thumb_image8; } else { $thumb_img_src8 = 'uploads/'.$image8; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,8)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src8?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image8"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 9</label>
<input class="form-control" type="file" id="file9" name="file9" onchange="preview(9)">
<input type="hidden" name="filetext9" value="<?=$profile_picture; ?>" class="form-control" id="profile_images9" placeholder="profile_images" >
<br>
<div id="output9">
<? if($image9 !='') { if(file_exists('uploads/'.$thumb_image9)) { $thumb_img_src9 = 'uploads/'.$thumb_image9; } else { $thumb_img_src9 = 'uploads/'.$image9; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,9)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src9?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image9"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 10</label>
<input class="form-control" type="file" id="file10" name="file10" onchange="preview(10)">
<input type="hidden" name="filetext10" value="<?=$profile_picture; ?>" class="form-control" id="profile_images10" placeholder="profile_images" >
<br>
<div id="output10">
<? if($image10 !='') { if(file_exists('uploads/'.$thumb_image10)) { $thumb_img_src10 = 'uploads/'.$thumb_image10; } else { $thumb_img_src10 = 'uploads/'.$image10; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,10)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src10?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image10"></div>
</div>

 <div class="col-md-6">
                          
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
<?  $select_gallery=mysqli_query($conn,"select * from  gallery  where type='Photo' $subqry order by id desc "); 
                        if(mysqli_num_rows($select_gallery)>>0){ 
                         ?>
<div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                  <th style="display: none;">SNo</th>
                   <th >Date <br>Time</th>
                           <th >Image</th>
                           <th >Category</th>
                          
                           <th >Status</th>                         
                           <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?   
                                 $SNo = 0;
                                 while($row_gallery=mysqli_fetch_array($select_gallery))
                                   
                                 { 
                                 $SNo = $SNo + 1; 
                                 $gallery_id=$row_gallery['id'];
                                 $category_names=$row_gallery['category_names'];
                             
                                 $image1=$row_gallery['image1'];
                                 $status=$row_gallery['status'];
                                
                                 $created_datetime=$row_gallery['created_datetime'];
                                 ?>
                  <tr>
                    <td style="display:none"><?=$SNo;?></td>
                     <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
                   <td><? if($image1 !='') { ?><img src="uploads/<?=$image1; ?>" class="aling-cent" width="60px;;"><? } ?></td>
                   <td><?=$category_names;?></td>
                    
                              
                             <td><div id="spSt<?=$gallery_id?>"></div>
            <script>drwStatus('<?=$gallery_id?>', '<?=$status?>')</script></td>
            
                    <td>
                      <div class="d-flex order-actions">
                        
                         <a href="add-gallery.php?id=<?=$gallery_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

                        <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-gallery.php?act=delete&id=<?=$gallery_id ?> ' }"><i class="bx bxs-trash"></i></a>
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
  <script src="assets/js/app.js"></script>
<?php
}
include 'template.php';
?>