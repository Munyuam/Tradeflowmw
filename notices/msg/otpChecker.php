<?php

//=============================================================================
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../DBAccess/DBusers.php";

if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Connection terminated']);
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Receive the OTP
    $otp_value = isset($_POST['otp_value']) ? trim($_POST['otp_value']) : ''; 
    $statusContainer = "not_verified";

    if (!empty($otp_value)) {
        $otp_value = mysqli_real_escape_string($conn, $otp_value);

        $otpSQL = "SELECT * FROM `otps` WHERE `otp_value` = '$otp_value' AND `status` = '$statusContainer'";
        $executeQuery = mysqli_query($conn, $otpSQL);

        if ($executeQuery && mysqli_num_rows($executeQuery) > 0) {
            $statusContainer = "verified";

            $updateQuery = "UPDATE `otps` SET `status` = '$statusContainer' WHERE `otp_value` = '$otp_value' AND `status` = 'not_verified'";
            $executeUpdateQuery = mysqli_query($conn, $updateQuery);

            if ($executeUpdateQuery) {
                echo json_encode(['status' => 'success', 'message' => 'OTP verified successfully. Now Login!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update OTP status']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid or already used OTP']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'OTP value is required']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

//=============================================================================
?>
