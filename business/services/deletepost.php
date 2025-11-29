<?php
include "../../accessdb/dbtradeflowmw.php"; 
session_start();
error_reporting(E_ALL); // Report all PHP errors
ini_set('display_errors', 1); // Display errors on the webpage

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.txt'); 

$response = [];

$userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

$postId = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($postId > 0 && $userId > 0) {
    $sql = "SELECT * FROM trd_businessPoststbl WHERE `ID` = '$postId'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        $response['error'] = "Error: " . mysqli_error($conn);
        echo json_encode($response);
        exit();
    }

    if (mysqli_num_rows($result) > 0) {
        $query = "DELETE FROM trd_businessPoststbl WHERE `ID` = '$postId'";
        if (mysqli_query($conn, $query)) {
            $response['success'] = true;
        } else {
            $response['error'] = 'Error: ' . mysqli_error($conn);
        }
    } else {
        $response['error'] = 'Error: Post not found';
    }
} else {
    $response['error'] = "Error: Invalid user or post ID";
}

echo json_encode($response);
exit();
?>
