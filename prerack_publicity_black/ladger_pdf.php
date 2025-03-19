<?php
// Include FPDF library
require('fpdf185/fpdf.php');
include('root/config.php');

error_reporting(E_ALL);


$id = $_REQUEST['party'];
$mode = $_REQUEST['party_status'];
$start = $_REQUEST['start_date'];
$end = $_REQUEST['end_date'];


if ($mode == 'sale') {
  $qry = "SELECT party_name FROM  tbl_clients_black WHERE id='" . $id . "'";
  $result = $ai_db->aiGetQueryObj($qry);
  // echo $qry;
  // exit;
  $party_name = $result[0]->party_name;

  if ($start == '' && $end == '') {

    $details = "SELECT * FROM  tbl_sales_invoice_black WHERE party_name='" . $party_name . "'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_sale_lasser_black WHERE party_id = '" . $id . "'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
  } else {
    $details = "SELECT * FROM tbl_sales_invoice_black WHERE party_name='" . $id . "'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_sale_lasser_black WHERE date>='" . $start . "' and date<='" . $end . "' and party_id = '" . $id . "'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
  }
}


if ($mode == 'purchase') {
  $qry = "SELECT vendor FROM  tbl_vendor_black WHERE id='" . $id . "'";
  $result = $ai_db->aiGetQueryObj($qry);

  $vendor = $result[0]->vendor;


  if ($start == '' && $end == '') {
    $details = "SELECT * FROM  tbl_purchase_invoice_black WHERE vendor_id='" . $id . "'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_purchase_lasser_black WHERE vendor_id = '" . $id . "'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
  } else {
    $details = "SELECT * FROM  tbl_purchase_invoice_black WHERE vendor_id='" . $id . "'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_purchase_lasser_black WHERE date>='" . $start . "' and date<='" . $end . "' and vendor_id = '" . $id . "'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
  }
}

$pdf = new FPDF();


$pdf->AddPage();
$pdf->Rect(10, 10, 190.5, 287);
// $pdf->cell(190, 30, '', 'TRL', 1, 'C');
$pdf->SetFont('helvetica', 'b', 20);
$pdf->Image("assets/images/pngwing.png", 20, 17, 40, 18);
if (isset($_SESSION['c_id'])) {
  // echo $_SESSION['c_id'] ; die;
  $cid = $_SESSION['c_id'];
  $companyimg = "select image from tbl_company_black where id='" . $cid . "'";
  $companyimgresult = $ai_db->aiGetQueryObj($companyimg);
  // print_r($companyimgresult); die;
  $image_path = "assets/company_logo/" . $companyimgresult[0]->image;
  $pdf->Image($image_path, 150, 20, 40, 15);
} else {
  $pdf->Image("assets/images/logo/logo.png", 150, 20, 40, 15);
}

// $pdf->cell(5, 20,100, 100);
$pdf->Cell(100, 30, "", 0, 10, 'C');
$pdf->SetFillColor(255, 119, 1); // Set fill color (orange)
$pdf->SetDrawColor(255, 119, 1); // Set border color (orange)

// Creating a filled rectangle
$pageWidth = $pdf->GetPageWidth();
$cellWidth = 180;
$pdf->SetX(($pageWidth - $cellWidth) / 2);
$pdf->Cell($cellWidth, 2, '', 0, 1, 'C', true);

$pdf->SetDrawColor(0, 0, 0); // Reset draw color to black

$pdf->Ln(3);
$pdf->SetFillColor(114, 114, 113);
// $pdf->SetFillColor(0, 0, 0);
$pdf->SetTextColor(242, 242, 242);
$pdf->cell(0, 9, "Account Statement For - " . ($mode == 'sale' ? $party_name : $vendor), 1, 1, 'C', true);
$pdf->Ln(3);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, "Start Date - " . date("d-m-Y", strtotime($start)) . " To End Date - " . date("d-m-Y", strtotime($end)), 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
// $pdf->Cell(0, 10, "Account Statement For - " . ($mode == 'sale' ? $party_name : $vendor), 0, 1, 'C');
// $pdf->Cell(0, 10, "Date Range: " . date("d-m-Y", strtotime($start)) . " to " . date("d-m-Y", strtotime($end)), 0, 1, 'C');
$pdf->Ln(3);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(95, 8, 'Credit Particulars', 1, 0, 'C');
$pdf->Cell(95, 8, 'Debit Particulars', 1, 1, 'C');
$pdf->SetFont('Arial', '', 10);

$array2 = [];
$array = [];
$creadit_amount = 0;
$debit_amount = 0;
$totalDebitAmount = 0;
$totalCreditAmount = 0;

foreach ($result2 as $row2) {
  $row2->debit_amount = str_replace('₹', '', $row2->debit_amount);
  $debit_amount = is_numeric($row2->debit_amount) ? (float)$row2->debit_amount : 0.0;
  // $creadit_amount += +$row2->debit_amount;
  $creadit_amount += $debit_amount;
  $totalDebitAmount += $debit_amount;

  $array2[] = array(
    'id' => $row2->id,
    'debit_amount' => $debit_amount,
    'date' => $row2->date,
    'remark' => $row2->remark,
    'type' => $row2->type
  );
}

foreach ($result1 as $row1) {
  $row1->grand_total = str_replace('₹', '', $row1->grand_total);
  $row1->grand_total = is_numeric($row1->grand_total) ? (float)$row1->grand_total : 0.0;
  $debit_amount += $row1->grand_total;
  $totalCreditAmount += $row1->grand_total;

  $array[] = array(
    'grand_total' => $row1->grand_total,
    'date' => $row1->date,
    'invoice_no' => $row1->invoice_no
  );
}

function IND_money_format($money)
{
  $len = strlen($money);
  $m = '';
  $money = strrev($money);
  for ($i = 0; $i < $len; $i++) {
    if (($i == 3 || ($i > 3 && ($i - 1) % 2 == 0)) && $i != $len) {
      $m .= ',';
    }
    $m .= $money[$i];
  }
  return strrev($m) . '.00';
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(95, 8, "Total Debit: RS. " . number_format($totalDebitAmount, 2), 1, 0, 'C');
$pdf->Cell(95, 8, "Total Credit: RS. " . number_format($totalCreditAmount, 2), 1, 1, 'C');

$pdf->Output();
