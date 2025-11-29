<?php
include "../DBaccess/DBposts.php";
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = [];


if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in.']);
    exit;
}

$user_id = $_SESSION['user_id']; 

if (empty($user_id)) {
    echo json_encode(['error' => 'Invalid user ID: ' . $user_id]);
    exit;
}

if (isset($_POST['comment']) && isset($_POST['post_id'])) {
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $post_id = intval($_POST['post_id']);

    if (empty($comment)) {
        echo json_encode(['error' => 'Comment cannot be empty.']);
        exit;
    }

 $query = "INSERT INTO comments (postID, userID, comment) VALUES ('$post_id', '$user_id', '$comment')";
    if (mysqli_query($conn, $query)) {
        $response['success'] = true;
    } else {
        $response['error'] = 'Failed to submit comment: ' . mysqli_error($conn);
    }
} else {
    $response['error'] = 'Invalid input';
}

echo json_encode($response);
?>
