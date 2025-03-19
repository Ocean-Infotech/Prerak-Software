<?php
include 'root/config.php';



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


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['companyId']) && isset($_POST['party_type'])) {
    
    $companyId = $_POST['companyId'];
    $party_type = $_POST['party_type'];
    
    if($party_type == 'Sell'){
        $qry_clients = "SELECT id, party_name FROM tbl_clients WHERE com_id = $companyId ORDER BY id ASC";  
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
        
    }else{
        
        $qry_vender = "SELECT id, vendor FROM tbl_vendor WHERE com_id = '".$companyId."' ORDER BY id ASC";
        $result_vender = $ai_db->aiGetQueryObj($qry_vender);
        
        $vender = [];
        
        foreach ($result_vender as $row_vender) {
            $vender[] = [
                'id' => $row_vender->id,
                'party_name' => $row_vender->vendor,
            ];
        }
    
        echo json_encode($vender);
        exit;
    }
    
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
