<?php
include "../../DBAccess/DBusers.php";

session_start();
header('Content-Type: application/json'); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = array();
$userid = $_SESSION['user_id'] ?? '';

if (!$conn) {
    $response['status'] = 'error';
    $response['message'] = 'Database connection failed';
    error_log("Database connection error: " . mysqli_connect_error());
    echo json_encode($response);
    exit;
}

if (!empty($userid)) {
    $businessSql = "
        SELECT CONCAT('bID', `ID`) AS `ID`, `name` FROM `b_registration` WHERE `userID` = '$userid'
        UNION
        SELECT CONCAT('sID', `ID`) AS `ID`, `BusinessName` AS `name` FROM `student_businesses` WHERE `userID` = '$userid';
    ";
    $businessResult = mysqli_query($conn, $businessSql);

    if ($businessResult && mysqli_num_rows($businessResult) > 0) {
        $businesses = [];
        while ($row = mysqli_fetch_assoc($businessResult)) {
            $businesses[] = $row;
        }
        $response['status'] = 'success';
        $response['businesses'] = $businesses;
        $response['business_count'] = count($businesses); // Add business count to response
    } else {
        $response['status'] = 'error';
        $response['message'] = 'No businesses found';
        $response['business_count'] = 0; // Indicate zero businesses found
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'User ID is not set';
    error_log("Session error: User ID is not set in session");
}

// Output JSON
echo json_encode($response);
?>
