<?php
include "../DBaccess/DBusers.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();

$response = array('success' => false, 'message' => 'An error occurred.', 'followerCount' => 0);

$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$profileId = isset($_POST['id']) ? intval($_POST['id']) : 0;

error_log("Profile ID: " . htmlspecialchars($profileId));
error_log("User ID: " . htmlspecialchars($userId));

if ($userId && $profileId) {
    // Prepare SQL query to check if the user is following the profile
    $sql = "SELECT * FROM follows WHERE userID = $userId AND BID = $profileId";
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        $response['message'] = 'Error executing SELECT query: ' . mysqli_error($conn);
        echo json_encode($response);
        exit(); 
    }

    $isFollowing = mysqli_num_rows($result) > 0;

    if ($isFollowing) {

        $query = "DELETE FROM follows WHERE userID = $userId AND BID = $profileId";
        if (mysqli_query($conn, $query)) {
            $response['success'] = true;
            $response['message'] = 'Unfollowed successfully';
        } else {
            $response['message'] = 'Error executing DELETE query: ' . mysqli_error($conn);
        }
    } else {

        $query = "INSERT INTO follows (userID, BID, SBID) VALUES ($userId, $profileId,0)";
        if (mysqli_query($conn, $query)) {
            $response['success'] = true;
            $response['message'] = 'Followed successfully';

            $sql = "SELECT email FROM `b_registration` WHERE `ID`= $profileId";
            $result = mysqli_query($conn, $sql);
            
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $email = $row['email'];

                $mail = new PHPMailer(true);

                try {
                    $mail->isSMTP();                                            //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                    $mail->Username   = 'manyumasichinga66@gmail.com';                 //SMTP username (replace with your email)
                    $mail->Password   = 'sfdk dtxf kwgw yvlc';                  //SMTP password (replace with your password)
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                    $mail->Port       = 465;                                    //TCP port to connect to

                    $mail->setFrom('manyumasichinga66@gmail.com', 'Your Name');         //Replace with your email
                    $mail->addAddress($email, 'Business User');                  //Send to the business's email

                    $mail->isHTML(true);                                  //Set email format to HTML
                    $mail->Subject = 'You have a new follower!';
                    $mail->Body    = 'You have a new follower on Tradeflow!';
                    $mail->AltBody = 'You have a new follower on Tradeflow!';

                    $mail->send();
                    error_log('Email sent to ' . $email);

                } catch (Exception $e) {
                    error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
                }

            } else {
                $response['message'] = 'Error fetching email: ' . mysqli_error($conn);
            }
        } else {
            $response['message'] = 'Error executing INSERT query: ' . mysqli_error($conn);
        }
    }

    // Fetch the updated follower count
    $countQuery = "SELECT COUNT(*) AS followerCount FROM follows WHERE BID = $profileId";
    $countResult = mysqli_query($conn, $countQuery);
    if ($countResult) {
        $countRow = mysqli_fetch_assoc($countResult);
        $response['followerCount'] = $countRow['followerCount'];
    } else {
        $response['message'] = 'Error fetching follower count: ' . mysqli_error($conn);
    }
} else {
    $response['message'] = 'Invalid user or profile ID';
}

echo json_encode($response);

mysqli_close($conn);
?>
