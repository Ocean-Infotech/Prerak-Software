<?php

include 'root/config.php';


// delete edit recode
if (isset($_POST['delete'])) {
    $product_id = $_POST['delete'];
    $qry_del_pro = "DELETE from  tbl_purchase_quotation_product_black WHERE id=" . $product_id;

    if ($ai_db->aiQuery($qry_del_pro)) {
        echo "success";
    } else {
        echo "failed";
    }
}
