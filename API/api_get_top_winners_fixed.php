<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';
include 'gift_name_mapping.php';

$response = [];
try {
    // Check and reinitialize the database connection if needed
    if (!$conn || $conn->ping() === false) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME); // Replace with your DB constants
        if ($conn->connect_error) {
            throw new Exception("Database reconnection failed: " . $conn->connect_error);
        }
    }

    // Query to get random winners with gift details and prices
    $sql = "
        SELECT
            fc.name AS person_name,
            fc.gift_detail AS gift_name,
            COALESCE(gp.price, 0) AS gift_price,
            gp.price AS gift_price_display
        FROM
            fan_club_data fc
        LEFT JOIN
            fan_club_gift_price_details gp ON fc.gift_detail = gp.gift_name
        WHERE
            fc.gift_detail IS NOT NULL
            AND fc.gift_detail != ''
        ORDER BY
            RAND()
        LIMIT 10
    ";

    $result = $conn->query($sql);

    // Check for query execution errors
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $winners = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
            $gift_price = 0;
            $gift_price_display = '₹0.00';

            // Try to get price with normalized name
            if ($normalized_gift_name !== $row['gift_name']) {
                $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
                $price_result = $conn->query($price_query);
                if ($price_result && $price_result->num_rows > 0) {
                    $price_row = $price_result->fetch_assoc();
                    $gift_price = floatval($price_row['price']);
                    $gift_price_display = '₹' . number_format($price_row['price'], 2);
                }
            } else {
                $gift_price = floatval($row['gift_price']);
                $gift_price_display = '₹' . number_format($row['gift_price_display'], 2);
            }

            $winners[] = [
                'person_name' => $row['person_name'],
                'gift_name' => $row['gift_name'],
                'gift_price' => $gift_price,
                'gift_price_display' => $gift_price_display
            ];
        }
    }

    // Successful response
    $response = $winners;
} catch (Exception $e) {
    // Handle any errors and return error response
    $response = [
        "error" => true,
        "message" => $e->getMessage(),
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
