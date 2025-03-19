<?php
include 'root/config.php';

// Enable error reporting (Only for debugging, remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    try {
        // Check if database connection is working
        if (!$ai_db || !$ai_db->aiGetConnection()) {
            throw new Exception("Database connection failed.");
        }

        // Secure SQL query using prepared statements
        $query = "SELECT hsn_code, sales_price FROM tbl_product_details_black WHERE id = ?";
        $stmt = $ai_db->aiGetConnection()->prepare($query);
        $stmt->execute([$product_id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            echo json_encode([
                'hsn_code' => $row['hsn_code'],
                'sales_price' => $row['sales_price'],
            ]);
        } else {
            echo json_encode(['error' => 'Product not found']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}
