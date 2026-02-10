<?php
header('Content-Type: text/plain');

require_once 'init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['file'])) {
        $errors = [];
        $file_name = $_FILES['file']['name'];
        $file_size = $_FILES['file']['size'];
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_extensions = ['jpeg', 'jpg', 'png', 'gif'];

        if (!in_array($file_ext, $allowed_extensions)) {
            echo 'Error: Invalid file type. Only JPEG, PNG, and GIF are allowed.';
            exit;
        }

        if ($file_size > 2 * 1024 * 1024) {
            echo 'Error: File size must be less than 2 MB';
            exit;
        }

        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $new_filename = uniqid() . '.' . $file_ext;
        $destination = $upload_dir . $new_filename;

        if (move_uploaded_file($file_tmp, $destination)) {
            // Check if banner exists, update or insert
            $gift_name = 'banner';
            $gift_image = $upload_dir . $new_filename;
            $gift_category = 2;
            $gift_placement = 99;

            // Check if exists
            $check_stmt = $conn->prepare("SELECT id FROM fan_club_all_gift_data WHERE gift_name = ?");
            $check_stmt->bind_param("s", $gift_name);
            $check_stmt->execute();
            $result = $check_stmt->get_result();

            if ($result->num_rows > 0) {
                // Update
                $update_stmt = $conn->prepare("UPDATE fan_club_all_gift_data SET gift_image = ? WHERE gift_name = ?");
                $update_stmt->bind_param("ss", $gift_image, $gift_name);
                $success = $update_stmt->execute();
                $update_stmt->close();
            } else {
                // Insert
                $insert_stmt = $conn->prepare("INSERT INTO fan_club_all_gift_data (gift_name, gift_image, gift_category, gift_placement) VALUES (?, ?, ?, ?)");
                $insert_stmt->bind_param("ssii", $gift_name, $gift_image, $gift_category, $gift_placement);
                $success = $insert_stmt->execute();
                $insert_stmt->close();
            }

            $check_stmt->close();

            if ($success) {
                echo 'Success: File uploaded as ' . $new_filename . ' and data saved to database.';
            } else {
                echo 'Error: File uploaded but failed to save data to database.';
            }
        } else {
            echo 'Error: Could not move uploaded file.';
        }
    } else {
        echo 'Error: No file uploaded.';
    }
} else {
    echo 'Error: Invalid request method.';
}