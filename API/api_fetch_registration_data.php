<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include "init.php";

// Handle DataTables server-side processing parameters
$draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$length = isset($_GET['length']) ? intval($_GET['length']) : 100;

// Get total count
$total_sql = "SELECT COUNT(*) as total FROM `fan_club_data`";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_count = $total_row['total'];

// SQL query to fetch gift claims with pagination
$sql = "SELECT `name`, `number`, `imei_no`, `address`, `customer_image`, `invoice_image`, `pin_code`, `model_purchase`, `old_phone_brand`, `gift_detail`, `time` FROM `fan_club_data` LIMIT $length OFFSET $start";

$result = $conn->query($sql);

$gift_claims = [];

if ($result === false) {
    // Query failed
    echo json_encode([
        'status' => 'error',
        'message' => 'Database query failed: ' . $conn->error
    ]);
    $conn->close();
    exit;
}

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Prepare image download links if images exist
       $customer_image_download = !empty($row['customer_image'])
    ? '<a href="./API/download.php?file=' . urlencode(trim($row['customer_image'])) . '" class="btn btn-sm btn-primary">Download</a>'
    : 'No Image';

$invoice_image_download = !empty($row['invoice_image'])
    ? '<a href="./API/download.php?file=' . urlencode(trim($row['invoice_image'])) . '" class="btn btn-sm btn-primary">Download</a>'
    : 'No Image';

        $gift_claims[] = [
            'full_name' => $row['name'],
            'mobile_number' => $row['number'],
            'imei' => $row['imei_no'],
            'address' => $row['address'],
            'pin_code' => $row['pin_code'],
            'model_purchase' => $row['model_purchase'],
            'old_phone' => $row['old_phone_brand'],
            'gift_name' => $row['gift_detail'],
            'time' => $row['time'],
            'customer_image' => $customer_image_download,
            'invoice_image' => $invoice_image_download
        ];
    }
}

// Close connection
$conn->close();

// Return JSON response in DataTables format
echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $total_count,
    'recordsFiltered' => $total_count,
    'data' => $gift_claims
]);
?>