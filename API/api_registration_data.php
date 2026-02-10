// <?php
// session_start();
// header('Content-Type: application/json');
// include 'init.php';

// try 
// {
    
//     $sql = "SELECT `token_no`, `name`, `number`, `imei_no`, `address`, `customer_image`, `invoice_image`,`pin_code`, `model_purchase`, `gift_detail`, `time` FROM `fan_club_data`";
//     $result = $conn->query($sql);
//       $data = array();
        
//         // Check if the query returns results
//         if ($result->num_rows > 0) 
//         {
//             // Fetch all rows and store in an array
//             while($row = $result->fetch_assoc())
//             {
//                 $data[] = $row;
//             }
            
//         //      echo json_encode([
//         //         'status' => 'success',
//         //         'count' => count($data),
//         //         'data' => $data]);
//         // 
//         } 
//         else 
//         {
//             // If no records found
//             $data = array("message" => "No data found");
//         }
        
//         echo json_encode($data);
            
// } 
// catch (PDOException $e) 
// {
//     echo json_encode(['success' => false, 
//     'message' => 'Error retrieving data: ' . $e->getMessage()]);
// }
// ?>

<?php
include "init.php";

// Pagination parameters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Fetch total count
$total_count_query = "SELECT COUNT(*) as total FROM fan_club_data";
$total_count_result = $conn->query($total_count_query);
$total_count = $total_count_result->fetch_assoc()['total'];

// Calculate total pages
$total_pages = ceil($total_count / $limit);

// Fetch data with pagination
$query = "SELECT token_no, name, number, imei_no, address, customer_image, 
                 invoice_image, pin_code, model_purchase, gift_detail, 
                 gift_image, verify_status 
          FROM fan_club_data 
          LIMIT $limit OFFSET $offset";

$result = $conn->query($query);

$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

// Prepare response
$response = [
    'status' => 'success',
    'total_records' => $total_count,
    'total_pages' => $total_pages,
    'current_page' => $page,
    'data' => $data
];

echo json_encode($response);

$conn->close();
?>