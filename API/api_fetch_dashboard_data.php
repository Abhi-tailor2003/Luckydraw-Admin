<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

include "init.php";
$date= date('Y-m-d');
try {
    // Ensure connection is valid
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // Fetch daily registration with proper date handling
    $daily_query = "SELECT COUNT(*) as daily_count 
                    FROM fan_club_data 
                    WHERE DATE(`time`) = '$date'";
    $daily_result = $conn->query($daily_query);
    if (!$daily_result) {
        throw new Exception($conn->error);
    }
    $daily_data = $daily_result->fetch_assoc();

    // Fetch weekly registration
    $weekly_query = "SELECT COUNT(*) as weekly_count 
                     FROM fan_club_gift_claim 
                      WHERE DATE(`create_at`) = CURRENT_DATE()";
    $weekly_result = $conn->query($weekly_query);
    if (!$weekly_result) {
        throw new Exception($conn->error);
    }
    $weekly_data = $weekly_result->fetch_assoc();

    // Fetch all-time registration
    $monthly_query = "SELECT COUNT(*) as monthly_count 
                      FROM fan_club_data";
    $monthly_result = $conn->query($monthly_query);
    if (!$monthly_result) {
        throw new Exception($conn->error);
    }
    $monthly_data = $monthly_result->fetch_assoc();

    // Fetch total claims
    $claim_query = "SELECT COUNT(*) as total_claims 
                    FROM fan_club_gift_claim";
    $claim_result = $conn->query($claim_query);
    if (!$claim_result) {
        throw new Exception($conn->error);
    }
    $claim_data = $claim_result->fetch_assoc();
    
     // Fetch total budget
    $budget_query = "SELECT total_budget 
                    FROM budget";
    $budget_result = $conn->query($budget_query);
    if (!$budget_result) {
        throw new Exception($conn->error);
    }
    $total_budget = $budget_result->fetch_assoc();
    
    $todayBudget_query="SELECT 
    SUM(p.price * gift_count.total_count) AS total_value
FROM 
    (SELECT gift_name, COUNT(*) AS total_count
     FROM fan_club_gift_imei_table
     GROUP BY gift_name) AS gift_count
JOIN 
    fan_club_gift_price_details AS p
ON 
    gift_count.gift_name = p.gift_name;
";
 $todayBudget_result = $conn->query($todayBudget_query);
    if (! $todayBudget_result) {
        throw new Exception($conn->error);
    }
    $todaybudget_data = $todayBudget_result->fetch_assoc();


    // Prepare response
    $response = [
        "status" => "success",
        "data" => [
            "date" => $date,
            "daily_registration" => (int)$daily_data['daily_count'],
            "weekly_registration" => (int)$weekly_data['weekly_count'],
            "monthly_registration" => (int)$monthly_data['monthly_count'],
            "total_claims" => (int)$claim_data['total_claims'],
           "total_budget" => (int)$total_budget['total_budget'],
           "daily_budget"=>(int)$todaybudget_data['total_value']
        ]
    ];

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$conn->close();
?>