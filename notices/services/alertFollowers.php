<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; 
include "../../accessdb/dbtradeflowmw.php"; 


// Check if $businessId is provided
$businessId = isset($_GET['businessId']) ? $_GET['businessId'] : 'No Business ID provided';

if (!isset($businessId)) {
    echo json_encode(['success' => false, 'error' => 'Business ID not provided!']);
    exit;
}

// Fetch business details
$sql = "SELECT * FROM `trd_businessestbl` WHERE ID = '$businessId'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $businessName = $row['businessname'];
    $foundBusinessId = $row['ID'];

    $followerQuery = "SELECT userID FROM `trd_followBusinesstbl` WHERE businessID = '$foundBusinessId'";
    $followerResult = mysqli_query($conn, $followerQuery);

    if ($followerResult && mysqli_num_rows($followerResult) > 0) {
        $followerIds = [];
        while ($follower = mysqli_fetch_assoc($followerResult)) {
            $followerIds[] = $follower['userID'];
        }

        $followerIdsString = implode(',', $followerIds); // Convert array to comma-separated string
        $emailQuery = "SELECT email FROM `users` WHERE ID IN ($followerIdsString)";
        $emailResult = mysqli_query($conn, $emailQuery);

        if ($emailResult && mysqli_num_rows($emailResult) > 0) {
            $mail = new PHPMailer(true);

            try {
                // Configure PHPMailer
                $mail->isSMTP();                                            //Send using SMTP
                $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
                $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                $mail->Username   = 'manyumasichinga66@gmail.com';                     //SMTP username
                $mail->Password   = 'sfdk dtxf kwgw yvlc ';                               //SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                $mail->Port       = 465;

                $mail->setFrom('manyumasichinga66@gmail.com', 'TradeFlow Team');
                $mail->addReplyTo('manyumasichinga66@gmail.com', 'TradeFlow Team');

                // Loop through follower emails and send notifications
                while ($emailRow = mysqli_fetch_assoc($emailResult)) {
                    $email = $emailRow['email'];

                    $mail->clearAddresses(); // Clear addresses from previous iteration
                    $mail->addAddress($email, 'User');
                    $mail->Subject = 'New Product from ' . $businessName;
                    $mail->Body = 'Dear User, ' . $businessName . ' has posted a new product. Check it out here: ' .
                        '<a href="https://localhost/onemarket/">Tradeflow.com</a>';
                    $mail->AltBody = 'Visit TradeFlow to check out the new product posted by ' . $businessName . '.';

                    $mail->send(); // Send email
                }

                echo json_encode(['success' => true, 'message' => 'Notifications sent successfully!']);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => 'Mailer Error: ' . $mail->ErrorInfo]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Post Saved successfully:']);
            echo json_encode(['success' => false, 'error' => 'No emails found for the followers.']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Post Saved successfully:']);
        echo json_encode(['success' => false, 'error' => 'Notification not sent because business has no followers yet!']);
}
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid business ID or business not found.']);
}
?>
