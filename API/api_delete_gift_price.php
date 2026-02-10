<?php
// API/delete_gift_price.php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    // Validate input
    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        throw new Exception("ID is required");
    }

    // Delete query
    $deleteQuery = "DELETE FROM fan_club_gift_price_details WHERE id = ?";
    $stmt = mysqli_prepare($conn, $deleteQuery);

    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Gift price deleted successfully'
        ]);
    } else {
        throw new Exception("Delete failed: " . mysqli_error($conn));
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
