<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start();

include '../DBAccess/DBusers.php';
session_start();

if (!isset($_SESSION['user_id']) || intval($_SESSION['user_id']) <= 0) {
    echo json_encode(['error' => 'User ID not found']);
    exit;
}

$userId = intval($_SESSION['user_id']); // Sanitize user ID.

function fetchNotifications($conn, $businessId, $column) {
    $sql = "SELECT `ID`, `message`, `createdAt` FROM `notifications` WHERE `$column` = $businessId ORDER BY `createdAt` DESC";
    $result = mysqli_query($conn, $sql);

    $notifications = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $notifications[] = [
                'id' => $row['ID'],
                'message' => $row['message'],
                'createdAt' => $row['createdAt'],
            ];
        }
    } else {
        // Error handling in case query fails
        echo json_encode(['error' => 'Failed to fetch notifications']);
        exit;
    }
    return $notifications;
}

$notifications = [];

// Fetch notifications for businesses in `b_registration`
$sql = "SELECT `ID` FROM `b_registration` WHERE `userID` = $userId";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $businessId = intval($row['ID']);
        $notifications = array_merge($notifications, fetchNotifications($conn, $businessId, 'rid'));
    }
} else {
    echo json_encode(['error' => 'Business record not found in b_registration']);
    exit;
}

// Fetch notifications for businesses in `student_businesses`
$sql = "SELECT `ID` FROM `student_businesses` WHERE `userID` = $userId";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $businessId = intval($row['ID']);
        $notifications = array_merge($notifications, fetchNotifications($conn, $businessId, 'SBID'));
    }
} else {
    echo json_encode(['error' => 'Business record not found in student_businesses']);
    exit;
}

echo json_encode(['notifications' => $notifications]);
exit;

?>
