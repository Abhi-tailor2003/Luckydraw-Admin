<?php

require 'smtp/PHPMailerAutoload.php'; // Correct path to PHPMailerAutoload

$recipientName ="vinay";
$recipientEmail ="vinaysaini577@gmail.com";
$otp="123466";


    $name = "Vivo Rajasthan"; 
    $email = "support.luckydraw@vivorajasthan.com"; 
    $message = "Thank you for participating in the Vivo Winter Delight Lucky Draw! To verify your email and claim your gift, please use the One-Time Password (OTP) below:\n\n" .
               "Your OTP: $otp\n\n" .
               "This OTP is valid for the next 10 minutes. Please enter it in the verification section to confirm your email address and proceed with claiming your reward.\n\n" .
               "If you did not request this, please ignore this email. For any assistance, feel free to reach out to our support team at support.luckydraw@vivorajasthan.com.\n\n" .
               "Congratulations, and thank you for being a valued Vivo customer!\n\n" .
               "T&C: All rights are reserved to Bubugao Communication Pvt. Ltd.\n\n ".
               "Best regards,\nBCPL (vivo Rajasthan)";

    // PHPMailer object
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host ="smtp.qiye.aliyun.com"; "localhost";
        $mail->SMTPAuth = false;
        $mail->Username = $email; // Your Gmail account
        $mail->Password = "PSSLuckydraw@123"; // Gmail App Password
        $mail->SMTPSecure = false; // Enable TLS encryption
        $mail->Port = 465;  // TCP port to connect to
        
        
        // Recipients
        $mail->setFrom($email, $name);
        $mail->addAddress($recipientEmail); // Send to the desired email address
        // Content
        $mail->isHTML(false); // Set email format to plain text
        $mail->Subject = ' Vivo Winter Delight Lucky Draw - Verify Your Email to Claim Your Gift!';
        $mail->Body    = "Dear {$recipientName},\n\n" . $message; // Send the OTP in the email body
        
         
        // Send the email
        $mail->send();

        return true;

    }
    catch (Exception $e) 
    {
        echo "Mailer Error: {$mail->ErrorInfo}";
        return 0;
    }
?>
