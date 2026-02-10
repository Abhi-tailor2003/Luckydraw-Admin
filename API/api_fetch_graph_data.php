<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
include "init.php";
include "gift_name_mapping.php";



try {
    // Ensure connection is valid
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // Get period parameter
    $period = isset($_GET['period']) ? $_GET['period'] : 'week';
    $limit = 7; // Default to week
    if ($period === 'today') {
        $limit = 1;
    } elseif ($period === 'month') {
        $limit = 30;
    }

    // Fetch registration data based on period
    $registration_query = "
        SELECT
            DATE(fd.`time`) AS date,
            COUNT(*) AS registration_count,
            SUM(COALESCE(gp.`price`, 0)) AS total_registration_prize
        FROM
            fan_club_data fd
        LEFT JOIN
            fan_club_gift_price_details gp ON fd.`gift_detail` = gp.`gift_name`
        WHERE
            DATE(fd.`time`) >= DATE_SUB(CURDATE(), INTERVAL $limit DAY)
        GROUP BY
            DATE(fd.`time`)
        ORDER BY
            date ASC;
    ";
    $registration_result = $conn->query($registration_query);
    if (!$registration_result) {
        throw new Exception($conn->error);
    }
    $registration_data = [];
    while ($row = $registration_result->fetch_assoc()) {
        $registration_data[] = $row;
    }

    // Fetch claim data with full gift names first
    $claim_query = "
        SELECT
            DATE(fg.`create_at`) AS date,
            fg.`gift_name` AS full_gift_name,
            COUNT(*) AS claim_count
        FROM
            fan_club_gift_claim fg
        WHERE
            DATE(fg.`create_at`) >= DATE_SUB(CURDATE(), INTERVAL $limit DAY)
        GROUP BY
            DATE(fg.`create_at`), fg.`gift_name`
        ORDER BY
            date ASC;
    ";
    $claim_result = $conn->query($claim_query);
    if (!$claim_result) {
        throw new Exception($conn->error);
    }
    $claim_data = [];
    while ($row = $claim_result->fetch_assoc()) {
        // Calculate prize for this gift on this date using normalized name
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['full_gift_name']);
        $claim_count = $row['claim_count'];

        // Get price for this gift
        $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
        $price_result = $conn->query($price_query);
        $total_prize = 0;
        if ($price_result && $price_result->num_rows > 0) {
            $price_row = $price_result->fetch_assoc();
            $total_prize = $price_row['price'] * $claim_count;
        }

        $claim_data[] = [
            'date' => $row['date'],
            'claim_count' => $claim_count,
            'total_claim_prize' => $total_prize
        ];
    }

    // Calculate total registration and claim prizes
    $total_registration_prize_query = "
        SELECT 
            SUM(COALESCE(gp.`price`, 0)) as total_registration_prize
        FROM 
            fan_club_data fd
        LEFT JOIN 
            fan_club_gift_price_details gp ON fd.`gift_detail` = gp.`gift_name`
    ";
    $total_registration_prize_result = $conn->query($total_registration_prize_query);
    $total_registration_prize = $total_registration_prize_result->fetch_assoc()['total_registration_prize'];

    // Fetch all claim data for total calculation
    $total_claim_query = "
        SELECT
            fg.`gift_name` AS full_gift_name,
            COUNT(*) AS claim_count
        FROM
            fan_club_gift_claim fg
        GROUP BY
            fg.`gift_name`
    ";
    $total_claim_result = $conn->query($total_claim_query);
    if (!$total_claim_result) {
        throw new Exception($conn->error);
    }

    // Calculate total claim prize by processing each gift
    $total_claim_prize = 0;
    while ($row = $total_claim_result->fetch_assoc()) {
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['full_gift_name']);
        $claim_count = $row['claim_count'];

        // Get price for this gift
        $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
        $price_result = $conn->query($price_query);
        if ($price_result && $price_result->num_rows > 0) {
            $price_row = $price_result->fetch_assoc();
            $total_claim_prize += ($price_row['price'] * $claim_count);
        }
    }

    // Prepare response
    $response = [
        "status" => "success",
        "data" => [
            "registration_data" => $registration_data,
            "claim_data" => $claim_data,
            "total_registration_prize" => floatval($total_registration_prize),
            "total_claim_prize" => floatval($total_claim_prize)
        ]
    ];
    echo json_encode($response);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
$conn->close();
?>
