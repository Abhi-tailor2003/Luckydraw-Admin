<?php
header('Content-Type: application/json');
include "init.php";

try {
    // Get form data
    $model = $_POST['model'];
    $imei_no = $_POST['imei_no'];
    $gift_name = $_POST['gift_name'];
    $verify_status = $_POST['verify_status'];
    $store_name = $_POST['store_name'] ?? null;
    $zone = $_POST['zone'] ?? null;

    // Validate IMEI number
    if (empty($imei_no)) {
        echo json_encode([
            'success' => false,
            'message' => 'IMEI number is required'
        ]);
        exit;
    }

    // Check if IMEI already exists
    $sql = "SELECT * FROM fan_club_gift_imei_table WHERE imei_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $imei_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'IMEI already exists in database'
        ]);
        exit;
    }

    // Insert new IMEI
    $sql = "INSERT INTO fan_club_gift_imei_table (model, imei_no, gift_name, verify_status, store_name, zone)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $model, $imei_no, $gift_name, $verify_status, $store_name, $zone);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'IMEI added successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to insert IMEI'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred: ' . $e->getMessage()
    ]);
} finally {
    // Clean up
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>