<?php
session_start();
header('Content-Type: application/json');
include 'init.php';

   // get parameters
    $message = $_POST['message'];
 //Congratulation. Your gift has been successfully claimed! You will receive a notification with the details on your registered email address within 30 working days.
    //$message;
   
	if(isset($message))
	
	{
            $stmt = $conn->prepare("UPDATE `fan_club_message` SET `claim_form_message`= ?");
            $stmt->bind_param("s", $message);
            
                if ($stmt->execute()) 
                {
                    http_response_code(201);
                    echo json_encode([
                        'status' => 'success', 
                        'message' => 'Messsage update successfully. Reload page to view.'
                    ]);
                 }
                else
                {
                    http_response_code(500);
                    echo json_encode([
                        'status' => 'error', 
                        'message' => 'Message Update Failed !! : ' . $stmt->error
                    ]);
                }
	}
	else 
	{
	    http_response_code(204);
            echo json_encode([
                'status' => 'error', 
                'message' => 'Please Add Message.. '
            ]);
		
	}
	
         	$stmt->close();
	        $check_stmt->close();
        	$conn->close();
?>