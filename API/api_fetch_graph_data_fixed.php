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

    // Fetch registration data for last 7 days
    $registration_query = "
        SELECT
            DATE(fd.`time`) AS date,
            COUNT(*) AS registration_count,
            fd.`gift_detail` AS gift_name,
            COALESCE(gp.`price`, 0) AS gift_price
        FROM
            fan_club_data fd
        LEFT JOIN
            fan_club_gift_price_details gp ON fd.`gift_detail` = gp.`gift_name`
        WHERE
            DATE(fd.`time`) IN (
                SELECT date
                FROM (
                    SELECT DISTINCT DATE(`time`) AS date
                    FROM fan_club_data
                    ORDER BY DATE(`time`) DESC
                    LIMIT 6
                ) AS subquery
            )
        ORDER BY
            date ASC;
    ";
    $registration_result = $conn->query($registration_query);
    if (!$registration_result) {
        throw new Exception($conn->error);
    }

    // Process registration data with proper gift name mapping
    $registration_data = [];
    $daily_totals = [];
    while ($row = $registration_result->fetch_assoc()) {
        $date = $row['date'];
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
        $gift_price = 0;

        // Try to get price with normalized name
        if ($normalized_gift_name !== $row['gift_name']) {
            $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
            $price_result = $conn->query($price_query);
            if ($price_result && $price_result->num_rows > 0) {
                $gift_price = floatval($price_result->fetch_assoc()['price']);
            }
        } else {
            $gift_price = floatval($row['gift_price']);
        }

        if (!isset($daily_totals[$date])) {
            $daily_totals[$date] = [
                'date' => $date,
                'registration_count' => 0,
                'total_registration_prize' => 0
            ];
        }

        $daily_totals[$date]['registration_count']++;
        $daily_totals[$date]['total_registration_prize'] += $gift_price;
    }

    // Convert to array format
    foreach ($daily_totals as $date => $data) {
        $registration_data[] = $data;
    }

    // Fetch claim data
    $claim_query = "
        SELECT
            DATE(fg.`create_at`) AS date,
            COUNT(*) AS claim_count,
            fg.`gift_name` AS gift_name,
            COALESCE(gp.`price`, 0) AS gift_price
        FROM
            fan_club_gift_claim fg
        LEFT JOIN
            fan_club_gift_price_details gp ON fg.`gift_name` = gp.`gift_name`
        WHERE
            DATE(fg.`create_at`) IN (
                SELECT date
                FROM (
                    SELECT DISTINCT DATE(`create_at`) AS date
                    FROM fan_club_gift_claim
                    ORDER BY DATE(`create_at`) DESC
                    LIMIT 6
                ) AS subquery
            )
        ORDER BY
            date ASC;
    ";
    $claim_result = $conn->query($claim_query);
    if (!$claim_result) {
        throw new Exception($conn->error);
    }

    // Process claim data with proper gift name mapping
    $claim_data = [];
    $daily_claim_totals = [];
    while ($row = $claim_result->fetch_assoc()) {
        $date = $row['date'];
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
        $gift_price = 0;

        // Try to get price with normalized name
        if ($normalized_gift_name !== $row['gift_name']) {
            $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
            $price_result = $conn->query($price_query);
            if ($price_result && $price_result->num_rows > 0) {
                $gift_price = floatval($price_result->fetch_assoc()['price']);
            }
        } else {
            $gift_price = floatval($row['gift_price']);
        }

        if (!isset($daily_claim_totals[$date])) {
            $daily_claim_totals[$date] = [
                'date' => $date,
                'claim_count' => 0,
                'total_claim_prize' => 0
            ];
        }

        $daily_claim_totals[$date]['claim_count']++;
        $daily_claim_totals[$date]['total_claim_prize'] += $gift_price;
    }

    // Convert to array format
    foreach ($daily_claim_totals as $date => $data) {
        $claim_data[] = $data;
    }

    // Calculate total registration and claim prizes
    $total_registration_prize_query = "
        SELECT
            fd.`gift_detail` AS gift_name,
            COALESCE(gp.`price`, 0) AS gift_price
        FROM
            fan_club_data fd
        LEFT JOIN
            fan_club_gift_price_details gp ON fd.`gift_detail` = gp.`gift_name`
    ";
    $total_registration_prize_result = $conn->query($total_registration_prize_query);
    $total_registration_prize = 0;
    while ($row = $total_registration_prize_result->fetch_assoc()) {
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
        $gift_price = 0;

        // Try to get price with normalized name
        if ($normalized_gift_name !== $row['gift_name']) {
            $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
            $price_result = $conn->query($price_query);
            if ($price_result && $price_result->num_rows > 0) {
                $gift_price = floatval($price_result->fetch_assoc()['price']);
            }
        } else {
            $gift_price = floatval($row['gift_price']);
        }

        $total_registration_prize += $gift_price;
    }

    $total_claim_prize_query = "
        SELECT
            fg.`gift_name` AS gift_name,
            COALESCE(gp.`price`, 0) AS gift_price
        FROM
            fan_club_gift_claim fg
        LEFT JOIN
            fan_club_gift_price_details gp ON fg.`gift_name` = gp.`gift_name`
    ";
    $total_claim_prize_result = $conn->query($total_claim_prize_query);
    $total_claim_prize = 0;
    while ($row = $total_claim_prize_result->fetch_assoc()) {
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
        $gift_price = 0;

        // Try to get price with normalized name
        if ($normalized_gift_name !== $row['gift_name']) {
            $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
            $price_result = $conn->query($price_query);
            if ($price_result && $price_result->num_rows > 0) {
                $gift_price = floatval($price_result->fetch_assoc()['price']);
            }
        } else {
            $gift_price = floatval($row['gift_price']);
        }

        $total_claim_prize += $gift_price;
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
