<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pincode = $_POST['pincode'];

    if (!preg_match('/^\d{6}$/', $pincode)) {
        echo json_encode(['success' => false, 'message' => 'Invalid pincode format.']);
        exit;
    }

    // Example API: Replace with your chosen API
    $apiUrl = "https://api.postalpincode.in/pincode/$pincode";

    $response = file_get_contents($apiUrl);

    if ($response === FALSE) {
        echo json_encode(['success' => false, 'message' => 'Failed to fetch location data.']);
        exit;
    }

    $data = json_decode($response, true);

    if ($data[0]['Status'] === "Success") {
        $postOffice = $data[0]['PostOffice'][0];
        echo json_encode([
            'success' => true,
            'city' => $postOffice['District'],
            'state' => $postOffice['State']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Pincode not found.']);
    }
    exit;
}
