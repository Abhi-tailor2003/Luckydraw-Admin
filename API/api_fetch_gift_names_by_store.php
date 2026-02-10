<?php
// API/fetch_gift_names_by_store.php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    $store_name = isset($_GET['store_name']) ? $_GET['store_name'] : '';

    // Query to get distinct gift names from the new table, filtered by store if provided
    $query = "SELECT DISTINCT gift_name FROM `fan_club_gift_imei_table_store` WHERE gift_name IS NOT NULL AND gift_name != ''";
    $params = [];
    $types = '';

    if (!empty($store_name)) {
        $query .= " AND store_name = ?";
        $params[] = $store_name;
        $types .= 's';
    }

    $query .= " ORDER BY gift_name";

    $stmt = mysqli_prepare($conn, $query);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        throw new Exception("Query failed: " . mysqli_error($conn));
    }

    $giftNames = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $giftNames[] = htmlspecialchars($row['gift_name']);
    }

    // Return gift names as JSON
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
