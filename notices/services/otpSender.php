<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$useremail = $_POST['email'];
$otp_value = $_POST['otp_value']; 

$mail = new PHPMailer(true);

if(!empty($useremail) && !empty($otp_value)){
    try {
        // Server settings
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = 'manyumasichinga66@gmail.com';          // SMTP username
        $mail->Password   = 'sfdk dtxf kwgw yvlc';                  // SMTP password (store securely!)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // Enable implicit TLS encryption
        $mail->Port       = 465;                                    // TCP port to connect to
    
        // Recipients
        $mail->setFrom('tradeflowbusiness@gmail.com', 'Tradeflow');
        $mail->addAddress($useremail, 'User');                      
        $mail->addReplyTo('tradeflowbusiness@gmail.com', 'Tradeflow Support');
    
        $mail->isHTML(true);                                    
        $mail->Subject = 'Tradeflow Verification OTP';
    
        $mail->Body = 'Dear user,<br><br>
                       Your Tradeflow account OTP is: <strong>' . htmlspecialchars($otp_value) . '</strong><br><br>
                       Use this OTP to complete your verification process.<br><br>
                       Regards,<br>Tradeflow Team';
    
        $mail->AltBody = 'Dear user,
    
                        Your Tradeflow account OTP is: ' . htmlspecialchars($otp_value) . '
    
                        Use this OTP to complete your verification process.
    
                        Regards,
                        Tradeflow Team';
    
        $mail->send();
        echo json_encode(['status' => 'success', 'message' => 'OTP sent to your email']);
    
        exit; 
    
    } catch (Exception $e) {
        error_log('Email error: ' . $mail->ErrorInfo);
    
        echo json_encode(['status' => 'error', 'message' => 'OTP was not sent to destination']);
    
        exit; 
    }
}else{
    echo json_encode(['status' => 'error', 'message' => 'Could not find email or otp value']);
}

?>
