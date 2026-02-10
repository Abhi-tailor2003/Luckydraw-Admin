<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include "init.php";

// SQL query to count total registered users
$sql = "SELECT COUNT(*) as total_count FROM `fan_club_data`";

$result = $conn->query($sql);

$total_count = 0;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_count = $row['total_count'];
}

// Close connection
$conn->close();

// Return JSON response
echo json_encode([
    'status' => 'success',
    'total_registered_users' => $total_count
]);
?>
