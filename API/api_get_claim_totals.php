<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

include 'init.php';
include 'gift_name_mapping.php';

$response = [];
try {
    // Check and reinitialize the database connection if needed
    if (!$conn || $conn->ping() === false) {
        $conn = new mysqli($server_name, $username, $password, $db_name);
        if ($conn->connect_error) {
            throw new Exception("Database reconnection failed: " . $conn->connect_error);
        }
    }

    // Get total claimed gifts with prices (with gift name mapping)
    $total_claims_query = "
        SELECT
            fg.gift_name,
            COALESCE(gp.price, 0) AS gift_price
        FROM
            fan_club_gift_claim fg
        LEFT JOIN
            fan_club_gift_price_details gp ON fg.gift_name = gp.gift_name
        WHERE
            fg.gift_name IS NOT NULL
            AND fg.gift_name != ''
    ";

    $total_claims_result = $conn->query($total_claims_query);
    if (!$total_claims_result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $total_claims_count = 0;
    $total_claims_value = 0;
    $average_claim_value = 0;

    while ($row = $total_claims_result->fetch_assoc()) {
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

        $total_claims_count++;
        $total_claims_value += $gift_price;
    }

    $average_claim_value = $total_claims_count > 0 ? $total_claims_value / $total_claims_count : 0;

    // Get daily claim totals for last 7 days (with gift name mapping)
    $daily_claims_query = "
        SELECT
            DATE(create_at) as claim_date,
            fg.gift_name,
            COALESCE(gp.price, 0) AS gift_price
        FROM
            fan_club_gift_claim fg
        LEFT JOIN
            fan_club_gift_price_details gp ON fg.gift_name = gp.gift_name
        WHERE
            DATE(create_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        ORDER BY
            claim_date DESC
    ";

    $daily_claims_result = $conn->query($daily_claims_query);
    if (!$daily_claims_result) {
        throw new Exception("Daily claims query failed: " . $conn->error);
    }

    $daily_claims = [];
    $daily_totals = [];
    while ($row = $daily_claims_result->fetch_assoc()) {
        $date = $row['claim_date'];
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
                'count' => 0,
                'value' => 0
            ];
        }

        $daily_totals[$date]['count']++;
        $daily_totals[$date]['value'] += $gift_price;
    }

    // Convert to array format
    foreach ($daily_totals as $date => $data) {
        $daily_claims[] = [
            'date' => $data['date'],
            'count' => intval($data['count']),
            'value' => floatval($data['value']),
            'value_display' => '₹' . number_format($data['value'], 2)
        ];
    }

    // Get top claimed gifts by value (with gift name mapping)
    $top_claimed_gifts_query = "
        SELECT
            fg.gift_name,
            COUNT(*) as claim_count
        FROM
            fan_club_gift_claim fg
        WHERE
            fg.gift_name IS NOT NULL
            AND fg.gift_name != ''
        GROUP BY
            fg.gift_name
        ORDER BY
            claim_count DESC
        LIMIT 10
    ";

    $top_claimed_gifts_result = $conn->query($top_claimed_gifts_query);
    if (!$top_claimed_gifts_result) {
        throw new Exception("Top claimed gifts query failed: " . $conn->error);
    }

    $top_claimed_gifts = [];
    while ($row = $top_claimed_gifts_result->fetch_assoc()) {
        $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
        $gift_price = 0;
        $total_value = 0;

        // Get price for this gift
        $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
        $price_result = $conn->query($price_query);
        if ($price_result && $price_result->num_rows > 0) {
            $gift_price = floatval($price_result->fetch_assoc()['price']);
        }

        $total_value = $gift_price * intval($row['claim_count']);
        $average_value = intval($row['claim_count']) > 0 ? $total_value / intval($row['claim_count']) : 0;

        $top_claimed_gifts[] = [
            'gift_name' => $row['gift_name'],
            'claim_count' => intval($row['claim_count']),
            'total_value' => floatval($total_value),
            'average_value' => floatval($average_value),
            'total_value_display' => '₹' . number_format($total_value, 2),
            'average_value_display' => '₹' . number_format($average_value, 2)
        ];
    }

    // Get monthly claim summary (with gift name mapping)
    $monthly_claims_query = "
        SELECT
            DATE_FORMAT(create_at, '%Y-%m') as month_year,
            fg.gift_name,
            COALESCE(gp.price, 0) AS gift_price
        FROM
            fan_club_gift_claim fg
        LEFT JOIN
            fan_club_gift_price_details gp ON fg.gift_name = gp.gift_name
        WHERE
            fg.gift_name IS NOT NULL
            AND fg.gift_name != ''
        ORDER BY
            month_year DESC
    ";

    $monthly_claims_result = $conn->query($monthly_claims_query);
    if (!$monthly_claims_result) {
        throw new Exception("Monthly claims query failed: " . $conn->error);
    }

    $monthly_claims = [];
    $monthly_totals = [];
    while ($row = $monthly_claims_result->fetch_assoc()) {
        $month_year = $row['month_year'];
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

        if (!isset($monthly_totals[$month_year])) {
            $monthly_totals[$month_year] = [
                'month_year' => $month_year,
                'count' => 0,
                'value' => 0
            ];
        }

        $monthly_totals[$month_year]['count']++;
        $monthly_totals[$month_year]['value'] += $gift_price;
    }

    // Convert to array format and limit to 12 months
    $monthly_count = 0;
    foreach ($monthly_totals as $month_year => $data) {
        if ($monthly_count >= 12) break;
        $monthly_claims[] = [
            'month_year' => $data['month_year'],
            'count' => intval($data['count']),
            'value' => floatval($data['value']),
            'value_display' => '₹' . number_format($data['value'], 2)
        ];
        $monthly_count++;
    }

    // Successful response
    $response = [
        'status' => 'success',
        'data' => [
            'total_claims' => [
                'count' => intval($total_claims_count),
                'value' => floatval($total_claims_value),
                'average_value' => floatval($average_claim_value),
                'value_display' => '₹' . number_format($total_claims_value, 2),
                'average_display' => '₹' . number_format($average_claim_value, 2)
            ],
            'daily_claims' => $daily_claims,
            'top_claimed_gifts' => $top_claimed_gifts,
            'monthly_claims' => $monthly_claims
        ]
    ];

} catch (Exception $e) {
    // Handle any errors and return error response
    $response = [
        'status' => 'error',
        'message' => $e->getMessage(),
    ];
} finally {
    // Close the database connection
    if (isset($conn) && $conn) {
        $conn->close();
    }
}

// Output the JSON response
echo json_encode($response);
?>
