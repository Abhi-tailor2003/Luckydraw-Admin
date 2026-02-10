<?php
// API/fetch_gift_names.php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    // Query to get gift price details
    $query = "SELECT `id`, `gift_name`, `price`, `verification_status` FROM `fan_club_gift_price_details`";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        throw new Exception("Query failed: " . mysqli_error($conn));
    }

    $giftNames = [];
    while ($row = mysqli_fetch_assoc($result)) {
       $giftNames[] = [
            'id' => htmlspecialchars($row['id']),
            'gift_name' => htmlspecialchars($row['gift_name']),
            'gift_price' => htmlspecialchars($row['price']),
            'verification_status' => htmlspecialchars($row['verification_status'])
        ];
    }

    // Return gift names as JSON with data key
    echo json_encode([
        'status' => 'success',
        'data' => $giftNames
    ]);

} catch (Exception $e) {
    // Error handling
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    // Close database connection
    if (isset($conn)) {
        mysqli_close($conn);
    }
}
?>