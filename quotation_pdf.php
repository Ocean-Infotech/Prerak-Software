<?php

include_once("root/config.php");
require_once("fpdf185/fpdf.php");

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$id = $_GET['id'];

function IND_money_format($amount)
{
    return number_format($amount, 2, '.', ',');
}

class PDF extends FPDF
{
    // Function to get the height of a MultiCell
    function GetMultiCellHeight($width, $text)
    {
        $tempPdf = new FPDF();
        $tempPdf->SetFont($this->FontFamily, $this->FontStyle, $this->FontSizePt);
        return $tempPdf->GetY() + $this->NbLines($width, $text) * 5; // Adjust line height accordingly
    }
    
}

$qry = "SELECT * FROM  tbl_purchase_quotation WHERE id='" . $id . "'";
$result = $ai_db->aiGetQueryObj($qry);
$currentdate = date("d-m-Y");

$qry3 = "SELECT * FROM  tbl_purchase_quotation WHERE id='" . $id . "'";
$result3 = $ai_db->aiGetQueryObj($qry3);

$clientQry = "Select * from tbl_vendor where id = " . $result[0]->vendor_id;
$resultClient = $ai_db->aiGetQueryObj($clientQry)[0];

$companygst = "select * from tbl_company where id='" . $result[0]->com_id . "'";
$companygstresult = $ai_db->aiGetQueryObj($companygst);

$pdf = new PDF();

$pdf->AddFont('DejaVuSans', '', 'DejaVuSans.php');
$pdf->AddFont('DejaVuSans', '', 'DejaVuSans.ttf', true);

$pdf->SetTitle('Purchase Quotation');

$pdf->AddPage();
$pdf->cell(80, 30, '', 'TL', 0, 'C');
$pdf->SetFont('helvetica', 'b', 20);
$pdf->Image("assets/images/pngwing.png", 20, 17, 40, 18);

if ($companygstresult[0]->image != "") {
    $pdf->cell(110, 30, '', 'TR', 1, 'C');
    $image_path="assets/company_logo/".$companygstresult[0]->image;
    $pdf->Image($image_path,150, 17, 40, 15);
} else {
    $pdf->SetFont('DejaVuSans', '', 25);
    $pdf->cell(110, 30, $companygstresult[0]->company_name, 'TR', 1, 'C');
}

$pdf->SetFont('helvetica', 'b', 12);

$pdf->cell(5, 2, '', 'L', 0);
$pdf->SetFillColor(255, 119, 1);
$pdf->SetDrawColor(255, 119, 1);

$pdf->cell(180, 2, '', 1, 0, 'C', true);

$pdf->SetDrawColor(0, 0, 0);
$pdf->cell(5, 2, '', 'R', 1);

$pdf->SetFillColor(255, 255, 255);
$pdf->cell(0, 2, '', 'BLR', 1, 'C', true);

$pdf->SetFillColor(114, 114, 113);

$pdf->SetTextColor(242, 242, 242);
$pdf->cell(0, 9, 'Quotation', 1, 1, 'C', true);

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'b', 11);
$pdf->cell(90, 6, 'Bill To Party : ', 1, 0);

//invoice no 
$pdf->cell(70, 6, 'Quotation ID', 'TBL', 0);
$pdf->cell(3, 6, ': ', 'TB', 0);
$pdf->cell(27, 6, $result[0]->quotation_no, '1', 1);

// vendor name
$pdf->cell(90, 6, $resultClient->vendor, 1, 0);

//invoice date
$pdf->cell(70, 6, 'Quotation Date', 'TBL', 0);
$pdf->cell(3, 6, ': ', 'TB', 0);
$pdf->cell(27, 6, date("d-m-Y", strtotime($result[0]->date)), '1', 1);

$pdf->SetFont('helvetica', 'b', 9);
$y = $pdf->GetY();
$x = $pdf->GetX();
$width = 90;
$pdf->MultiCell($width, 6, $result[0]->address, 'LRT', 'L', FALSE);
$pdf->SetXY($x + $width, $y);

$pdf->SetFont('helvetica', 'b', 11);
//Reverse Charge Applicable
$pdf->cell(70, 6, 'Reverse Charge Applicable?(Yes/No)', 'TBL', 0);
$pdf->cell(3, 6, ': ', 'TB', 0);
$pdf->cell(27, 6, $result[0]->rca_no, '1', 1);
$pdf->cell($width, 6, '', 'L', 0);
//   $y = $pdf->GetY();
//   $x = $pdf->GetX();
//   $pdf->SetXY($x + $width, $y);

$pdf->SetFont('helvetica', 'b', 11);
//state
$pdf->cell(70, 6, 'State', 'TBL', 0);
$pdf->cell(3, 6, ': ', 'TB', 0);
$pdf->cell(27, 6, $result[0]->state, '1', 1);
$pdf->cell($width, 6, '', 'L', 0);
//   $y = $pdf->GetY();
//   $x = $pdf->GetX();
//   $pdf->SetXY($x + $width, $y);

$pdf->SetFont('helvetica', 'b', 11);
//GST Party No Print
$pdf->cell(100, 6, 'GSTIN : ', 1, 1);

$pdf->SetFillColor(114, 114, 113);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetDrawColor(0, 0, 0);

$pdf->cell(8, 10, 'No', 'LTRB', 0, 'C', 1);
$pdf->cell(90, 10, 'Description', 'LTRB', 0, 'C', 1);
$pdf->cell(20, 10, 'HSN Code', 'LTRB', 0, 'C', 1);
$pdf->cell(23, 10, 'Rate', 'LTRB', 0, 'C', 1);
$pdf->cell(10, 10, 'Qty.', 'LTRB', 0, 'C', 1);
$pdf->cell(13, 10, 'GST', 'LTRB ', 0, 'C', 1);
$pdf->cell(26, 10, 'Net Amount', 'LTRB', 1, 'C', 1);

$pdf->SetTextColor(0, 0, 0);
$pdf->SetDrawColor(0, 0, 0);

$proqry_prod = "SELECT * FROM tbl_product_details ";
$pro_result1 = $ai_db->aiGetQueryObj($proqry_prod);

$proqry = "SELECT * FROM tbl_purchase_quotation_product WHERE vendor_id='" . $id . "'";
$pro_result = $ai_db->aiGetQueryObj($proqry);

if (COUNT($pro_result) > 0) {
    $c = 1;
    foreach ($pro_result as $pro_row) {
        
        // Printing the details in the PDF
        $pdf->SetFont('helvetica', 'b', 8);
        $pdf->cell(8, 6, $c, 'LR', 0, 'U');
        $pdf->cell(90, 6, $ai_core->aiGetValue(DB_PREFIX . "product_details", "product_name", "id", $pro_row->description), 'LR', 0, 'T');
        $pdf->cell(20, 6, $pro_row->hsn_code, 'LR', 0, 'T');
        $pdf->cell(23, 6, 'INR. ' . number_format($pro_row->rate, 2), 'LR', 0, 'T');
        $pdf->cell(10, 6, $pro_row->quantity, 'LR', 0, 'T');


        $gst_rate = $pro_row->gst_rate;


        if ($gst_rate == 0) {  
            $pdf->cell(13, 6, '0%', 'LR', 0, 'T');
        } elseif ($gst_rate == 5) {
            $pdf->cell(13, 6, '5%', 'LR', 0, 'T');
        } elseif ($gst_rate == 12) {
            $pdf->cell(13, 6, '12%', 'LR', 0, 'T');
        } elseif ($gst_rate == 18) {
            $pdf->cell(13, 6, '18%', 'LR', 0, 'T');
        } elseif ($gst_rate == 28) {
            $pdf->cell(13, 6, '28%', 'LR', 0, 'T');
        }

        $net_amount = number_format($pro_row->net_amount, 2);
        $pdf->cell(26, 6, 'INR. '.$net_amount , 'LR', 1, 'R');
        $c++;
    }

    // Filling empty rows if necessary
    // for ($i = $c; $i <= 13; $i++) {
    //     $pdf->cell(8, 6, '', 'LR', 0, 'U');
    //     $pdf->cell(90, 6, '', 'LR', 0, 'T');
    //     $pdf->cell(20, 6, '', 'LR', 0, 'T');
    //     $pdf->cell(20, 6, '', 'LR', 0, 'T');
    //     $pdf->cell(13, 6, '', 'LR', 0, 'T');
    //     $pdf->cell(13, 6, '', 'LR', 0, 'T');
    //     $pdf->cell(26, 6, '', 'LR', 1);
    // }
}

//blank black color cell
$pdf->SetFillColor(0, 0, 0);

$pdf->SetFont('helvetica', 'b', 11);
$pdf->cell(0, 2, '', 1, 1, 'C', true);

$pdf->cell(110, 6, 'Rupees(In Words)', 'TLR', 0);
$pdf->cell(50, 6, 'Total Amount', 1, 0);
$pdf->cell(30, 6, 'INR. ' . str_replace('₹', '', $result[0]->total), 1, 1, 'R');

$number = floatval(preg_replace('/[^\d.]/', '', $result[0]->grand_total));
$no = floor($number);
$point = round($number - $no, 2) * 100;
$hundred = null;
$digits_1 = strlen($no);
$i = 0;
$str = array();
$words = array(
    '0' => '',
    '1' => 'One',
    '2' => 'Two',
    '3' => 'Three',
    '4' => 'Four',
    '5' => 'Five',
    '6' => 'Six',
    '7' => 'Seven',
    '8' => 'Eight',
    '9' => 'Nine',
    '10' => 'Ten',
    '11' => 'Eleven',
    '12' => 'Twelve',
    '13' => 'Thirteen',
    '14' => 'Fourteen',
    '15' => 'Fifteen',
    '16' => 'Sixteen',
    '17' => 'Seventeen',
    '18' => 'Eighteen',
    '19' => 'Nineteen',
    '20' => 'Twenty',
    '30' => 'Thirty',
    '40' => 'Forty',
    '50' => 'Fifty',
    '60' => 'Sixty',
    '70' => 'Seventy',
    '80' => 'Eighty',
    '90' => 'Ninety'
);
$digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
while ($i < $digits_1) {
    $divider = ($i == 2) ? 10 : 100;
    $number = floor($no % $divider);
    $no = floor($no / $divider);
    $i += ($divider == 10) ? 1 : 2;
    if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str[] = ($number < 21) ? $words[$number] . " " . $digits[$counter] . $plural . " " . $hundred :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
    } else $str[] = null;
}
$str = array_reverse($str);
$result_in_words = implode('', $str);
$points = ($point) ?
    "." . $words[$point / 10] . " " . $words[$point = $point % 10] : '';
$totalfees_word =  $result_in_words . "Rupees ";

$pdf->SetFont('helvetica', 'b', 9);
// Ruppees in words cell
$pdf->cell(110, 6, $totalfees_word, 'LBR', 0);

$qry = "SELECT * FROM  tbl_purchase_quotation WHERE id='" . $id . "'";
$result = $ai_db->aiGetQueryObj($qry);

$pdf->SetFont('helvetica', 'b', 11);
//CGst in cell
$cgst = substr($result[0]->cgst, 0, 5);
$pdf->cell(50, 6, 'CGST', 1, 0);
$pdf->cell(30, 6, 'INR. ' . str_replace('₹', '', $result[0]->cgst), 1, 1, 'R');


$qry = "SELECT * FROM  tbl_bank_details WHERE com_id='".$result[0]->com_id ."' ORDER BY id";
$row = $ai_db->aiGetQueryObj($qry);

$pdf->cell(110, 6, 'Bank Name           : ' . $row[0]->bank_name . '', 'LBR', 0);

//sgst cell
$sgst = substr($result[0]->sgst, 0, 5);
$pdf->cell(50, 6, 'SGST', 1, 0);
$pdf->cell(30, 6, 'INR. ' . str_replace('₹', '', $result[0]->sgst), 1, 1, 'R');


//A/C Holder Name cell
$pdf->cell(110, 6, 'A/C Holder Name : ' . $row[0]->ac_holder_name . '', 1, 0);

//Total Amount cell
$pdf->cell(50, 6, 'Total Amount', 1, 0);
$pdf->cell(30, 6, 'INR. ' . str_replace('₹', '', $result[0]->grand_total), 1, 1, 'R');


//Bank A/C cell
$pdf->cell(110, 6, 'Bank A/C              : ' . $row[0]->bank_ac . '', 1, 0);

//Total Amount cell
$pdf->cell(80, 6, '', 1, 1);

//Bank IFSC cell
$pdf->cell(110, 6, 'Bank IFSC            : ' . $row[0]->bank_ifsc . '', 1, 0);

$pdf->SetFillColor(179, 179, 179);
//Grand Total cell
$pdf->cell(50, 6, 'Grand Total', 1, 0, 'L', true);
$pdf->cell(30, 6, 'INR. ' . str_replace('₹', '', $result[0]->grand_total), 1, 1, 'R');


//PAN No cell
$pdf->cell(110, 6, 'PAN No                 : ' . $row[0]->pan_no . '', 1, 0);

//blank cell
$pdf->cell(50, 6, '', 'LTB', 0);
$pdf->cell(30, 6, '', 'TBR', 1, 'R');

//PAN No cell
$pdf->cell(110, 6, 'GSTIN                   : ' . $companygstresult[0]->gstin . '', 1, 0);

//blank cell
$pdf->cell(80, 6, 'Pro. '.$companygstresult[0]->company_name, 1, 1, 'C');


$pdf->SetFont('helvetica', 'b', 10);

$pdf->cell(110, 6, 'Mo.                           : '.$companygstresult[0]->phone, 1, 0);

$pdf->cell(80, 6, '', 'LR', 1, 'C');

$pdf->cell(110, 6, 'Email                       : '.$companygstresult[0]->email, 1, 0);

$pdf->cell(80, 6, '', 'LR', 1, 'C');

$pdf->cell(110, 6, 'Address : ', 'LR', 0);

$pdf->cell(80, 6, '', 'LR', 1, 'C');

$pdf->SetFont('helvetica', 'b', 9);
$y = $pdf->GetY();
$x = $pdf->GetX();
$width = 110;
$pdf->MultiCell($width, 6, $companygstresult[0]->address1, 'LR', 'L', FALSE);
$pdf->SetXY($x + $width, $y);

//Reverse Charge Applicable
$pdf->cell(80, 6, '', 'LR', 1);
$pdf->cell($width, 6, '', 'L', 0);

$pdf->cell(80, 6, '', 'LR', 1);
$pdf->cell($width, 6, '', 'L', 0);

$pdf->SetFont('helvetica', '', 9);
$pdf->cell(80, 6, 'Authorise Signatory', 'LR', 0 ,'C');
$pdf->cell($width, 6, '', 'L', 1);

$pdf->SetFont('helvetica', 'b', 13);
$pdf->SetFillColor(114, 114, 113);
$pdf->SetTextColor(255, 255, 255);
$pdf->cell(190, 10, 'TERMS & CONDITIONS', 1, 1, 'C', 1);

$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);

$pdf->SetFont('helvetica', '', 8);
$pdf->MultiCell(190, 5, $result[0]->term_con, 1, 1, 'C', 1);


$qry_name = "SELECT * FROM  tbl_purchase_quotation WHERE id='" . $id . "'";
$result_name = $ai_db->aiGetQueryObj($qry_name);

$pdf->Output($result_name[0]->quotation_no . '.pdf', 'I'); // I means Inline view