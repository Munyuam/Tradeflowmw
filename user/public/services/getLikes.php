<?php
include "../../DBAccess/DBposts.php";

session_start();
header('Content-Type: application/json');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array();
$userid = $_SESSION['user_id'] ?? '';

if (!$conn) {
    $response['status'] = 'error';
    $response['message'] = 'Database connection failed';
    error_log("Database connection error: " . mysqli_connect_error());
    echo json_encode($response);
    exit;
}

if (!empty($userid)) {
    // Change the SQL query to get likes data instead of comments
    $likesSql = "
        SELECT `postID`, `likes`
        FROM `likes`
        WHERE `userID` = '$userid';
    ";

    $likesResult = mysqli_query($conn, $likesSql);

    if ($likesResult) {
        if (mysqli_num_rows($likesResult) > 0) {
            $likes = [];
            while ($row = mysqli_fetch_assoc($likesResult)) {
                $likes[] = $row;
            }
            $response['status'] = 'success';
            $response['likes'] = $likes;
            $response['likes_count'] = count($likes);
        } else {
            $response['status'] = 'error';
            $response['message'] = 'No likes found';
            $response['likes_count'] = 0;
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error executing query';
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'User ID is not set';
    error_log("Session error: User ID is not set in session");
}

echo json_encode($response);
?>
