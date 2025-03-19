<?php
include 'root/config.php';


if (isset($_POST['product'])) {
    $product = $_POST['product'];
    $query = "SELECT * FROM tbl_product_details_black WHERE product_name='" . $product . "'";
    $result = $ai_db->aiGetQueryObj($query);

    if ($result) {
        foreach ($result as $row) {

            $data[0] = $row->hsn_code;
            $data[1] = $row->sales_price;
            $data[2] = $product;
        }

        echo json_encode($data);
    }
}