<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include "../DBaccess/DBusers.php";

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit;
}

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'User not logged in.']);
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $businessId = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

    if (empty($businessId)) {
        echo json_encode(['success' => false, 'error' => 'Business ID cannot be empty.']);
        exit;
    }

    $userId = mysqli_real_escape_string($conn, $userId);
    $sql = "SELECT * FROM `b_registration` WHERE `ID` = '$businessId' AND `userID` = '$userId'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode(['success' => false, 'error' => 'Database query failed: ' . mysqli_error($conn)]);
        exit;
    }

    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['success' => true, 'message' => 'This is the user\'s business']);
    } else {
        // echo json_encode(['success' => false, 'error' => 'No matching business found for this user.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
}
?>
