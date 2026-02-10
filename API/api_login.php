<?php
session_start();
header('Content-Type: application/json');
include 'init.php';
        
        // // Get POST data
        $username = $conn->real_escape_string($_POST['username']);
        $password = $_POST['password'];
        
        //$username= "BBG06860";
         //$password= "password";
        
        // Prepare SQL to prevent SQL injection
        $stmt = $conn->prepare("SELECT id,name,password,role FROM user_login WHERE user_id = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) 
        {
            $user = $result->fetch_assoc();
            
             //echo $user['id'];
             // echo $user['name'];
                
                // Verify password (use password_verify if using password_hash)
                if ($password == $user['password'])
                {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['role'] = $user['role'];
                    
                    echo json_encode([
                        'success' => true, 
                        'username' => $user['name'],
                        'message' => 'Login successful'
                    ]);
                } 
                else 
                {
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Invalid Password'
                    ]);
                }
         } 
        else
        {
            echo json_encode([
                'success' => false, 
                'message' => 'User not found with this BBG ID'
            ]);
        }

$stmt->close();
$conn->close();