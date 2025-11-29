<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start();

include '../DBAccess/DBusers.php';
session_start();

// Validate user session.
if (!isset($_SESSION['user_id']) || intval($_SESSION['user_id']) <= 0) {
    echo json_encode(['error' => 'User ID not found']);
    exit;
}

$userId = intval($_SESSION['user_id']); 

// Function to fetch only unread notifications count
function fetchNotificationCount($conn, $businessId, $column) {
    $sql = "SELECT COUNT(*) AS notificationCount 
            FROM `notifications` 
            WHERE `$column` = $businessId 
            AND `is_read` = 0"; // Only count unread notifications
    $result = mysqli_query($conn, $sql);

    if ($result && $data = mysqli_fetch_assoc($result)) {
        return intval($data['notificationCount']);
    }
    return 0;
}

$totalNotificationCount = 0;

// Fetch notifications count for b_registration
$sql = "SELECT `ID` FROM `b_registration` WHERE `userID` = $userId";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $businessId = intval($row['ID']);
        // Fetch unread notifications for this business
        $totalNotificationCount += fetchNotificationCount($conn, $businessId, 'rid');
    }
}

// Fetch notifications count for student_businesses
$sql = "SELECT `ID` FROM `student_businesses` WHERE `userID` = $userId";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $businessId = intval($row['ID']);
        // Fetch unread notifications for this business
        $totalNotificationCount += fetchNotificationCount($conn, $businessId, 'SBID');
    }
}

// Return the total count of unread notifications
echo json_encode(['notificationCount' => $totalNotificationCount]);
exit;

?>
