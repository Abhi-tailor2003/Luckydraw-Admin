<?php
header("Content-Type: application/json");
include "init.php";

// Get the IMEI input from request
   $inputImei = $_POST['imei'];
  //$inputImei="866246079853570";

if (empty($inputImei))
{
    echo json_encode(["status" => "error", "message" => "IMEI number is required."]);
    exit;
}

    // Prepare and execute the query
    $sql = "SELECT `model`, `imei_no`, `gift_name`, `verify_status` FROM `fan_club_gift_imei_table` WHERE `imei_no` = ?";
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