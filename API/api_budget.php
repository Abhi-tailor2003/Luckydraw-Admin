<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

include "init.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Fetch the current budget
    $sql = "SELECT total_budget FROM budget LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode([
            'status' => 'success',
            'data' => [
                'total_budget' => $row['total_budget']
            ]
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'data' => [
                'total_budget' => '0'
            ]
        ]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update the budget
    $total_budget = isset($_POST['total_budget']) ? floatval($_POST['total_budget']) : 0;

    if ($total_budget < 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Budget cannot be negative'
        ]);
        exit;
    }

    // Check if a record exists
    $checkSql = "SELECT id FROM budget LIMIT 1";
    $checkResult = $conn->query($checkSql);

    if ($checkResult && $checkResult->num_rows > 0) {
        // Update existing record
        $updateSql = "UPDATE budget SET total_budget = '$total_budget'";
        if ($conn->query($updateSql) === TRUE) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Budget updated successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update budget'
            ]);
        }
    } else {
        // Insert new record
        $insertSql = "INSERT INTO budget (total_budget) VALUES ('$total_budget')";
        if ($conn->query($insertSql) === TRUE) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Budget saved successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to save budget'
            ]);
        }
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}

$conn->close();
?>
