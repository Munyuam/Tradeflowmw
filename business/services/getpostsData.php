<?php
include "../DBaccess/DBposts.php";

// Check database connection
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Check if `id` is set
if (isset($_GET['id'])) {
    $businessID = intval($_GET['id']); // Ensure it's an integer

    if (!is_numeric($businessID)) {
        echo json_encode(['error' => 'Invalid ID format (must be numeric)']);
        exit;
    }

    $sql = "SELECT * FROM `posts` WHERE `SBID` = $businessID";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $posts = []; // Initialize an array to hold post details
        while ($row = mysqli_fetch_assoc($result)) {
            $posts[] = [
                'ID' => $row['ID'],
                'BID' => $row['BID'],
                'SBID' => $row['SBID'],
                'description' => $row['description'],
                'image' => trim($row['image'], "[]'\""),
                'uploaded_time' => $row['uploadedTime'],
            ];
        }
        // Send all posts as a JSON array
        echo json_encode(['error' => false, 'posts' => $posts]);
    } else {
        echo json_encode(['error' => 'No post found for the provided ID.']);
    }
} else {
    echo json_encode(['error' => 'Post ID is missing in the request.']);
}

?>
