<?php 
    include 'init.php';
    date_default_timezone_set("Asia/Kolkata");

    header('Content-Type: application/json');
    $response = array();

    if (mysqli_connect_errno()) {
        $response['status'] = false;
        $response['message'] = "Failed to connect to MySQL: " . mysqli_connect_error();
    } else {
        // Read JSON input
        $json = json_decode(file_get_contents('php://input'), true);

        // Extract and sanitize fields
        $registrationNo = isset($json["registration_no"]) ? mysqli_real_escape_string($conn, $json["registration_no"]) : '';
        $name           = isset($json["name"]) ? mysqli_real_escape_string($conn, $json["name"]) : '';
        $mobile           = isset($json["mobile"]) ? mysqli_real_escape_string($conn, $json["mobile"]) : '';
        $type           = isset($json["type"]) ? mysqli_real_escape_string($conn, $json["type"]) : '';
        $remark         = isset($json["remark"]) ? mysqli_real_escape_string($conn, $json["remark"]) : '';

        // Validate required fields
        if (!empty($registrationNo) && !empty($name) && !empty($type) && !empty($mobile) && !empty($remark)) {
            
            $insertQuery = "INSERT INTO customer_feedback (registration_no, name, mobile, type, remark) VALUES (?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $insertQuery);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssss", $registrationNo, $name, $mobile, $type, $remark);

                if (mysqli_stmt_execute($stmt)) {
                    $response['status'] = true;
                    $response['message'] = "Customer feedback stored successfully.";
                } else {
                    $response['status'] = false;
                    $response['message'] = "Insert failed: " . mysqli_error($conn);
                }

                mysqli_stmt_close($stmt);
            } else {
                $response['status'] = false;
                $response['message'] = "Prepare statement failed: " . mysqli_error($conn);
            }

        } else {
            $response['status'] = false;
            $response['message'] = "All fields are required.";
        }
    }

    // Output JSON response
    echo json_encode($response);
?>