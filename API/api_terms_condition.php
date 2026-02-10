<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

include "init.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Fetch the current terms and conditions
    $sql = "SELECT content FROM term_condition ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode([
            'status' => 'success',
            'content' => $row['content']
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'content' => ''
        ]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update the terms and conditions
    $input = json_decode(file_get_contents('php://input'), true);
    $content = isset($input['content']) ? $conn->real_escape_string($input['content']) : '';

    if ($content === '') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Content cannot be empty'
        ]);
        exit;
    }

    // Check if a record exists
    $checkSql = "SELECT id FROM term_condition LIMIT 1";
    $checkResult = $conn->query($checkSql);

    if ($checkResult && $checkResult->num_rows > 0) {
        // Update existing record
        $updateSql = "UPDATE term_condition SET content = '$content', updated_at = NOW() WHERE id = (SELECT id FROM (SELECT id FROM term_condition LIMIT 1) as temp)";
        if ($conn->query($updateSql) === TRUE) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Terms and Conditions updated successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update terms and conditions'
            ]);
        }
    } else {
        // Insert new record
        $insertSql = "INSERT INTO term_condition (content, updated_at) VALUES ('$content', NOW())";
        if ($conn->query($insertSql) === TRUE) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Terms and Conditions saved successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to save terms and conditions'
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
