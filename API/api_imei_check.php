<?php
// Set response headers
session_start();
header("Content-Type: application/json");
include "init.php";

// Get the input IMEI from the request
  $imei_no = $_POST['imei'];
//$imei_no = "1111111111111";

if (!$imei_no) 
{
    echo json_encode(["status" => "error", "message" => "IMEI number is required"]);
    exit();
}

// Prepare and execute the SQL query
$stmt = $conn->prepare("SELECT `imei_no` FROM `fan_club_gift_imei_table` WHERE `imei_no` = ?");
$stmt->bind_param("s", $imei_no);
$stmt->execute();
$result = $stmt->get_result();

// Check if data is found
    if ($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();
        echo json_encode(["status" => "success", "data" => $row, "message" => "IMEI is available in the table"]);
    } 
    else
    {
        echo json_encode(["status" => "error", "message" => "IMEI not available in the table"]);
    }

// Close the connection
$stmt->close();
$conn->close();
?>