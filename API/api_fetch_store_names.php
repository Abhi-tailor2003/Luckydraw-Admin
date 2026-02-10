<?php
header('Content-Type: application/json');

// Database connection
require_once 'init.php';

try {
    // Query to get distinct store names, excluding empty/null values
    $query = "SELECT DISTINCT store_name FROM `fan_club_gift_imei_table_store` WHERE store_name IS NOT NULL AND store_name != '' ORDER BY store_name";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        throw new Exception("Query failed: " . mysqli_error($conn));
    }

    $storeNames = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $storeNames[] = htmlspecialchars($row['store_name']);
    }

    // Return store names as JSON
    echo json_encode([
        'status' => 'success',
        'data' => $storeNames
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
