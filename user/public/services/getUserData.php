<?php
include "../../DBAccess/DBusers.php";

session_start();
header('Content-Type: application/json'); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array();
$username = $_SESSION['username'] ?? '';
$userid = $_SESSION['user_id'] ?? '';

if (!$conn) {
    $response['status'] = 'error';
    $response['message'] = 'Database connection failed';
    error_log("Database connection error: " . mysqli_connect_error()); // Log connection error
    echo json_encode($response);
    exit;
}

if (!empty($userid)) {
    $username = mysqli_real_escape_string($conn, $username);

    $sql = "SELECT * FROM `users` WHERE `username` = '$username';";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $userData = mysqli_fetch_assoc($result);
            $response['status'] = 'success';
            $response['data'] = $userData;
        } else {
            $response['status'] = 'warning';
            $response['message'] = 'User not found in database, using session data';
            $response['data'] = [
                'email' => $_SESSION['email'] ?? 'Guest',
                'username' => $_SESSION['username'] ?? 'Guest',
                'user_id' => $_SESSION['user_id'] ?? 'Unknown'
            ];
            error_log("Query result: No user found for username $username"); 
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Query failed';
        error_log("SQL error: " . mysqli_error($conn)); // Log query error
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Username is not set';
    error_log("Session error: Username is not set in session"); // Log session error
}

// Output JSON
echo json_encode($response);
?>
