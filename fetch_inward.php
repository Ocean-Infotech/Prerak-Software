<?php 
include('root/config.php');


if (isset($_POST['party_name'])) {
    
  $party_name = $_POST['party_name'];
  $party_type = $_POST['party_type'];
  
  $grand_total = 0;
  
  $debit_amount = 0;
  
  $array = [];
  
  if($party_type == "Sell"){
      $check_data = "SELECT * FROM tbl_cash_voucher WHERE party_id = '" . $party_name . "' AND party_type='Sell'";
      $result = $ai_db->aiGetQueryObj($check_data);
      
      $query = "SELECT * FROM tbl_sales_invoice WHERE party_name='" . $party_name . "' AND status='Completed'";
      $row = $ai_db->aiGetQueryObj($query);
  }else {
    $check_data = "SELECT * FROM tbl_cash_voucher WHERE party_id = '" . $party_name . "' AND party_type='Buy'";
    $result = $ai_db->aiGetQueryObj($check_data);
  
    $query = "SELECT * FROM tbl_purchase_invoice WHERE vendor_id='" . $party_name . "' AND status='Completed'";
    $row = $ai_db->aiGetQueryObj($query);
  }
  
  $index = count($result) - 1;
  
  if (count($result) > 0) {
      
    foreach ($row as $r) {
        $grand_total_replace = str_replace('₹', '', $r->grand_total);
        $grand_total += $grand_total_replace;
    }
    
    foreach ($result as $row) {
        $debit_amount_replace = $row->debit_amount;
        $debit_amount += $debit_amount_replace;
    }
    
    $array[] = array('party_name' => $party_name, 'grand_total' => ($grand_total - $debit_amount));
    
  } else {
      
    foreach ($row as $r) {
        $grand_total_replace = str_replace('₹', '', $r->grand_total);
        $grand_total += $grand_total_replace;
    }
    $array[] = array('party_name' => $row[0]->party_name, 'grand_total' => $grand_total);
    
  }

  echo json_encode($array);
}