<?php
session_start();
header('Content-Type: application/json');
include 'init.php';

    try 
    {
        // Retrieve the ID to delete
        $id = $_POST['id'] ?? null;
        //$id="30";
    
        if (!$id) 
        {
            echo json_encode(['success' => false, 'message' => 'ID is required.']);
            exit;
        }
        $stmt = $conn->prepare("DELETE FROM user_login WHERE id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
    
        echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
    } 
    catch (PDOException $e)
    {
        echo json_encode(['success' => false, 'message' => 'Error deleting data: ' . $e->getMessage()]);
    }
?>