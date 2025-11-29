<?php
ob_start(); // Start output buffering

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../DBaccess/DBposts.php";  // Include your DB access code

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if (isset($_GET['id'])) {
    $postID = mysqli_real_escape_string($conn, $_GET['id']); // Sanitize input

    if (!is_numeric($postID)) {
        echo json_encode(['error' => 'Invalid ID format']);
        exit;
    }

    // Adjust the query to fetch the like count
    $likeQuery = "SELECT COUNT(ID) as total_likes FROM likes WHERE postID = '$postID'";
    $likeResult = mysqli_query($conn, $likeQuery);

    if (!$likeResult) {
        echo json_encode(['error' => 'Query execution failed: ' . mysqli_error($conn)]);
        exit;
    }

    $likeCount = mysqli_fetch_assoc($likeResult)['total_likes'] ?? 0;

    // Send the response as JSON
    echo json_encode(['error' => false, 'like_count' => $likeCount]);

} else {
    echo json_encode(['error' => 'Post ID is missing in the request.']);
}

ob_end_flush();  // Clean any unwanted output and send the response
?>
