<?php
// API/edit_gift_price.php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    // Validate input
    $id = $_POST['id'] ?? '';
    $giftName = $_POST['gift_name'] ?? '';
    $giftPrice = $_POST['gift_price'] ?? '';
    $verifyStatus = $_POST['verify_status'] ?? '';

    if (empty($id) || empty($giftName) || empty($giftPrice) || empty($verifyStatus)) {
        throw new Exception("All fields are required");
    }

    // Update query
    $updateQuery = "UPDATE fan_club_gift_price_details SET gift_name = ?, price = ?, verification_status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);

    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "sdsi", $giftName, $giftPrice, $verifyStatus, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Gift price updated successfully'
        ]);
    } else {
        throw new Exception("Update failed: " . mysqli_error($conn));
    }

    mysqli_stmt_close($stmt);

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
