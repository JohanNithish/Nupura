<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
$currentTime =date('Y-m-d H:i:s');
$currentDate =date('d-m-Y');
extract($_REQUEST);

$ID = $_GET['id'];
$order_id = $ID;

$sel_rows=mysqli_query($conn,"select * from bill_rent where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$OrderDate = date('d-m-Y',strtotime($created_datetime));
// $Dates = date('18-01-2022');
$BillDate = date('d-m-Y', strtotime("first day of next month",strtotime($current_year.'-'.$month)));

function fetch_data()  
{ 
include 'dilg/cnt/join.php';
$ID = $_GET['id'];
$sel = "select * from bill_rent where id = '$ID'";
$sel_rows=mysqli_query($conn,"select * from bill_rent where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

$result = mysqli_query($conn, $sel);  
$output = '';
$sno = 0;
while($row_product=mysqli_fetch_array($result))
{

$sno = $sno+1;
$cottage_number=$row_product['cottage_number'];
$payment_status=$row_product['payment_status'];
$rent_charge=$row_product['rent_charge'];
$without_charge=$row_product['without_charge'];
$current_year=$row_product['current_year'];
$month=$row_product['month'];
$cgst=$row_product['cgst'];
$sgst=$row_product['sgst'];
$is_bscf=$row_product['is_bscf'];
$owner_name=$row_product['owner_name'];
$Guest_Charge=$row_product['Guest_Charge'];

$payment_mode=$row_product['payment_mode'];
$pay_desc=$row_product['pay_desc'];

if($is_bscf == 1){

if($without_charge !=''){
$GSTPrice1 = ($without_charge/100) * $cgst;
$GSTPrice=round($GSTPrice1, 0);
}
$output .= '<tr>  
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">1</td>  

<td class="tb-spcl" style="width:18%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:30px;line-height:2;text-align:center;">Supervision charges </td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$without_charge.'</td>
<td class="tb-spcl" style="width:16%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$GSTPrice.'</td>
<td class="tb-spcl" style="width:16%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$GSTPrice.'</td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;line-height:2;text-align:center;padding:30px;margin:30px;">Rs. '.$rent_charge.'</td>

</tr>
<tr>
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;"></td> 
<td class="tb-row" style="width:40%; font-weight: normal;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:10px;line-height:2;font-weight: bold;text-align:right;">For the Month of '.$month.'</td>  
<td class="tb-row" style="width:30%; font-weight: normal;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:right;padding:15px;line-height:2;font-weight: bold;">Total</td><td class="tb-row" style="product_amount:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;text-align:center;padding:15px;line-height:2;font-weight: bold;">Rs. '.$rent_charge.'</td> 
</tr>';
}else{
$without_charge = $without_charge/2;
if($without_charge !=''){
$GSTPrice1 = ($without_charge/100) * $cgst;
$GSTPrice=round($GSTPrice1, 2);
}
$withGST = $without_charge+(2*$GSTPrice);
$output .= '<tr>  
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">1</td>  

<td class="tb-spcl" style="width:18%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:30px;line-height:2;text-align:center;">Supervision charges </td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$without_charge.'</td>
<td class="tb-spcl" style="width:16%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$GSTPrice.'</td>
<td class="tb-spcl" style="width:16%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$GSTPrice.'</td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;line-height:2;text-align:center;padding:30px;margin:30px;">Rs. '.$withGST.'</td>

</tr>
<tr>  
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">2</td>  

<td class="tb-spcl" style="width:18%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:30px;line-height:2;text-align:center;">'.$owner_name.' </td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">Rs. '.$without_charge.'</td>
<td class="tb-spcl" style="width:16%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">-</td>
<td class="tb-spcl" style="width:16%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">-</td>
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;line-height:2;text-align:center;padding:30px;margin:30px;">Rs. '.$without_charge.'</td>

</tr>
<tr>
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;"></td> 
<td class="tb-row" style="width:40%; font-weight: normal;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:10px;line-height:2;font-weight: bold;text-align:right;">For the Month of '.$month.'</td>  
<td class="tb-row" style="width:30%; font-weight: normal;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:right;padding:15px;line-height:2;font-weight: bold;">Total</td><td class="tb-row" style="product_amount:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;text-align:center;padding:15px;line-height:2;font-weight: bold;">Rs. '.$rent_charge.'</td> 
</tr>';	
}  

}  
return $output;  
}
$select_name=mysqli_query($conn,"select * from resident where  unit_name='$unit_name' and cottage_number='$cottage_number'");
$row_name=mysqli_fetch_array($select_name); 
$Resident_name =$row_name['resident_name'];
$phone_number =$row_name['phone_number'];
$cottage_number =$row_name['cottage_number'];

$nmonth=date('m',strtotime($month));
require_once('tcpdf/tcpdf.php'); 

class MYPDF extends TCPDF { 
public function Header() {
}

public function Footer() {
// Position at 25 mm from bottom
$this->SetY(-15);
// Set font
$this->SetFont('helvetica', 'I', 8);

$this->Cell(0, 0, '', 0, 0, 'C');
$this->Ln();
$this->Cell(0,0,'', 0, false, 'C', 0, '', 0, false, 'T', 'M');

// Page number
// $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
}

}
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT,true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);

$pdf->SetTitle('bridavan');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins(PDF_MARGIN_TOP, 5);
$pdf->SetMargins(PDF_MARGIN_LEFT
, 5);
$pdf->SetMargins(PDF_MARGIN_RIGHT
, 5);


$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetAutoPageBreak(FALSE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->SetFont('helvetica', '', 15); 

$width = $pdf->pixelsToUnits(500); 
$height = $pdf->pixelsToUnits(480);

$resolution= array($width, $height);
$pdf->AddPage('L', $resolution);

// $pdf->AddPage('L', $resolution);

$htmlData   .=  '<style>
.tr-head {
background-color:#fff;
color:#000;

}
// .head{
//   background-color:#d9b242;
//   color:#000;
// }
.tb-row{
padding:30px;
margin-bottom:10px;
}
.tb-spcl{
padding:50px;
margin-bottom:35px;
}
.adds-titl{
line-height: 10px !important;
font-size: 12px;
color:#000;

}
</style>';


$htmlData   .=  '<table style="padding-bottom:5px;"><tr><td style="text-align:left;font-family:helvetica ; font-size:16px; font-weight: normal;width:75%;"><br><br><h5 style="font-size:20px;line-height:10px;color:grey;font-weight:600;">INVOICE / RECEIPT</h5><h5 style="line-height:10px;color:#333;font-weight: normal;"><span style="color:#333;font-weight: normal;">Receipt No. </span>#'.$nmonth.''.$current_year.''.$cottage_number.'R</h5></td><td style="text-align:left;width:25%;"><a href="https://brindavancrm.com" target="_blank"><img src="assets/images/logo-brindhavan.png" width="75px;"></a></td></tr></table>';

$htmlData   .=  '<table style="padding-top:15px;padding-bottom:10px;border-top:1px solid #dff8f1;"><tr><td style="text-align:left;width:60%;"><p class="adds-titl" style="line-height:18px;"><b>Brindavan Senior Citizen Foundation,</b><br>Coimbatore.</p><p class="adds-titl"><b>GST :</b> 33AAABB3041L1Z4</p><p class="adds-titl"><b>Month :</b> '.$month.'-'.$current_year.'</p><p class="adds-titl"><b>Bill Date : </b> '.$BillDate.'</p></td><td style="text-align:left;width:05%;"></td><td style="text-align:left;font-family:helvetica ; font-size:18px; width:35%;"><h5 class="adds-titl">Resident Information:</h5><p class="adds-titl" >'.$Resident_name.'</p><p class="adds-titl" style="line-height:3px;"><span style="font-size:10px;">'.$unit_name.'</span></p><p class="adds-titl" style="line-height:0px;"><b>Cottage No : </b> '.$cottage_number.'</p><p class="adds-titl"><b>Phone : </b> '.$phone_number.'</p></td></tr></table>';

$htmlData   .=  '<table style="padding:4px;width:100%;">
<tr style="background-color:#2e3192;">
<th style="width:10%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:center;font-weight: bold;color:#fff;">S.no</th>
<th style="width:18%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;font-weight: bold;text-align:center;color:#fff;"> Particular</th> 
<th style="width:20%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;font-weight: bold;text-align:center;color:#fff;"> Amount</th> 
<th style="width:16%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;font-weight: bold;text-align:center;color:#fff;"> CGST<br>('.$cgst.'%)</th> 
<th style="width:16%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;font-weight: bold;text-align:center;color:#fff;"> SGCT<br>('.$sgst.'%)</th> 
<th style="width:20%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:center;font-weight: bold;color:#fff;"> Total</th>

</tr>


'; 
$htmlData .= fetch_data(); 
if($payment_mode !=''){
$htmlData .='<tr >  

<td class="" style="width:100%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:0px;line-height:2;text-align:left;"><b>Payment Mode  - '.$payment_mode.' | Description  - '.$pay_desc.' </b></td>
</tr>'; }
if($notes !=''){
$htmlData .='<tr >  

<td class="" style="width:100%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:0px;line-height:2;text-align:left;"><b>'.$notes.' </b></td>
</tr>'; }
$htmlData   .=  '<br><br><tr><td class="tb-row" style="width:100%; font-weight: normal;font-size:10px;text-align:center;text-align:left;padding:15px;line-height:2;font-weight: bold;">( Cheque Subject to realisation )</td></tr><tr><td class="tb-row" style="width:100%; font-weight: normal;font-size:10px;text-align:center;padding:15px;line-height:2;font-weight: bold;">This is computer generated receipt no signature required.</td></tr>'; 



$htmlData .= '</table>';

$htmlData   .=  '</body></html>';

$pdf->writeHTML($htmlData, true, false, true, false, '');

$pdf->lastPage();

$pdf_file_name = "<?=$Resident_name;?><?=$cottage_number;?>.pdf";
$pdf->Output($pdf_file_name, 'I');
