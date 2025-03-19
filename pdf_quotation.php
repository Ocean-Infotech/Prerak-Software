<?php  

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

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

$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Perfoma Invoice</title>
</head>
<body>
    <table style="width: 700px; font-family: arial; margin: 0 auto;" cellpadding="0" cellspacing="0" role="presentation">
    <tr style="border:1px solid #000;">
        <td>
           <img style="display: block;margin: 20px 10px 10px 10px;" src="http://prerak.webtechinfoway.in/assets/images/pngwing.png" alt="ERPHeader" width="50%">
        </td>
        <td>
           <img style="display: block;margin: 20px 10px 10px 150px;" src="http://prerak.webtechinfoway.in/assets/images/logo/logo.png" alt="ERPHeader" width="50%">
        </td>
    </tr>
    <tr>
        <td style="padding: 5px; border:1px solid #000; font-size: 20px; border-top: none; text-align: center;background-color: #808080; color: #ffffff;font-weight: bold;" colspan="2">Quotation</td>
    </tr>
    <tr>
        <td style="padding-left: 0px; border-left:1px solid #000;border-right:1px solid #000; width:60%;">
            <h5 style="font-size: 15px; padding-left: 5px; border-bottom:1px solid #000; margin-top: 9px;">Bill To Party : </h5>
            <p style="font-size: 15px; padding-left: 5px; border-bottom:1px solid #000; margin-top: -20px;">Yagnikgiri Gauswami</p>
            <p style="font-size: 12px; padding-left: 5px; border-bottom:0px solid #000; margin-top: -12px; margin-bottom: 5px;"> FF-103 Alpha One, Near Ambedkar chok,150 Feet Ring Road, Rajkot - 360004150 Feet Ring Road, Rajkot - 360004150 Feet Ring Road, Rajkot - 360004</p>
        </td>
        <td style="padding-left: 0px; border-right:1px solid #000;width:40%;">
            <p style="font-size: 15px; padding-left: 5px;border-bottom:1px solid #000; margin-top: 5px;margin-left: 0px;">Quotation ID :  QN-006 </p>
            <p style="font-size: 15px; padding-left: 5px;border-bottom:1px solid #000; margin-top: -12px;margin-left: 0px;">Quotation Date : 20-02-2025 </p>
            <p style="font-size: 15px; padding-left: 5px;border-bottom:1px solid #000; margin-top: -12px;margin-left: 0px;">Reverse Charge Applicable?(Yes/No) : No </p>
            <p style="font-size: 15px; padding-left: 5px; border-bottom:0px solid #000; margin-top: -12px;margin-bottom: 5px;">State : Gujarat </p>
        </td>
    </tr>
    
    <tr>
        <td style="padding: 0px; border:1px solid #000;" colspan="2">
            <table class="table-bordered" cellpadding="0" cellspacing="0" style="width: 698px;">
                <thead>
                    <tr>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">No.</th>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">Description</th>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">HSN Code</th>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">RATE</th>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">QTY.</th>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">GST%</th>
                        <th style="padding: 5px;font-size: 15px;background-color: #808080; color: #ffffff;font-weight: bold;">AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd; width: 15px;text-align: center;">1</td>
                        <td style="font-size: 15px;padding: 6px; padding-top: 2px;padding-bottom: 4px; border:1px solid #ddd; width: 265px;"><p style="font-size: 10px;margin-top: 0px;margin-bottom: 0;">Printing / Pasting / Mounting & Material Charge</p></td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">4911</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">2,000.00</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">10</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">18%</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">20,000.00</td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd; width: 15px;text-align: center;">2</td>
                        <td style="font-size: 15px;padding: 6px; padding-top: 2px;padding-bottom: 4px; border:1px solid #ddd; width: 265px;"><p style="font-size: 10px;margin-top: 0px;margin-bottom: 0;">Printing / Pasting / Mounting & Material Charge / Printing / Pasting / Mounting & Material Charge</p></td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">4911</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">2,000.00</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">10</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">18%</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">20,000.00</td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd; width: 15px;text-align: center;">3</td>
                        <td style="font-size: 15px;padding: 6px; padding-top: 2px;padding-bottom: 4px; border:1px solid #ddd; width: 265px;"><p style="font-size: 10px;margin-top: 0px;margin-bottom: 0;">Printing / Pasting / Mounting & Material Charge</p></td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">4911</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">2,000.00</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">10</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">18%</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;">20,000.00</td>
                    </tr>
                    <tr>
                        <td style="font-size: 12px;text-align: left;padding: 3px; border:1px solid #ddd;" colspan="5">Rupees (In Words) <br> <p style="font-size: 10px;margin-top: 0px;margin-bottom: 0;">Twenty Four Thousands Three Hundred and Twenty Six Rupees </p></td>
                        <td style="font-size: 15px;text-align: right;padding: 6px; border:1px solid #ddd;">Basic Amount</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;"></td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px;text-align: left;padding: 6px; border:1px solid #ddd;" colspan="5">Bank Name : State Bank Of India</td>
                        <td style="font-size: 15px;padding: 6px;text-align: right; border:1px solid #ddd;">CGST</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;"></td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px;text-align: left;padding: 6px; border:1px solid #ddd;" colspan="5">A/C Holder Name :  State Bank Of India</td>
                        <td style="font-size: 15px;padding: 6px; text-align: right;border:1px solid #ddd;">SGST</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;"></td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px;text-align: left;padding: 6px; border:1px solid #ddd;" colspan="5">Bank A/C :  State Bank Of India</td>
                        <td style="font-size: 15px;padding: 6px;text-align: right; border:1px solid #ddd;">Sub Total</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;"></td>
                    </tr>
                    <tr>
                        <td style="font-size: 15px;text-align: left;padding: 6px; border:1px solid #ddd;" colspan="5">Bank IFSC : State Bank Of India</td>
                        <td style="font-size: 15px;padding: 6px;text-align: right; border:1px solid #ddd;">Grand Total</td>
                        <td style="font-size: 15px;padding: 6px; border:1px solid #ddd;"></td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding-left: 6px; border-left:1px solid #000; border-right:1px solid #000; border-bottom:1px solid #000; width:40%;">
            <p style="font-size: 14px; margin-top: 5px;margin-bottom: 5px;">PAN No <spne style="font-size: 14px; margin-left: 10px;">:</spne> </p>
        </td>
        <td style="padding-left: 6px; border-right:1px solid #000; border-bottom:1px solid #000; width:60%;">
            <p style="font-size: 14px; margin-top: 5px;margin-bottom: 5px;"> GST No. <spne style="font-size: 14px; margin-left: 10px;">: </spne></p>
        </td>
    </tr>
    <tr>
        <td style="padding: 10px; border:1px solid #000; width:100%;" colspan="2">
            <p style="font-size: 13px; margin-top: -1px;"><b>Terms and Condition</b></p>
            <p style="font-size: 13px; margin-top: -1px;">
            * Please Accept Purchase Order of above Designing, Advertising, Printing as per instruction given. <br>
            * If Designing, Advertising, Printing is not done as per Purchase Order.Kindly Stop the PO & give Quick Feedback to us.<br>
            * All Disputes, If any arising out of this Order will be subject to exclusive jurisdiction of Rajkot Courts only.* E. & O.E.<br>
            * Send Invoice Along with the Start Date And End Date Photographs with News Paper. Within Due date of TDS before 05th date of every Next month<br>
            </p>
        </td>
        
    </tr>
</table>
</body>
</html>
';

$dompdf->loadHtml($html);

// (Optional) Setup the paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the HTML as PDF
$dompdf->render();

// Output the generated PDF to Browser
$dompdf->stream("Perfoma Invoice", array("Attachment" => 0));