<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';

$response = [];
try {
    // Check and reinitialize the database connection if needed
    if (!$conn || $conn->ping() === false) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME); // Replace with your DB constants
        if ($conn->connect_error) {
            throw new Exception("Database reconnection failed: " . $conn->connect_error);
        }
    }

    // Gift name mapping array
    $giftNameMapping = [
    "Cashback Reward Rs 2,00,000/-" => "Cashreward_200000",
    "Cashback Reward Rs 1,50,000/-" => "Cashreward_150000",
    "Cashback Reward Rs 1,00,000/-" => "Cashreward_100000",
    "Cashback Reward Rs 51,000/-"   => "Cashreward_51000",
    "Cashback Reward Rs 31,000/-"   => "Cashreward_31000",
    "Cashback Reward Rs 21,000/-"   => "Cashreward_21000",
    "CashBack Rs 9999/-"            => "Cashback_9999",
    "CashBack Rs 5100/-"            => "Cashback_5100",
    "CashBack Rs 3100/-"            => "Cashback_3100",
    "CashBack Rs 2100/-"            => "Cashback_2100",
    "CashBack Rs 1100/-"            => "Cashback_1100",
    "CashBack Rs 500/-"             => "Cashback_500",
    "CashBack Rs 250/-"             => "Cashback_250",
    "CashBack Rs 100/-"             => "Cashback_100",
    "International Trip"            => "International_Trip",
    "Domestic Trip"                 => "Domestic_Trip",
    "Macbook"                       => "Macbook",
    "43 inch LED TV"                => "LED_TV",
    "Refrigerator"                  => "Refrigerator",
    "Washing Machine"               => "Washing_Machine",
    "Microwave Oven"                => "Microwave",
    "Airfryer"                      => "Airfryer",
    "Toaster"                       => "Toster",
    "Steam Iron"                    => "Steam_Iron",
    "TWS 3e Free"                   => "TWS_FOC",
    "TWS 3e @50% Discount"          => "TWS_50",
    "X200 FE Free"                  => "X200FE_FOC",
    "V60e Free"                     => "V60e_FOC",
    "V50e Free"                     => "V50e_FOC",
    "V60 Free"                      => "V60_FOC",
    "Y400(8+128) Free"              => "Y400_FOC",
    "Y31(4+128) Free"               => "Y31_FOC",
    "Y31 Pro(8+128) Free"           => "Y31Pro_FOC",
    "Amazon Voucher Rs 9999/-"      => "Voucher_9999",
    "Amazon Voucher Rs 5100/-"      => "Voucher_5100",
    "Amazon Voucher Rs 3100/-"      => "Voucher_3100",
    "Amazon Voucher Rs 2100/-"      => "Voucher_2100",
    "Amazon Voucher Rs 1100/-"      => "Voucher_1100",
    "Amazon Voucher Rs 500/-"       => "Voucher_500",
    "Amazon Voucher Rs 250/-"       => "Voucher_250",
    "Amazon Voucher Rs 100/-"       => "Voucher_100",
    "V-Shield  CDP Free"            => "Vshield_100",
    "V-Shield  CDP @50% Discount"   => "Vshield_50",
    "V-Shield  CDP @30% Discount"   => "Vshield_30",
    "Premium Tea Set"               => "Tea_set",
    "Premium Tableware"             => "Tableware",
    "Neck Pillow"                   => "Neck_Pillow",
    "3 in 1 Charger Pin"            => "Charger",
    "Bluetooth Small Speaker"       => "Speaker",
    "3 in 1 Table Lamp"             => "3in1_Lamp",
    "Coffee Mug"                    => "Coffee_Mug",
    "Bluetooth LED Speaker"         => "LED_Speaker",
    "Lunch Box"                     => "Lunch_Box",
    "Insulated kettle"              => "Kettle",
    "BackPack (Stylish Waterproof) Vivo Blue" => "Back_Pack_vivo",
    "Opple Table Lamp"              => "Opple_Lamp",
    "Kamiliant Trourister Trolley Bag" => "Trolley_Bag",
    "Kamiliant Backpack Grey"       => "Kamiliant_Backpack",
    "X200 FE Back Cover"            => "x200FE_Cover"
];

    // Query to get gift details with counts from different tables
    $sql = "
    SELECT
        gpd.gift_name,
        COALESCE(fgi.gift_list_count, 0) AS gift_list_count,
        COALESCE(fcd.registration_count, 0) AS registration_count,
        0 AS claim_count
    FROM
        fan_club_gift_price_details gpd
    LEFT JOIN
        (SELECT gift_name, COUNT(DISTINCT imei_no) AS gift_list_count
         FROM fan_club_gift_imei_table
         GROUP BY gift_name) fgi
        ON gpd.gift_name = fgi.gift_name
    LEFT JOIN
        (SELECT gift_detail, COUNT(DISTINCT id) AS registration_count
         FROM fan_club_data
         GROUP BY gift_detail) fcd
        ON gpd.gift_name = fcd.gift_detail
    GROUP BY
        gpd.gift_name
    ORDER BY
        fgi.gift_list_count DESC;
    ";

    $result = $conn->query($sql);

    // Check for query execution errors
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $gifts = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $shortName = $row['gift_name'];

            // Find the full name from mapping
            $fullName = array_search($shortName, $giftNameMapping);
            if (!$fullName) {
                $fullName = $shortName; // If no mapping found, use short name
            }

            // Count actual claims for this gift using full name
            $countSql = "SELECT COUNT(*) as claim_count FROM fan_club_gift_claim WHERE gift_name = ?";
            $countStmt = $conn->prepare($countSql);
            $countStmt->bind_param("s", $fullName);
            $countStmt->execute();
            $countResult = $countStmt->get_result();
            $countRow = $countResult->fetch_assoc();

            // Add claim count to the row data
            $row['claim_count'] = (int)$countRow['claim_count'];
            $gifts[] = $row;

            $countStmt->close();
        }
    }

    // Successful response
    $response = $gifts;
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
