<?php
include "../DBaccess/DBposts.php";
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit();
}

$userId = mysqli_real_escape_string($conn, $_SESSION['user_id']);
$postId = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

json_encode("post id =>". $postId);
json_encode("user id =>". $userId);

if ($postId > 0 && !empty($userId)) {
    // Check if the user already liked the post
    $checkSql = "SELECT * FROM `likes` WHERE postID='$postId' AND userID='$userId'";
    $checkResult = mysqli_query($conn, $checkSql);

    if (!$checkResult) {
        echo json_encode(['success' => false, 'error' => 'Query failed: ' . mysqli_error($conn)]);
        exit();
    }

    if (mysqli_num_rows($checkResult) > 0) {
        // If like exists, remove it
        $deleteSql = "DELETE FROM `likes` WHERE postID='$postId' AND userID='$userId'";
        if (!mysqli_query($conn, $deleteSql)) {
            echo json_encode(['success' => false, 'error' => 'Failed to remove like: ' . mysqli_error($conn)]);
            exit();
        }
    } else {
        // Add a new like
        $insertSql = "INSERT INTO `likes` (postID, userID, likes) VALUES('$postId', '$userId', 1)";
        if (!mysqli_query($conn, $insertSql)) {
            echo json_encode(['success' => false, 'error' => 'Failed to add like: ' . mysqli_error($conn)]);
            exit();
        }
    }

    // Calculate total likes
    $query = "SELECT COUNT(*) as totalLikes FROM `likes` WHERE postID = '$postId'";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        echo json_encode(['success' => false, 'error' => 'Failed to count likes: ' . mysqli_error($conn)]);
        exit();
    }

    $data = mysqli_fetch_assoc($result);
    $totalLikes = isset($data['totalLikes']) ? $data['totalLikes'] : 0;

    echo json_encode(['success' => true, 'totalLikes' => $totalLikes]);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid post ID or user']);
}

mysqli_close($conn);
?>
