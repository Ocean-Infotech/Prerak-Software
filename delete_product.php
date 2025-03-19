<?php
include 'root/config.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// delete edit recode
if (isset($_POST['id'])) {
    
  $product_id = $_POST['id'];
  
  $qry_del_pro = "DELETE from tbl_purchase_quotation_product WHERE id=" . $product_id;

  if ($ai_db->aiQuery($qry_del_pro)) {
    echo "success";
  } else {
    echo "failed";
  }
}
?>
