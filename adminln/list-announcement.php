<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$StatusBlog=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($act=='delete' && $id>0) 
{
$select_announcement_image=mysqli_query($conn,"select * from  announcement where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_announcement_image);

      if($img_rows['uploads'] !='')
      {
         unlink('uploads/'.$img_rows['uploads']);
         
         
      }
    
    $announcement_DeleteValues = mysqli_query($conn,"delete from announcement where id = '$ID' ");
   if($announcement_DeleteValues)
   {
      $alert_msg = 'Announcement Details Deleted Successfully';
      header('Location:list-announcement.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:list-announcement.php?alert_msg='.$alert_msg);
   }

}
 
if($_POST['act']=='ust')
{
   ob_clean();
   //echo $Status;
   if($id != '' && $status != '')
   {
      $rs_UpdReg = mysqli_query($conn,"update announcement set status = '$status' where id = '$id'");
   }
   ?>
<?
    $rs_SelReg = mysqli_query($conn,"select * from announcement where id = '$id'");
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

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
      //alert(id);
             $.ajax({
            url:'list-announcement.php',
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
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Announcement</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Announcement</li>
              </ol>
            </nav>
          </div>
          <div class="ms-auto">
            <div class="col">
                    <!-- Button trigger modal -->
                    <a href="add-announcement.php" class="btn btn-primary">Create Announcement</a>
                  </div>
          </div>
        </div>        
        <h6 class="mb-0 text-uppercase">List Announcement</h6>
        <hr/>
        <?  $select_gallery=mysqli_query($conn,"select * from  announcement  where 1=1 $subqry order by id desc "); 
                        if(mysqli_num_rows($select_gallery)>>0){ 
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
        <div class="card">

          <div class="card-body">

            <div class="table-responsive">
              <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                  <tr>
                  <th style="display: none;">SNo</th>
                   <th >Date <br>Time</th>
                           <th >Tittle</th>
                           <th >Events Date</th>
                           <th >Type</th>


                           <th >Description</th>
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
             $tittle=$row_gallery['tittle'];
              $type=$row_gallery['type'];
                $url=$row_gallery['url'];
               //  $tittle=$row_gallery['tittle'];
             
 $announcement_date=$row_gallery['announcement_date'];
              $uploads=$row_gallery['uploads'];
                                 $status=$row_gallery['status'];
                                 $description=$row_gallery['description'];
                                 $created_datetime=$row_gallery['created_datetime'];
                                 ?>
                  <tr>
                    <td style="display: none;"><?=$SNo ;?></td>
                     <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
                    
                    <td><?=$tittle?></td>
                    <td><?=$announcement_date?></td>
                     <td><?=$type?></td>
                  

                    <td><? echo wordwrap($description, 80, "<br />\n"); ?></td>
                              
                             <td><div id="spSt<?=$gallery_id?>"></div>
            <script>drwStatus('<?=$gallery_id?>', '<?=$status?>')</script></td>
            
                    <td>
                      <div class="d-flex order-actions">
                        
                         <a href="add-announcement.php?id=<?=$gallery_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

                        <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-announcement.php?act=delete&id=<?=$gallery_id ?> ' }"><i class="bx bxs-trash"></i></a>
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



<?php

}

include 'template.php';

?>