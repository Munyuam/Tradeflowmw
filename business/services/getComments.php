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

    $commentQuery = "SELECT COUNT(ID) as total_comment FROM comments WHERE postID = '$postID'";
    $commentResult = mysqli_query($conn, $commentQuery);

    if (!$commentResult) {
        echo json_encode(['error' => 'Query execution failed: ' . mysqli_error($conn)]);
        exit;
    }

    $commentCount = mysqli_fetch_assoc($commentResult)['total_comment'] ?? 0;

    // Send the response as JSON
    echo json_encode(['error' => false, 'comment_count' => $commentCount]);

} else {
    echo json_encode(['error' => 'Business ID is missing in the request.']);
}

ob_end_flush();  // Clean any unwanted output and send the response
?>
