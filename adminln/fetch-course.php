<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
include 'global-functions.php';
extract($_REQUEST);

$ID=$_POST['id'];
$select_student_id=mysqli_query($conn,"select * from student where id='$ID' "); 
if(mysqli_num_rows($select_student_id)>>0){ 
$rows_R=mysqli_fetch_array($select_student_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$course=explode(',',$course);
$badge=explode(',',$badge);
$amount=explode(',',$amount);


?>

   
 <table id="example" class="table table-bdr table-bordered" style="width:100%">
                <thead>
                  <tr>
                  
                   
                      <th >Course</th> 
                          <th >Badge</th>  
                        <th >Amount</th>  
                  </tr>
                </thead>
                <tbody>
                  
<? $total=0;
for($i=0; $i < count($course); $i++) { 
$total = $total + $amount[$i];
  ?>
                  <tr>
                  	
                   
                    <td><?=$course[$i]; ?></td>
                   
                    
                     <td><?=$badge[$i]; ?></td> 
                     
                     
                     <td><?=$amount[$i]; ?>&nbspGBP</td>
                   
                    
            
                   
                  </tr>
                  <? }?>
                  <td colspan="2" class="txt-right"><b>Total</b></td>
                  <td ><b><?=$total; ?>&nbspGBP</b>
<input type="hidden"  name="total"  value="<?=$total; ?>" >
                  </td>
                </tbody>
                
              </table>

<? } ?>


