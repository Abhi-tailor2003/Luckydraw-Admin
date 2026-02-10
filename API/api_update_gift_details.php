<?php
// Allow cross-origin requests if needed (adjust as per your requirements)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

// Include the init.php file for database connection
require_once 'init.php';

// Response array
$response = [
    'success' => false,
    'message' => ''
];

try {
    // Get the raw POST data
    $rawData = file_get_contents('php://input');

    // Decode JSON data
    $data = json_decode($rawData, true);

    // Validate required fields
    if (!isset($data['imei']) || !isset($data['gift_name']) || !isset($data['verify_status'])) {
        throw new Exception('Missing required parameters');
    }

    // Sanitize inputs
    $imei = $conn->real_escape_string($data['imei']);
    $giftName = $conn->real_escape_string($data['gift_name']);
    $verifyStatus = $conn->real_escape_string($data['verify_status']);

    // Validate inputs
    if (empty($imei) || empty($giftName) || empty($verifyStatus)) {
        throw new Exception('Invalid input parameters');
    }

    // Prepare SQL update statement
    $updateQuery = "
        UPDATE fan_club_gift_imei_table 
        SET gift_name = '$giftName', 
            verify_status = '$verifyStatus' 
        WHERE imei_no = '$imei'
    ";

    // Execute the update
    if ($conn->query($updateQuery)) {
        // Check if a row was actually updated
        if ($conn->affected_rows > 0) {
            $response['success'] = true;
            $response['message'] = 'Gift details updated successfully';

            // Fetch and return updated record
            $fetchQuery = "SELECT * FROM fan_club_gift_imei_table WHERE imei_no = '$imei'";
            $result = $conn->query($fetchQuery);
            if ($result && $result->num_rows > 0) {
                $response['updatedData'] = $result->fetch_assoc();
            } else {
                $response['updatedData'] = null;
            }
        } else {
            $response['message'] = 'No record found with the given IMEI';
        }
    } else {
        throw new Exception('Failed to update gift details');
    }

} catch (Exception $e) {
    // General error
    $response['message'] = $e->getMessage();
    error_log('Error: ' . $e->getMessage());
} finally {
    // Close connection
    $conn->close();
}

// Send JSON response
echo json_encode($response);
exit();
?>