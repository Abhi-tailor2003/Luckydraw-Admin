<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';

try {
    // Get all gift names from fan_club_gift_price_details
    $gifts_sql = "SELECT gift_name FROM fan_club_gift_price_details ORDER BY gift_name";
    $gifts_result = $conn->query($gifts_sql);

    if (!$gifts_result) {
        throw new Exception("Failed to fetch gifts: " . $conn->error);
    }

    // Calculate total IMEIs once
    $total_imei_sql = "SELECT COUNT(*) as count FROM fan_club_gift_imei_table";
    $total_imei_result = $conn->query($total_imei_sql);
    $total_imei_row = $total_imei_result->fetch_assoc();
    $total_imeis = (int)$total_imei_row['count'];

    $gift_analysis = [];

    if ($gifts_result->num_rows > 0) {
        while ($gift_row = $gifts_result->fetch_assoc()) {
            $gift_name = $gift_row['gift_name'];

            // Count IMEI registrations for this gift from fan_club_gift_imei_table
            $count_imei_sql = "SELECT COUNT(*) as count FROM fan_club_gift_imei_table WHERE gift_name = ?";
            $stmt1 = $conn->prepare($count_imei_sql);
            $stmt1->bind_param("s", $gift_name);
            $stmt1->execute();
            $count_imei_result = $stmt1->get_result();
            $count_imei_row = $count_imei_result->fetch_assoc();
            $imei_from_imei_table = (int)$count_imei_row['count'];

            // Count IMEI registrations for this gift from fan_club_data
            $count_data_sql = "SELECT COUNT(*) as count FROM fan_club_data WHERE gift_detail = ?";
            $stmt2 = $conn->prepare($count_data_sql);
            $stmt2->bind_param("s", $gift_name);
            $stmt2->execute();
            $count_data_result = $stmt2->get_result();
            $count_data_row = $count_data_result->fetch_assoc();
            $imei_from_data = (int)$count_data_row['count'];

            // Total IMEI count for this gift
            $imei_count = $imei_from_imei_table - $imei_from_data;

            // Calculate percentage of IMEI count from total IMEIs
            $percentage = $total_imeis > 0 ? round(($imei_count / $total_imeis) * 100, 2) : 0;

            $gift_analysis[] = [
                'gift_name' => $gift_name,
                'imei_count' => $imei_count,
                'imei_from_imei_table' => $imei_from_imei_table,
                'imei_from_data' => $imei_from_data,
                'percentage' => $percentage,
                'status' => $imei_count > 0 ? 'Has IMEIs' : 'No IMEIs'
            ];
        }
    }

    echo json_encode([
        'status' => 'success',
        'total_imeis' => $total_imeis,
        'data' => $gift_analysis
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn) && $conn) {
        $conn->close();
    }
}
?>
