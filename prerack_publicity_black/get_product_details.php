<?php
include('root/config.php');

if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    $qry = "SELECT hsn_code, rate FROM tbl_product_details_black WHERE id = ?";
    $stmt = $ai_db->aiPrepare($qry);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    echo json_encode($result);
}