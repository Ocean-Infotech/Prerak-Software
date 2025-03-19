<?php

include 'root/config.php';
error_reporting(E_ALL);


if (isset($_POST['query'])) {
  $party_name = $_POST['query'];
  $query = "SELECT * FROM tbl_clients_black WHERE party_name LIKE '%$party_name%' and party_status='sale'";
  $result = $ai_db->aiGetQueryObj($query);
?>

<?php
  if ($result) {
    foreach ($result as $row) {
  ?>
<a onclick="clickBTN(v='<?php echo $row->party_name; ?>')" role="button"><?php echo $row->party_name; ?></a>
<?php
    }
  } else {
    echo '<p class="list-group-item border-1 alert alert-danger mt-3 text-center">ProductName Not Found</p>';
  }
}
?>

<?php


if (isset($_POST['party_name'])) {
  $party_name = $_POST['party_name'];
  $grand_total = 0;
  $debit_amount = 0;
  $array = [];

  // Fetch party ID based on party name
  $party_id = $ai_core->aiGetValue("tbl_clients_black", "id", "party_name", $_POST['party_name']);

  // Query sales ledger for the party
  $check_data = "SELECT * FROM tbl_sale_lasser_black WHERE party_id = '" . $party_id . "'";
  $result = $ai_db->aiGetQueryObj($check_data);

  // Query pending sales invoices for the party
  $query = "SELECT * FROM tbl_sales_invoice_black WHERE party_name='" . $party_name . "' AND status='Pending'";
  $row = $ai_db->aiGetQueryObj($query);

  $index = count($result) - 1;

  // Debug: Print fetched database results
  echo "<pre>";
  echo "Sales Ledger Data (tbl_sale_lasser_black):\n";
  print_r($result);
  echo "\nSales Invoice Data (tbl_sales_invoice_black):\n";
  print_r($row);
  echo "</pre>";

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

  // Debug: Print final computed array
  echo "<pre>";
  echo "Final Computed Array:\n";
  print_r($array);
  echo "</pre>";

  // Convert to JSON and send response
  echo json_encode($array);

  exit; // Stop execution after debugging
}