<?php
// API/submit_gift_prices.php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    // Validate input
    $giftNames = $_POST['gift_name'] ?? [];
    $giftPrices = $_POST['gift_price'] ?? [];
    $verifyStatuses = $_POST['verify_status'] ?? [];

    // Validation checks
    if (empty($giftNames) || count($giftNames) === 0) {
        throw new Exception("No gift names provided");
    }

    if (count($giftNames) !== count($giftPrices) || count($giftNames) !== count($verifyStatuses)) {
        throw new Exception("Mismatched input data");
    }

    // Prepare batch update
    $updateQuery = "INSERT INTO fan_club_gift_price_details (price, verification_status, gift_name)
VALUES (?, ?, ?);
";
    $stmt = mysqli_prepare($conn, $updateQuery);

    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . mysqli_error($conn));
    }

    // Track successful updates
    $successCount = 0;

    // Bind parameters and execute for each gift
    for ($i = 0; $i < count($giftNames); $i++) {
        $giftName = $giftNames[$i];
        $giftPrice = floatval($giftPrices[$i]);
        $verifyStatus = $verifyStatuses[$i];

        // Validate individual entries
        if (empty($giftName) || empty($giftPrice) || empty($verifyStatus)) {
            continue; // Skip invalid entries
        }

        mysqli_stmt_bind_param($stmt, "dss", $giftPrice, $verifyStatus, $giftName);
        
        if (mysqli_stmt_execute($stmt)) {
            $successCount++;
        }
    }

    // Close statement
    mysqli_stmt_close($stmt);

    // Return success response
    echo json_encode([
        'status' => 'success',
        'message' => "Updated $successCount gift entries successfully"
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