<?php
// Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$useremail = $_GET['e'];

// Load Composer's autoloader
require 'vendor/autoload.php';

// Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'manyumasichinga66@gmail.com';           // SMTP username
    $mail->Password   = 'sfdk dtxf kwgw yvlc';                  // SMTP password (Note: You should store this securely)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // Enable implicit TLS encryption
    $mail->Port       = 465;                                    // TCP port to connect to

    // Recipients
    $mail->setFrom('tradeflowbusiness@gmail.com', 'Tradeflow');
    $mail->addAddress($useremail, 'user');   // Add a recipient
    $mail->addReplyTo('tradeflowbusiness@gmail.com', 'Tradeflow Support');

    // Attachments (if any)
    // $mail->addAttachment('public/images/testing.png', "testing testing");

    // Content
    $mail->isHTML(true);                                        // Set email format to HTML
    $mail->Subject = 'Verification Tradeflow Login';

    // HTML body with a login link
    $mail->Body = 'Dear user,<br><br>
                   Login to your Tradeflow Account by clicking the following link:<br>
                   <a href="http://localhost/onemarket/explore/browse">Login to your account</a><br><br>
                   If you did not request this, please ignore this email.<br><br>
                   Regards,<br>Tradeflow Team';

    // Plain text body for non-HTML email clients
    $mail->AltBody = 'Dear user,

                    Login to your Tradeflow Account by clicking the following link:
                    http://localhost/onemarket/explore/

                    If you did not request this, please ignore this email.

                    Regards,
                    Tradeflow Team';

    // Send the email
    $mail->send();

    // Redirect to success page
    header('Location: msg/email-verification.html');
    exit; // Make sure to exit after redirect

} catch (Exception $e) {
    // Redirect to error page
    header('Location: msg/email-error.html');
    exit; // Make sure to exit after redirect
}
?>
