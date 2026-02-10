<?php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $gift_name = $input['gift_name'] ?? '';
    $store_name = $input['store_name'] ?? '';

    if (empty($gift_name) && empty($store_name)) {
        throw new Exception('Either gift name or store name is required');
    }

    // Build query dynamically - exclude IMEIs that are already in fan_club_data table
    $query = "SELECT * FROM fan_club_gift_imei_table_store WHERE imei_no NOT IN (SELECT imei_no FROM fan_club_data WHERE imei_no IS NOT NULL AND imei_no != '')";
    $params = [];
    $types = '';

    if (!empty($gift_name)) {
        $query .= " AND gift_name = ?";
        $params[] = $gift_name;
        $types .= 's';
    }

    if (!empty($store_name)) {
        $query .= " AND store_name = ?";
        $params[] = $store_name;
        $types .= 's';
    }

    $stmt = mysqli_prepare($conn, $query);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        throw new Exception("Query failed: " . mysqli_error($conn));
    }

    $imeiRecords = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $imeiRecords[] = [
            'id' => htmlspecialchars($row['id']),
            'model' => htmlspecialchars($row['model']),
            'imei_no' => htmlspecialchars($row['imei_no']),
            'gift_name' => htmlspecialchars($row['gift_name']),
            'store_name' => htmlspecialchars($row['store_name']),
            'zone' => htmlspecialchars($row['zone']),
            'verify_status' => htmlspecialchars($row['verify_status'])
        ];
    }

    // Return IMEI records as JSON
    echo json_encode([
        'status' => 'success',
        'data' => $imeiRecords
    ]);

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
