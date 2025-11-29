<?php
ob_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include "../DBaccess/DBusers.php"; 

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $profileId = mysqli_real_escape_string($conn, $_GET['id']); // Sanitize input

    $sql = "SELECT * FROM follows WHERE BID = '$profileId' AND userID = '$userId'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        echo json_encode(['status' => 'Following']); // Return Following status
    } else {
        echo json_encode(['status' => 'Not Following']); // Return Not Following status
    }
} else {
    echo json_encode(['error' => 'Invalid request. ID not provided.']);
}

// Close the database connection
mysqli_close($conn);

ob_end_flush();
?>
