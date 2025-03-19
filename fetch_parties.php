<?php
include 'root/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['com_id'])) {
    $com_id = intval($_POST['com_id']);

    $qry_clients = "SELECT * FROM tbl_vendor WHERE com_id ='".$com_id."' AND status='Active' ORDER BY id ASC";
    $result_clients = $ai_db->aiGetQueryObj($qry_clients);

    $parties = [];
    foreach ($result_clients as $row_clients) {
        $parties[] = [
            'id' => $row_clients->id,
            'vendor' => $row_clients->vendor,
        ];
    }
    echo json_encode($parties);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vendor_id'])) {
    $vendor_id = intval($_POST['vendor_id']);

    // Query to fetch party details
    $qry_party = "SELECT * FROM tbl_vendor WHERE id = '".$vendor_id."' AND status='Active'";
    $result_party = $ai_db->aiGetQueryObj($qry_party);

    if ($result_party && count($result_party) > 0) {
        $party_details = $result_party[0];

        // Prepare the response
        $response = [
            'gst_in_no' => $party_details->gst_in_no,
            'address'   => $party_details->address,
            'city'      => $party_details->city,
            'mobile_no' => $party_details->mobile_no,
        ];

        // Send the response as JSON
        echo json_encode($response);
        exit;
    } else {
        echo json_encode([]);
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Query to fetch product details
    $qry_product = "SELECT * FROM tbl_product_details WHERE id = $product_id";
    $result_product = $ai_db->aiGetQueryObj($qry_product);

    if ($result_product && count($result_product) > 0) {
        $row_product = $result_product[0];

        // Prepare the response
        $response = [
            'hsn_code' => $row_product->hsn_code,
            'purchase_price'     => $row_product->purchase_price,
        ];

        // Send the response as JSON
        echo json_encode($response);
    } else {
        echo json_encode([]);
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['com_id'])) {
    $com_id = intval($_POST['com_id']);

    $qry_clients = "SELECT id, party_name FROM tbl_clients WHERE com_id = $com_id ORDER BY id ASC";
    $result_clients = $ai_db->aiGetQueryObj($qry_clients);

    $parties = [];
    foreach ($result_clients as $row_clients) {
        $parties[] = [
            'id' => $row_clients->id,
            'party_name' => $row_clients->party_name,
        ];
    }

    echo json_encode($parties);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['party_id'])) {
    $party_id = intval($_POST['party_id']);

    // Query to fetch party details
    $qry_party = "SELECT gst_in_no, address, city, mobile_no FROM tbl_clients WHERE id = $party_id";
    $result_party = $ai_db->aiGetQueryObj($qry_party);

    if ($result_party && count($result_party) > 0) {
        $party_details = $result_party[0];

        // Prepare the response
        $response = [
            'gst_in_no' => $party_details->gst_in_no,
            'address'   => $party_details->address,
            'city'      => $party_details->city,
            'mobile_no' => $party_details->mobile_no,
        ];

        // Send the response as JSON
        echo json_encode($response);
        exit;
    } else {
        echo json_encode([]);
        exit;
    }
}
