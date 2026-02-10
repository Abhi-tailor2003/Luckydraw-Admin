<?php
session_start();
header('Content-Type: application/json');
include 'init.php';

    try {
    
        // Prepare the query
        $stmt = $conn->prepare("SELECT * FROM `fan_club_message`");
        $stmt->execute();
    
        // Fetch the data
         $result = $stmt->get_result();
         
       if ($result->num_rows > 0) 
       {
        $data = [];
            while ($row = $result->fetch_assoc()) 
            {
            $data[] = $row;
            }
             echo json_encode($data);
            } 
           else 
           {
           echo json_encode(["message" => "No records found"]);
           }
    
       } 
    catch (PDOException $e) 
    {
        // Handle errors
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
?>