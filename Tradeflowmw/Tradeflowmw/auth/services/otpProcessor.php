<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

include "DBaccess/DBusers.php";

if(!$conn){
    echo json_encode(['status' => 'error', 'message' => 'connection failde']);
    exit;
}


header('Content-Type: application/json'); // Ensure JSON response

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp_value = isset($_POST['otp_value']) ? mysqli_real_escape_string($conn, trim($_POST['otp_value'])) : null;

    if (!$otp_value) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid OTP value.']);
        exit;
    }

    $getTime = date('Y-m-d H:i:s');
    $status = "not_verified";

    $sql = "INSERT INTO `otps` (`otp_value`, `status`, `sendTime`) 
            VALUES ('$otp_value', '$status', '$getTime')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Login successfully.Sending you OTP']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to submit OTP.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
