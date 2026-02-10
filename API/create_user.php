<?php
session_start();
header('Content-Type: application/json');
include 'init.php';

// Get parameters
$name = $_POST['fname'];
$password = $_POST['password'];
$username = $_POST['username'];
$permission = $_POST['permission'];
$zone = "ZONE";

if (isset($name, $password, $username, $permission, $zone)) {
    // Check if username already exists
    $check_stmt = $conn->prepare("SELECT user_id FROM user_login WHERE user_id = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode([
            'status' => 'error',
            'message' => 'Username already exists'
        ]);
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO user_login (name, user_id, password, role, zone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $username, $password, $permission, $zone);

        if ($stmt->execute()) {
            http_response_code(201); // Created
            echo json_encode([
                'status' => 'success',
                'message' => 'User registered successfully'
            ]);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode([
                'status' => 'error',
                'message' => 'Registration failed: ' . $stmt->error
            ]);
        }

        $stmt->close();
    }

    $check_stmt->close();
} else {
    http_response_code(400); // Bad Request
    echo json_encode([
        'status' => 'error',
        'message' => 'All fields are required'
    ]);
}

$conn->close();
?>
