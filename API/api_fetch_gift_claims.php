<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include "init.php";
// SQL query to fetch gift claims
$sql = "SELECT `Id`, `name`, `number`, `IMEI`, `address`, `email`, `gift_name`, `addhar_number`, `pan_number`, 
       `addhar_front`, `addhar_back`, `pan_image`, `create_at` 
FROM `fan_club_gift_claim` 
WHERE 1 
ORDER BY `Id` DESC;
";

$result = $conn->query($sql);

$gift_claims = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Prepare image download links if images exist
       $addhar_front_download = !empty($row['addhar_front']) 
    ? '<a href="./API/download.php?file=' . urlencode(trim($row['addhar_front'])) . '" class="btn btn-sm btn-primary">Download</a>' 
    : 'No Image';

$addhar_back_download = !empty($row['addhar_back']) 
    ? '<a href="./API/download.php?file=' . urlencode(trim($row['addhar_back'])) . '" class="btn btn-sm btn-primary">Download</a>' 
    : 'No Image';

$pan_image_download = !empty($row['pan_image']) 
    ? '<a href="./API/download.php?file=' . urlencode(trim($row['pan_image'])) . '" class="btn btn-sm btn-primary">Download</a>' 
    : 'No Image';


        $gift_claims[] = [
            'full_name' => $row['name'],
            'mobile_number' => $row['number'],
            'imei' => $row['IMEI'],
            'address' => $row['address'],
            'email' => $row['email'],
            'gift_name' => $row['gift_name'],
            'aadhar_number' => $row['addhar_number'],
            'pan_number' => $row['pan_number'],
            'addhar_front' => $addhar_front_download,
            'addhar_back' => $addhar_back_download,
            'pan_image' => $pan_image_download
        ];
    }
}

// Close connection
$conn->close();

// Return JSON response
echo json_encode([
    'status' => 'success',
    'data' => $gift_claims
]);
?>