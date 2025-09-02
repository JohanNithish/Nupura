<?php

function main() {

extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


$title = addslashes($title);
  $url = addslashes($url);
  $published_by = addslashes($published_by);
  $content = addslashes($content);
  $meta_title = addslashes($meta_title);
  $meta_keywords = addslashes($meta_keywords);
  $meta_description = addslashes($meta_description);
  $short_description = addslashes($short_description);

if(isset($_POST['Submit']))
{
 

if($Submit=='Add')
{
if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}
   $insert_blog=mysqli_query($conn,"insert into blogs set title = '$title', url = '$url', published_by = '$published_by', content = '$content', short_description = '$short_description', status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', created_by = '".$_SESSION['UID']."', created_datetime = '$currentTime' $img_subqry ");
      if($insert_blog)
   {

      $msg = 'Blogs Added Successfully';
      header('Location:list-blog.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to add try once again!!!';
   }

}

if($Submit=='Update')
{

$select_blogs_image=mysqli_query($conn,"select * from  blogs where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_blogs_image);



if($filetext1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
}
}
if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}

   $update_blog=mysqli_query($conn,"update blogs set title = '$title', url = '$url', published_by = '$published_by', content = '$content', short_description = '$short_description', status = '$status', meta_title = '$meta_title', meta_description = '$meta_description', meta_keywords = '$meta_keywords', modified_datetime='$currentTime' $img_subqry where id='$ID' ");


      if($update_blog)
   {
      $msg = 'Blogs Updated Successfully';
      header('Location:list-blog.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
    
   }

}

}

if($ID !='') {
$select_product_id=mysqli_query($conn,"select * from  blogs where id='$ID' "); 

$rows_R=mysqli_fetch_array($select_product_id);

foreach($rows_R as $K1=>$V1) $$K1 = $V1;

}

?>
<style>
  .cke_contents{
height: 300px !important;
  }
   input:required:focus {
      border: 2px solid red;
      outline: none;
     }

input:required:focus {
border: 2px solid red;
outline: none;
}
</style>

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


 <script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>



  <body >

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Blogs</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add Blog</li>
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
                           
                          <h5 class="mb-0 text-uppercase">Blog Info</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-6">
                              <label for="inputtext" class="form-label">Blog Title</label>
                              <input type="text" class="form-control" id="title" name="title" placeholder="Blog Title" value="<?=$title; ?>" required>
                           </div>
                           <div class="col-md-6">
                              <label for="inputtext" class="form-label">Blog url</label>
                              <input type="text" class="form-control" id="url" name="url" placeholder="Blog url" value="<?=$url; ?>" required>
                           </div>
                          
                         
<div class="col-md-6">
<label for="inputLastName" class="form-label">Blog Image (600px * 600px)</label>
                            
<input class="form-control" type="file" id="file2" name="image1" onchange="preview(2)" <? if($image1 =='') { echo "required"; } ?>>
<input type="hidden" name="filetext1" value="<?=$profile_picture; ?>" class="form-control" id="profile_images2" placeholder="profile_images" >
<br>
<div id="output2">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<img src="<?=$thumb_img_src1?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image2"></div>
</div>

                            <div class="col-md-6">
                              <label for="inputtext" class="form-label">Publishing By</label>
                              <input type="text" class="form-control" id="published_by" name="published_by" placeholder="Publishing By" value="<?=$published_by; ?>" required>
                           </div>

                           <div class="col-12">
                              <label for="inputAddress" class="form-label">Short Description</label>
                              <textarea class="form-control" id="inputAddress" placeholder="Short Description..." rows="3" name="short_description" required><?=stripslashes($short_description)?></textarea>
                           </div>

                             <div class="col-12">
                              <label for="inputAddress" class="form-label">Blog Content</label>
                              <textarea id="editor" name="content" required><?=stripslashes($content)?></textarea>

                           </div>

                            <hr/>
                           
                       
                           <div class="card-title d-flex align-items-center">
                           
                          <h5 class="mb-0 text-uppercase">SEO Info </h5>
                 
                        </div>
                        <hr>

                         
                          
                           <div class="col-12">
                              <label for="inputAddress" class="form-label">Meta Title</label>
                              <textarea class="form-control" id="inputAddress" placeholder="Meta Title..." rows="3" name="meta_title" ><?=stripslashes($meta_title)?></textarea>
                           </div>
                           <div class="col-12">
                              <label for="inputAddress2" class="form-label">Meta Description</label>
                              <textarea class="form-control" id="inputAddress2" placeholder="Meta Description..." rows="3" name="meta_description" ><?=stripslashes($meta_description)?></textarea>
                           </div>
                            <div class="col-12">
                              <label for="inputAddress2" class="form-label">Meta Keywords</label>
                              <textarea class="form-control" id="inputAddress2" placeholder="Meta Keywords..." rows="3" name="meta_keywords" ><?=stripslashes($meta_keywords)?></textarea>
                           </div>
                        
                           <div class="col-6">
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
         
             
    
    <script src="https:////cdn.ckeditor.com/4.8.0/full-all/ckeditor.js"></script>
  
    <script>

CKEDITOR.replace( 'editor');
  minHeight: '800px'
    </script>

     <script>

CKEDITOR.replace( 'editor1');

    </script>
     <script>

CKEDITOR.replace( 'editor2');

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
        url:"upload-2.php",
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