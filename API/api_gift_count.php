<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';

$method = $_SERVER['REQUEST_METHOD'];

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
    "TWS 3e 50% Discount"           => "TWS_50",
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
    "V-Shield  CDP 50% Discount"    => "Vshield_50",
    "V-Shield  CDP 30% Discount"    => "Vshield_30",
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

try {
    if ($method === 'GET') {
        // Fetch gift count data with actual claim counts
        $sql = "SELECT * FROM gift_count ORDER BY id DESC";
        $result = $conn->query($sql);

        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }

        $data = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $shortName = $row['gift_name'];

                // Find the full name from mapping
                $fullName = array_search($shortName, $giftNameMapping);
                if (!$fullName) {
                    $fullName = $shortName; // If no mapping found, use short name
                }

                // Count actual claims for this gift
                $countSql = "SELECT COUNT(*) as claim_count FROM fan_club_gift_claim WHERE gift_name = ?";
                $countStmt = $conn->prepare($countSql);
                $countStmt->bind_param("s", $fullName);
                $countStmt->execute();
                $countResult = $countStmt->get_result();
                $countRow = $countResult->fetch_assoc();

                // Count total registered for this gift
                $regSql = "SELECT COUNT(*) as reg_count FROM fan_club_data WHERE gift_detail = ?";
                $regStmt = $conn->prepare($regSql);
                $regStmt->bind_param("s", $shortName);
                $regStmt->execute();
                $regResult = $regStmt->get_result();
                $regRow = $regResult->fetch_assoc();

                // Count total registered for this gift
                $availSql = "SELECT COUNT(*) as avail_count FROM fan_club_gift_imei_table WHERE gift_name = ?";
                $availStmt = $conn->prepare($availSql);
                $availStmt->bind_param("s", $shortName);
                $availStmt->execute();
                $availResult = $availStmt->get_result();
                $availRow = $availResult->fetch_assoc();

                // Add counts to the row data
                $row['gift_claimed'] = (int)$countRow['claim_count'];
                $row['gift_registered'] = (int)$regRow['reg_count'];
                $row['gift_available'] = (int)$availRow['avail_count'];
                $data[] = $row;

                $countStmt->close();
                $regStmt->close();
            }
        }

        echo json_encode(['status' => 'success', 'data' => $data]);

    } elseif ($method === 'POST') {
        // Add new gift count
        $gift_name = $_POST['gift_name'] ?? '';
        $gift_limit = $_POST['gift_limit'] ?? '';

        if (empty($gift_name) || $gift_limit === '') {
            throw new Exception('Gift name and gift limit are required');
        }

        // Check if gift_name already exists
        $check_sql = "SELECT id FROM gift_count WHERE gift_name = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $gift_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception('Gift name already exists');
        }

        // Insert new record
        $insert_sql = "INSERT INTO gift_count (gift_name, gift_limit) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("si", $gift_name, $gift_limit);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Gift count added successfully']);
        } else {
            throw new Exception('Failed to add gift count');
        }

    } elseif ($method === 'PUT') {
        // Update gift count record
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? '';
        $gift_limit = $input['gift_limit'] ?? '';

        if (empty($id) || $gift_limit === '') {
            throw new Exception('ID and gift limit are required for update');
        }

        // Check if record exists
        $check_sql = "SELECT id FROM gift_count WHERE id = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception('Gift count record not found');
        }

        // Update record
        $update_sql = "UPDATE gift_count SET gift_limit = ? WHERE id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ii", $gift_limit, $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Gift count updated successfully']);
        } else {
            throw new Exception('Failed to update gift count');
        }

    } elseif ($method === 'DELETE') {
        // Delete gift count record
        $id = $_GET['id'] ?? $_POST['id'] ?? '';

        if (empty($id)) {
            throw new Exception('ID is required for deletion');
        }

        // Check if record exists
        $check_sql = "SELECT id FROM gift_count WHERE id = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception('Gift count record not found');
        }

        // Delete record
        $delete_sql = "DELETE FROM gift_count WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Gift count deleted successfully']);
        } else {
            throw new Exception('Failed to delete gift count');
        }

    } else {
        throw new Exception('Invalid request method');
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    if (isset($conn) && $conn) {
        $conn->close();
    }
}
?>
