<?php
ob_start(); // Start output buffering

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../DBaccess/DBusers.php"; // Include your DB access code

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Check if the ID is provided
if (isset($_GET['id'])) {
    $profileId = mysqli_real_escape_string($conn, $_GET['id']); // Sanitize input

    // Query to count followers for the given business ID
    $sql = "SELECT COUNT(*) AS followerCount FROM follows WHERE BID = '$profileId'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $data = mysqli_fetch_assoc($result);
        $followerCount = isset($data['followerCount']) ? $data['followerCount'] : 0;

        // Return the followers count as JSON
        echo json_encode(['followersCount' => $followerCount]);
    } else {
        // Return error message in case of a query failure
        echo json_encode(['error' => 'Failed to fetch followers']);
    }
} else {
    // Return error if the ID is missing
    echo json_encode(['error' => 'Invalid request. ID not provided.']);
}

// Close the database connection
mysqli_close($conn);

ob_end_flush(); // Clean any unwanted output and send the response
?>
