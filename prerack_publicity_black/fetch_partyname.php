<?php
include 'root/config.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['com_id'])) {
    $com_id = intval($_POST['com_id']);

    $qry_clients = "SELECT id, party_name FROM tbl_clients_black WHERE com_id = $com_id ORDER BY id ASC";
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
    $qry_party = "SELECT gst_in_no, address, city, mobile_no FROM tbl_clients_black WHERE id = $party_id";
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