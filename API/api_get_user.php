<?php
session_start();
header('Content-Type: application/json');
include 'init.php';

try 
{
    // $stmt = $pdo->query("SELECT Id, name, user_id, password, role, zone, create_at FROM user_login");
    // $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // echo json_encode(['success' => true, 
    // 'data' => $data]);
    
    // echo "get data";

    $sql = "SELECT `id`, `name`, `user_id`, `role`, `zone` FROM `user_login`";
        $result = $conn->query($sql);

        if ($result->num_rows > 0)
        {
            $users = [];
            while ($row = $result->fetch_assoc()) 
            {
                // Remove sensitive information
                unset($row['password']);
                $users[] = $row;
            }

            echo json_encode([
                'status' => 'success',
                'count' => count($users),
                'data' => $users]);
        } 
        else
        {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'No users found'
            ]);
        }
    
} 
catch (PDOException $e) 
{
    echo json_encode(['success' => false, 
    'message' => 'Error retrieving data: ' . $e->getMessage()]);
}
?>