<?php
include('init.php');



// SQL query to fetch the required columns
$sql = "SELECT name, number, imei_no, address, customer_image, invoice_image, model_purchase, gift_detail, time FROM fan_club_data";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// Return data as JSON
echo json_encode($data);
?>