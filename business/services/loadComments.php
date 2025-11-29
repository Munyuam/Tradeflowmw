<?php
ob_start(); // Start output buffering

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../DBaccess/DBposts.php"; // Include database connection for posts

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Validate input
if (!isset($_GET['post_id']) || !is_numeric($_GET['post_id'])) {
    echo json_encode(['error' => 'Invalid post ID']);
    exit;
}

$postID = intval($_GET['post_id']); // Sanitize post ID

json_encode("your post id => ".$postID);

// Fetch comments for the specified post
$query = "SELECT * FROM comments WHERE postID = '$postID' ORDER BY createdAt DESC LIMIT 5";
$commentResult = mysqli_query($conn, $query);

if (!$commentResult) {
    echo json_encode(['error' => 'Failed to fetch comments: ' . mysqli_error($conn)]);
    exit;
}

$comments = [];

// Loop through each comment
while ($comment = mysqli_fetch_assoc($commentResult)) {
    $userID = $comment['userID'];

    include "../DBaccess/DBusers.php";

    // Fetch user details for the comment
    $userQuery = "SELECT username FROM users WHERE ID = '$userID'";
    $userResult = mysqli_query($conn, $userQuery);

    if ($userResult && $user = mysqli_fetch_assoc($userResult)) {
        $comments[] = [
            'id' => $comment['ID'],
            'user' => $user['username'] ?? 'Anonymous',
            'comment' => $comment['comment'],
        ];
    } else {
        // If user not found, include comment with placeholder user data
        $comments[] = [
            'id' => $comment['ID'],
            'user' => 'Anonymous',
            'comment' => $comment['comment'],
        ];
    }
}

// Send the comments as a JSON response
echo json_encode(['error' => false, 'comments' => $comments]);

mysqli_close($conn);
ob_end_flush();
?>
