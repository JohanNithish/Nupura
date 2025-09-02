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

$sel_rows=mysqli_query($conn,"select * from invoice where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
$OrderDate = date('d-m-Y',strtotime($created_datetime));
// $Dates = date('18-01-2022');
$BillDate = date('d-m-Y', strtotime("first day of next month",strtotime($current_year.'-'.$month)));



function fetch_data()  
{ 
include 'dilg/cnt/join.php';
$ID = $_GET['id'];
$sel = "select * from invoice where id = '$ID'";
$sel_rows=mysqli_query($conn,"select * from invoice where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;




$result = mysqli_query($conn, $sel);  
$output = '';
$sno = 0;
while($row_product=mysqli_fetch_array($result))
{


$name=$row_product['name'];
$contact_number=$row_product['contact_number'];
$sel_number=mysqli_query($conn,"select * from student where contact_number='$contact_number' ");
$row_number=mysqli_fetch_array($sel_number);
$badge=$row_number['created_datetime'];
$badgedate = date('Y',strtotime($badge));
$address=$row_number['address'];
$amount=$row_product['amount'];
$course=$row_product['course'];
$total=$row_product['total'];
$badge=$row_product['badge'];

$courses=explode(',',$course);
$badges=explode(',',$badge);
$amounts=explode(',',$amount);

$SNo = 0;
for($i=0; $i < count($courses); $i++) {
$SNo = $SNo + 1;

$output .= '<tr>  
<td class="tb-spcl" style="width:10%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;">'.$SNo.'</td>  

<td class="tb-spcl" style="width:40%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;padding:30px;line-height:2;text-align:center;">'.$courses[$i].' </td>
<td class="tb-spcl" style="width:30%; font-weight: normal;font-size:11px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;"> '.$badges[$i].' </td>

<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;line-height:2;text-align:center;padding:30px;margin:30px;"> '.$amounts[$i].' GBP</td>

</tr>

';
} 
}
$output .= '<tr>
<td class="tb-spcl" style="width:80%; font-weight: normal;font-size:12px;text-align:right;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;line-height:2;"><b>Grand Total</b></td>  
<td class="tb-spcl" style="width:20%; font-weight: normal;font-size:12px;border-top: 1px solid #ddd;text-align:center;border-bottom: 1px solid #ddd;line-height:2;"><b> '.$total.' GBP</b></td>  
</tr>';
return $output;  
}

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

$pdf->SetTitle('Nupra');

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


$htmlData   .=  '<table style="padding-bottom:5px;"><tr><td style="text-align:left;font-family:helvetica ; font-size:16px; font-weight: normal;width:75%;"><br><h5 style="font-size:20px;line-height:10px;color:grey;font-weight:600;">INVOICE / RECEIPT</h5><h5 style="line-height:10px;color:#333;font-weight: normal;"><span style="color:#333;font-weight: normal;">Receipt No. </span>#'.$ID.'</h5></td><td style="text-align:left;width:25%;"><a href="#" target="_blank"><img src="assets/images/Our/vc-green.png" width="300px;"></a></td></tr></table>';

$htmlData   .=  '<table style="padding-top:15px;padding-bottom:10px;border-top:1px solid #dff8f1;"><tr><td style="text-align:left;width:60%;"><p class="adds-titl" style="line-height:18px;"><b>Nupura School of Arts,</b><br>4 Wix Road 
Basingstoke<br>RG24 9ZF</p><p class="adds-titl"><b>Invoice Date : </b> '.$OrderDate.'</p></td><td style="text-align:left;width:05%;"></td><td style="text-align:left;font-family:helvetica ; font-size:18px; width:35%;"><h5 class="adds-titl">Student Information:</h5><p class="adds-titl" ><b>Name : </b>'.$name.'</p><p class="adds-titl"><b>Phone : </b> '.$contact_number.'</p></td></tr></table>';

$htmlData   .=  '<table style="padding:4px;width:100%;">
<tr style="background-color:#d76a25;">
<th style="width:10%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:center;font-weight: bold;color:#fff;">S.no</th>
<th style="width:40%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;font-weight: bold;text-align:center;color:#fff;"> Course</th> 
 
<th style="width:30%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;font-weight: bold;text-align:center;color:#fff;">Batch </th> 

<th style="width:20%;border-top: 1px solid #ddd;border-bottom: 1px solid #ddd;font-size:12px;text-align:center;font-weight: bold;color:#fff;"> Total</th>

</tr>


'; 
$htmlData .= fetch_data(); 

$htmlData   .=  '<tr><td class="tb-row" style="width:100%; font-size:11px;text-align:left;padding:15px;line-height:1.5;"><b><br>Account Details:</b> <br><b>Name : </b> Nupura school of Arts Limited<br><b>Sort code : </b> 04-00-03<br><b>Acct no : </b> 30835365</td></tr>'; 



$htmlData .= '</table>';

$htmlData   .=  '</body></html>';

$pdf->writeHTML($htmlData, true, false, true, false, '');

$pdf->lastPage();

$pdf_file_name = "$name - $currentTime.pdf";
$pdf->Output($pdf_file_name, 'I');
