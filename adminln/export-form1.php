<?
ob_start();
ob_clean();
session_start();
if($_SESSION['UID']=='' ) header('Location:index.php');
include 'dilg/cnt/join.php';
date_default_timezone_set("Asia/Kolkata");
$currentTime = date('Y-m-d H:i:s');
$currentDate = date('d-m-Y');
extract($_REQUEST);

$ID = $_GET['id'];
$order_id = $ID;

$sel_rows=mysqli_query($conn,"select * from form1 where id='$ID' ");
$rows_R = mysqli_fetch_object($sel_rows);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;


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
$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
}

}
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);

$pdf->SetTitle('The Bharatiya Janata Party');

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->SetFont('helvetica', '', 15); 


$pdf->AddPage();


$htmlData   .=  '<style>
.tr-head {
background-color:#fff;
color:#000;

}
.head{
background-color:#0d6f00;
color:#fff;
}
.tb-row{
padding:30px;
margin-bottom:20px;
}
.adds-titl{
line-height: 10px !important;
font-size: 12px;
color:#000;

}
</style>';


$htmlData   .=  '<table style="padding-bottom:20px;"><tr><td style="text-align:center;width:100%;"><a href="#" target="_blank"><img src="assets/images/Our/fav-icon.png" width="60px;"></a></td></tr></table>';



$htmlData   .=  '<table style="padding:4px;width:100%;"><tr>';

$htmlData   .=  '<td style="width:50%;"><table style="padding:4px;width:100%;"><tr class="tr-head" class="head"> 

<th style="border: 0px solid #ddd;" width="100%"><h1 style="font-size:14px;text-align:center;">District & Shaktikendra Infofmation</h1> </th>
</tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>District</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$rcategory_id.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Legislature</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$category_id.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Mandal</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$subcategory_id.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Shaktikendra Name
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$shaktikendra_name.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Shaktikendra No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$shaktikendra_no.'</td></tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Polling Station No

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$pooling_station_no.'</td></tr></table></td>'; 


$htmlData   .=  '<td style="width:50%;"><table style="padding:4px;width:100%;"><tr class="tr-head" class="head"> 

<th style="border: 0px solid #ddd;" width="100%"><h1 style="font-size:14px;text-align:center;">Booth  Infofmation</h1> </th>
</tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>First Booth No</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$first_booth_no.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Second Booth No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$second_booth_no.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Third Booth No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$third_booth_no.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Fourth Booth No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$fourth_booth_no.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Fifth Booth No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$fifth_booth_no.'</td></tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Sixth Booth No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$sixth_booth_no.'</td></tr></table></td></tr>'; 

$htmlData   .=  '<tr><td style="width:50%;"><table style="padding:4px;width:100%;"><tr class="tr-head" class="head"> 

<th style="border: 0px solid #ddd;" width="100%"><h1 style="font-size:14px;text-align:center;">Personal Infofmation</h1> </th>
</tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Passport Photo</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><img src="uploads/'.$image1.'" width="60px"></td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Name
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$name.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Father / Husband Name

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$father_name.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Date of Birth

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$dob.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Birth Place

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$birth_place.'</td></tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Marital Status

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$marital_status.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Caste
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$caste.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Comunity
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$comunity.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Political Position

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$political_position.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Qualification
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$qualification.'</td></tr></table></td>'; 

$htmlData   .=  '<td style="width:50%;"><table style="padding:4px;width:100%;"><tr class="tr-head" class="head"> 

<th style="border: 0px solid #ddd;" width="100%"><h1 style="font-size:14px;text-align:center;">Contact & Bank Infofmation</h1> </th>
</tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Address
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$address.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>City

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$city.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>State

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$state.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Pincode

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$pincode.'</td></tr>

<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Email id

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$email.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Mobile
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$mobile.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Whatspp No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$whatsapp_no.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Join BJP

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$join_bjp.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Bank Acc No
</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$bank_acc_no.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>IFSC

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$ifsc.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Bank Name

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$bank_name.'</td></tr>
<tr class="tr-head" style="background-color:#fff;color:#000">
<td class="tb-row" style="width:50%;text-align:center; font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;"><b>Branch Name

</b></td>  
<td class="tb-row" style="width:50%; text-align:center;font-weight: normal;font-size:13px;border: 1px solid #ddd;border-bottom: 1px solid #ddd;">'.$branch_name.'</td></tr></table></td>'; 



$htmlData .= '</tr></table>';







$htmlData   .=  '</body></html>';

$pdf->writeHTML($htmlData, true, false, true, false, '');

$pdf->lastPage();

$pdf_file_name = "<?=$name;?><?=$user_id;?>_aalayaa<?=$order_id;?>.pdf";
$pdf->Output($pdf_file_name, 'I');
