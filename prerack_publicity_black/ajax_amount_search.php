<?php

include 'root/config.php';

if (!empty($_REQUEST['from_date']) && !empty($_REQUEST['to_date'])) {

    $from_date = $_REQUEST['from_date'];
    $to_date = $_REQUEST['to_date'];

    // Validate and format dates
    $from_date_formatted = date("Y-m-d", strtotime($from_date));
    $to_date_formatted = date("Y-m-d", strtotime($to_date));

    // Initialize data array
    $data = [0, "", "", 0, 0, 0];

    // Query to fetch sales invoices within the date range
    $query_party = "SELECT * FROM tbl_sales_invoice_black 
                    WHERE DATE(`date`) >= '$from_date_formatted' 
                    AND DATE(`date`) <= '$to_date_formatted'";
                    
    $rows_party = $ai_db->aiGetQueryObj($query_party);

    // Process data
    foreach ($rows_party as $mcrow) {
        $data[0] += (float)$mcrow->grand_total; // Total amount
        $data[4] += (float)$mcrow->sgst; // SGST
        $data[5] += (float)$mcrow->cgst; // CGST

        if ($mcrow->status == "Completed") {
            $data[3] += (float)$mcrow->grand_total; // Completed sales total
        }
    }

    // Assign date values (once, outside the loop)
    $data[1] = date("d-m-Y", strtotime($from_date));
    $data[2] = date("d-m-Y", strtotime($to_date));

    // Debugging output (optional)
    // print_r($data);
    // die;

    // Return JSON response
    echo json_encode($data);
}

if (!empty($_REQUEST['from_date_pur']) && !empty($_REQUEST['to_date_pur'])) {
    // echo "hiiiii"; die;
    $from_date_pur = $_REQUEST['from_date_pur'];
    $to_date_pur = $_REQUEST['to_date_pur'];

    // Validate and format dates
    $from_date_formatted = date("Y-m-d", strtotime($from_date_pur));
    $to_date_formatted = date("Y-m-d", strtotime($to_date_pur));

    // Initialize data array
    $data = [0, "", "", 0, 0, 0];

    $query_party = "SELECT * FROM tbl_purchase_invoice_black 
                    WHERE DATE(`bill_date`) >= '$from_date_formatted' 
                    AND DATE(`bill_date`) <= '$to_date_formatted'";
// echo $query_party; die;
    $rows_party = $ai_db->aiGetQueryObj($query_party);
    // print_r($rows_party); die;
    // Process data
    foreach ($rows_party as $mcrow) {
        // print_r($mcrow);
        $data[0] += (float)$mcrow->grand_total; // Total amount
        $data[4] += (float)$mcrow->sgst; // SGST
        $data[5] += (float)$mcrow->cgst; // CGST

        if ($mcrow->status == "Completed") {
            $data[3] += (float)$mcrow->grand_total; // Completed purchase total
        }
    }
    // die;

    // Assign date values (once, outside the loop)
    $data[1] = date("d-m-Y", strtotime($from_date_pur));
    $data[2] = date("d-m-Y", strtotime($to_date_pur));
// print_r($data); die;
    // Return JSON response
    echo json_encode($data);
} 