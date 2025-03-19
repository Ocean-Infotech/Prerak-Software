<?php  



require_once("root/config.php");
require_once 'new-dompdf/autoload.inc.php';
// use Dompdf\Dompdf;

if (empty($_SESSION)) {
    echo "<script> window.location.replace('index.php'); </script>";
    die();
}

date_default_timezone_set('Asia/Kolkata');

use Dompdf\Dompdf;
use Dompdf\Options;

// Initialize Dompdf with options (if needed)
$options = new Options();
$options->set('isRemoteEnabled', true); // Enable loading of external images

$dompdf = new Dompdf($options);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$id = $_REQUEST['party'];
$mode = $_REQUEST['party_status'];
$start = $_REQUEST['start_date'];
$end = $_REQUEST['end_date'];


if ($mode == 'Sell') {
  $qry = "SELECT * FROM  tbl_clients WHERE id='" . $id . "'";
  $result = $ai_db->aiGetQueryObj($qry);
  
  $party_name = $result[0]->party_name;
  
    $companygst = "select * from tbl_company where id='" . $result[0]->com_id . "'";
    $companygstresult = $ai_db->aiGetQueryObj($companygst);

  if ($start == '' && $end == '') {

    $details = "SELECT * FROM  tbl_sales_invoice WHERE party_name='" . $id . "' AND status='Completed'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_cash_voucher WHERE party_id = '" . $id . "' AND party_type='Sell' AND status='Completed'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
  } else {
      
    $details = "SELECT * FROM tbl_sales_invoice WHERE party_name='" . $id . "' AND status='Completed'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_cash_voucher WHERE date>='" . $start . "' and date<='" . $end . "' and party_id = '" . $id . "' AND party_type='Sell' AND status='Completed'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
  }
}


if ($mode == 'Buy') {
  $qry = "SELECT * FROM  tbl_vendor WHERE id='" . $id . "'";
  $result = $ai_db->aiGetQueryObj($qry);

    $party_name = $result[0]->vendor;
  
    $companygst = "select * from tbl_company where id='" . $result[0]->com_id . "'";
    $companygstresult = $ai_db->aiGetQueryObj($companygst);

  if ($start == '' && $end == '') {
      
    $details = "SELECT * FROM  tbl_purchase_invoice WHERE vendor_id='" . $id . "' AND status='Completed'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_cash_voucher WHERE party_id = '" . $id . "' AND party_type='Buy' AND status='Completed'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
    
  } else {
      
    $details = "SELECT * FROM  tbl_purchase_invoice WHERE vendor_id='" . $id . "' AND status='Completed'";
    $result1 = $ai_db->aiGetQueryObj($details);
    $count = count($result1);

    $debit_details = "SELECT * FROM tbl_cash_voucher WHERE date>='" . $start . "' and date<='" . $end . "' and party_id = '" . $id . "' AND party_type='Buy' AND status='Completed'";
    $result2 = $ai_db->aiGetQueryObj($debit_details);
    
  }
}


$array2 = [];
$array = [];
$creadit_amount = 0;
$debit_total = 0;

if ($mode == 'Sell') {

    foreach ($result2 as $row2) {
        $creadit_amount += floatval($row2->debit_amount);
    
        $array2[] = array(
            'id' => $row2->id,
            'debit_amount' => $row2->debit_amount,
            'date' => $row2->date,
            'remark' => $row2->remark,
            'type' => $row2->type
        );
    }
    foreach ($result1 as $row1) {
        $debit_total_replace = str_replace('₹', '', $row1->grand_total);
        $debit_total += $debit_total_replace;
    
        
        $array[] = array(
            'grand_total' => str_replace('₹', '', $row1->grand_total),
            'date' => $row1->date,
            'invoic_no' => $row1->invoice_no
        );
    }
    
}else{
    foreach ($result2 as $row2) {
        $creadit_amount += floatval($row2->debit_amount);
    
        $array2[] = array(
            'id' => $row2->id,
            'debit_amount' => $row2->debit_amount,
            'date' => $row2->date,
            'remark' => $row2->remark,
            'type' => $row2->type
        );
    }
    foreach ($result1 as $row1) {
        $debit_total_replace = str_replace('₹', '', $row1->grand_total);
        $debit_total += $debit_total_replace;
    
        
        $array[] = array(
            'grand_total' => str_replace('₹', '', $row1->grand_total),
            'date' => $row1->bill_date,
            'invoic_no' => $row1->invioce_no
        );
    }    
}
function formatIndianRupees($amount) {
    // Convert to float if it's not already
    $amount = floatval($amount);

    // Split the amount into integer and decimal parts
    $amount_parts = explode('.', number_format($amount, 2, '.', ''));

    // Format the integer part with the Indian numbering system
    $integer_part = $amount_parts[0];
    $decimal_part = isset($amount_parts[1]) ? '.' . $amount_parts[1] : '';

    $length = strlen($integer_part);
    if ($length > 3) {
        $integer_part = substr($integer_part, 0, $length - 3) . ',' . substr($integer_part, $length - 3);
        $length = strlen($integer_part);
        for ($i = $length - 6; $i > 0; $i -= 2) {
            $integer_part = substr($integer_part, 0, $i) . ',' . substr($integer_part, $i);
        }
    }

    return '₹ '. $integer_part . $decimal_part;
}

if ($companygstresult[0]->image != "") {
    $logo_margin = '0px';
}else{
    $logo_margin = '20px';
}


$pending_total = $debit_total - $creadit_amount;

$html = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>'.$party_name.' - Account Statement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            font-family: "Roboto", "Helvetica", "Arial", "Noto Sans Gujarati", "Noto Sans Devanagari", sans-serif;
        }
        .container {
            width: 100%;
            margin: 0;
            border: 1px solid #000;
            padding: 0px;
        }
        .header, .footer {
            // text-align: center;
            font-weight: bold;
        }
        .header img {
            width: 150px;
        }
        .table-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-container, th, td {
            border: 1px solid black;
            border-left:none;
            text-align: left;
            padding: 0px;
            border-right:none;
        }
        .footer-info {
            margin-top: 10px;
            margin-left: 95px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header_top">
            
        </div>
        <div class="header">
            <img src="http://prerak.webtechinfoway.in/assets/images/pngwing.png" alt="Logo" style="margin: 50px 0px '.$logo_margin.' 50px;">';
            
            if ($companygstresult[0]->image != "") {
                $html .= '<img src="http://prerak.webtechinfoway.in/assets/company_logo/'.$companygstresult[0]->image.'" alt="Company Logo" style="margin: 50px 0px 0px 300px;">';
            }else{
                $html .= '<h1 style="margin: -80px 0px 0px 400px;">'.$companygstresult[0]->company_name.'</h1>';
            }
            $html .= '<p style="border: 5px solid #000;"></p>
            <p style="text-align: center;">Account Statement For - ' . $party_name . '</p>
            <p style="text-align: center;">Start Date - '.date("d-m-Y", strtotime($start)).' To End Date - '.date("d-m-Y", strtotime($end)).'</p>
        </div>
        <table class="table-container">
            <tr>
                <th style="padding: 8px;text-align: center;">Credit Particulars</th>
                <th style="padding: 8px;text-align: center;border-left:1px solid black;">Debit Particulars</th>
            </tr>';
        if($mode == 'Sell'){
        $html .= '<tr><td style="padding: 0px;width: 50%;vertical-align: top;">';
        
        foreach ($array2 as $arr2) {
            $html .= '<p style="padding: 5px;margin:0px;text-align: center">' . formatIndianRupees($arr2["debit_amount"]) . '  ' . date("d-m-Y", strtotime($arr2["date"])) . '<br>' . $arr2["type"] . '  [' . $arr2["remark"] .'] </p>';
        }
        
        $html .= '</td><td style="padding: 0px;width: 50%;border-left:1px solid black;vertical-align: top;">';
        
        foreach ($array as $arr) {
            $html .= '<p style="padding: 5px;margin:0px;text-align: center;">' . formatIndianRupees($arr['grand_total']) . '  ' . date("d-m-Y", strtotime($arr['date'])) . '<br> Invoice no. : ' . $arr['invoic_no'] . '</p>';
        }
            
        $html .= '</td></tr>';
        
        $html .= '</table>
        <div class="footer-info">
            <p>Credit Amount : '.formatIndianRupees($creadit_amount).'</p>
            <p>Pending Amount : '.formatIndianRupees($pending_total).'</p>
        </div>
        <table class="table-container">
            <tr>
                <td style="padding: 8px;border-right: 1px solid black;text-align: center;font-size:15px;"><span>Debit Amount : '.formatIndianRupees($debit_total).'</span></td>
                <td style="padding: 8px;text-align: center;font-size:15px;"><span>Total Amount : '.formatIndianRupees($debit_total).'</span></td>
            </tr>
        </table>';
        
        }else{
        $html .= '<tr><td style="padding: 0px;width: 50%;vertical-align: top;">';
        
        foreach ($array as $arr) {
            $html .= '<p style="padding: 5px;margin:0px;text-align: center;">' . formatIndianRupees($arr['grand_total']) . '  ' . date("d-m-Y", strtotime($arr['date'])) . '<br> Invoice no. : ' . $arr['invoic_no'] . '</p>';
        }
        
        $html .= '</td><td style="padding: 0px;width: 50%;border-left:1px solid black;vertical-align: top;">';
        
        
        foreach ($array2 as $arr2) {
            $html .= '<p style="padding: 5px;margin:0px;text-align: center">' . formatIndianRupees($arr2["debit_amount"]) . '  ' . date("d-m-Y", strtotime($arr2["date"])) . '<br>' . $arr2["type"] . '  [' . $arr2["remark"] .'] </p>';
        }
            
        $html .= '</td></tr>';  
        
        $html .= '</table>
        <div class="footer-info">
            <p>Credit Amount : '.formatIndianRupees($creadit_amount).'</p>
            <p>Pending Amount : '.formatIndianRupees($pending_total).'</p>
        </div>
        <table class="table-container">
            <tr>
                <td style="padding: 8px;border-right: 1px solid black;text-align: center;font-size:15px;"><span>Credit Amount : '.formatIndianRupees($debit_total).'</span></td>
                <td style="padding: 8px;text-align: center;font-size:15px;"><span>Total Amount : '.formatIndianRupees($debit_total).'</span></td>
            </tr>
        </table>';
        
        }
        
        
    $html .= '</div>
</body>
</html>
';

$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream($party_name.' - Account Statement', array("Attachment" => 0));