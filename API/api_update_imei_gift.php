<?php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $id = $input['id'] ?? '';
    $imei_no = $input['imei_no'] ?? '';
    $gift_name = $input['gift_name'] ?? '';
    $verify_status = $input['verify_status'] ?? '';

    if (empty($id) || empty($imei_no) || empty($gift_name)) {
        throw new Exception('ID, IMEI number, and gift name are required');
    }

    // Update the gift and verify status for the specific IMEI in fan_club_gift_imei_table_store
    $query = "UPDATE fan_club_gift_imei_table_store SET gift_name = ?, verify_status = ? WHERE id = ? AND imei_no = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ssis', $gift_name, $verify_status, $id, $imei_no);
    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        throw new Exception("Failed to update gift: " . mysqli_error($conn));
    }

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Gift updated successfully'
        ]);
    } else {
        throw new Exception('No records were updated. Please check the IMEI and ID.');
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        mysqli_close($conn);
    }
}
?>
