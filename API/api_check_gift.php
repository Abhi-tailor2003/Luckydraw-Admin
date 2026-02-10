<?php
header("Content-Type: application/json");
include "init.php";

$inputImei = $_POST['imei'];
$giftType = isset($_POST['gift_type']) ? $_POST['gift_type'] : 'diwali';

if (empty($inputImei))
{
    echo json_encode(["status" => "error", "message" => "IMEI number is required."]);
    exit;
}

if ($giftType === 'navratri') {
    $tableName = "fan_club_data_navratri";
} else {
    $tableName = "fan_club_data";
}

// Prepare and execute the query
$sql = "SELECT `name`, `number`, `imei_no`, `gift_detail`, `verify_status` FROM `$tableName` WHERE `imei_no` = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $inputImei);
$stmt->execute();
$result = $stmt->get_result();

// Fetch data
if ($result->num_rows > 0) {
    $data = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(["success" => "true", "data" => $data]);
} 
else 
{
    echo json_encode(["success" => "false", "message" => "Gift Not claimed on this IMEI."]);
}

// Close the connection
$stmt->close();
$conn->close();
?>