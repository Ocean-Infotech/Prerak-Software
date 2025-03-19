<?php

include 'root/config.php';

// fill data
if (isset($_POST['party_name'])) {
    $party_name = $_POST['party_name'];
    $grand_total = 0;
    $debit_amount = 0;
    $array = [];
    $check_data = "SELECT * FROM tbl_cash_voucher_black WHERE party_id = '" . $ai_core->aiGetValue("tbl_clients_black", "id", "party_name", $_POST['party_name']) . "'";
    $result = $ai_db->aiGetQueryObj($check_data);
    $query = "SELECT * FROM tbl_sales_invoice_black WHERE party_name='" . $party_name . "' and status='Pending'";
    $row = $ai_db->aiGetQueryObj($query);
    $index = count($result) - 1;
    if (count($result) > 0) {
        foreach ($row as $r) {
            $grand_total += $r->grand_total;
        }
        foreach ($result as $row) {
            $debit_amount += $row->debit_amount;
        }
        $array[] = array('party_name' => $party_name, 'grand_total' => ($grand_total - $debit_amount));
    } else {
        foreach ($row as $r) {
            $grand_total += $r->grand_total;
        }
        $array[] = array('party_name' => $row[0]->party_name, 'grand_total' => $grand_total);
    }

    echo json_encode($array);
}
