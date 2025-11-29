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
    $commentsSql = "
        SELECT *
        FROM `comments`
        WHERE `userID` = '$userid';
    ";

    $commentsResult = mysqli_query($conn, $commentsSql);

    if ($commentsResult) {
        if (mysqli_num_rows($commentsResult) > 0) {
            $comments = [];
            while ($row = mysqli_fetch_assoc($commentsResult)) {
                $comments[] = $row;
            }
            $response['status'] = 'success';
            $response['comments'] = $comments;
            $response['comment_count'] = count($comments);
        } else {
            $response['status'] = 'error';
            $response['message'] = 'No comments found';
            $response['comment_count'] = 0;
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
