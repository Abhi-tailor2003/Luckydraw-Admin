<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';

try {
    // ✅ Total IMEIs in imei table
    $total_sql = "SELECT COUNT(*) as total FROM fan_club_gift_imei_table";
    $total_result = $conn->query($total_sql);
    $total_row = $total_result->fetch_assoc();
    $total_imeis = (int)$total_row['total'];

    // ✅ Fetch all gifts
    $gifts_sql = "SELECT gift_name FROM fan_club_gift_price_details ORDER BY gift_name";
    $gifts_result = $conn->query($gifts_sql);

    $gift_analysis = [];
    if ($gifts_result && $gifts_result->num_rows > 0) {
        while ($gift_row = $gifts_result->fetch_assoc()) {
            $gift_name = $gift_row['gift_name'];

            // ✅ Series-wise count for this gift
            $series_sql = "
                SELECT 
                    CASE 
                        WHEN model LIKE 'X%' THEN 'X-Series'
                        WHEN model LIKE 'V%' THEN 'V-Series'
                        WHEN model LIKE 'Y%' THEN 'Y-Series'
                        ELSE 'Other'
                    END as series,
                    COUNT(*) as count
                FROM fan_club_gift_imei_table
                WHERE gift_name = ?
                GROUP BY series
            ";
            $stmt = $conn->prepare($series_sql);
            $stmt->bind_param("s", $gift_name);
            $stmt->execute();
            $series_result = $stmt->get_result();

            // Default counts = 0
            $series_counts = [
                "X-Series" => 0,
                "V-Series" => 0,
                "Y-Series" => 0,
                "Other"   => 0
            ];

            while ($row = $series_result->fetch_assoc()) {
                $series_counts[$row['series']] = (int)$row['count'];
            }

            $gift_total_imeis = array_sum($series_counts);
            $percentage = $total_imeis > 0 ? round(($gift_total_imeis / $total_imeis) * 100, 2) : 0;

            $gift_analysis[] = [
                'gift_name' => $gift_name,
                'total_imeis' => $gift_total_imeis,
                'percentage' => $percentage,
                'series_breakdown' => [
                    [ "series" => "X-Series", "count" => $series_counts["X-Series"] ],
                    [ "series" => "V-Series", "count" => $series_counts["V-Series"] ],
                    [ "series" => "Y-Series", "count" => $series_counts["Y-Series"] ],
                    [ "series" => "Other",   "count" => $series_counts["Other"] ]
                ]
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
