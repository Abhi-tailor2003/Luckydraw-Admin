<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include "init.php";

// SQL query to fetch customer feedback
$sql = "SELECT id, mobile, name, type, remark, created_at FROM customer_feedback ORDER BY created_at DESC";

$result = $conn->query($sql);

$feedbacks = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $feedbacks[] = [
            'id' => $row['id'],
            'mobile' => $row['mobile'],
            'name' => $row['name'],
            'type' => $row['type'],
            'remark' => $row['remark'],
            'created_at' => $row['created_at']
        ];
    }
}

// Close connection
$conn->close();

// Return JSON response
echo json_encode([
    'status' => 'success',
    'data' => $feedbacks
]);
?>
