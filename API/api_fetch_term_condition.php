<?php 
    include 'init.php';
    date_default_timezone_set("Asia/Kolkata");

    header('Content-Type: application/json');
    $response = array();

    if (mysqli_connect_errno()) {
        $response['status'] = false;
        $response['message'] = "Failed to connect to MySQL: " . mysqli_connect_error();
    } else {
        $sql = "SELECT content FROM term_condition ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
             $response['status']  = true;
             $response['message']  = $row['content'];
    } else {
             $response['status']  = true;
             $response['message']  = 'Content Not Inserted yet';
    }

    }
     echo json_encode($response);
    mysqli_close($conn);
?>