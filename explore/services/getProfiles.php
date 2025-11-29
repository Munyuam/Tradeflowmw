<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start(); // Start output buffering

include '../DBAccess/DBusers.php';
session_start();

// Check if the session is set
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in.']);
    ob_end_flush();
    exit;
}

$sessionID = mysqli_real_escape_string($conn, $_SESSION['user_id']);

// Initialize error message and result array
$errorMessage = "";
$businesses = [];

// Check database connection
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed.']);
    ob_end_flush();
    exit;
}

// Fetch from `b_registration` table
$bRegistrationQuery = "SELECT * FROM `b_registration` WHERE userID = $sessionID";
$bRegistrationResult = mysqli_query($conn, $bRegistrationQuery);

if ($bRegistrationResult) {
    while ($row = mysqli_fetch_assoc($bRegistrationResult)) {
        $businesses[] = [
            'ID' => 'bID' . $row['ID'], // Prefixed ID
            'name' => $row['name'],
            'description' => $row['description'],
            'email' => $row['email'],
            'phone' => $row['phone'],
            'socials' => $row['socialmedia_url'],
            'source' => 'b_registration'
        ];
    }
} else {
    echo json_encode(['error' => 'Error fetching from b_registration table: ' . mysqli_error($conn)]);
    ob_end_flush();
    exit;
}

// Fetch from `student_businesses` table
$studentBusinessQuery = "SELECT * FROM `student_businesses` WHERE userID = $sessionID"; 
$studentBusinessResult = mysqli_query($conn, $studentBusinessQuery);

if ($studentBusinessResult) {
    while ($row = mysqli_fetch_assoc($studentBusinessResult)) {
        $businesses[] = [
            'ID' => 'sID' . $row['ID'], // Prefixed ID
            'name' => $row['BusinessName'],
            'description' => $row['description'],
            'email' => $row['email'],
            'phone' => $row['phone'],
            'socials' => $row['socialMediaLinks'],
            'source' => 'student_businesses'
        ];
    }
} else {
    echo json_encode(['error' => 'Error fetching from student_businesses table: ' . mysqli_error($conn)]);
    ob_end_flush();
    exit;
}

// Evaluate the result and respond
$businessCount = count($businesses);

if ($businessCount === 0) {
    echo json_encode(['error' => 'No businesses found for this user.']);
} elseif ($businessCount === 1) {
    // Return the full details of the single business
    $business = $businesses[0];
    echo json_encode([
        'business' => [
            'ID' => $business['ID'],
            'name' => $business['name'],
            'description' => $business['description'],
            'email' => $business['email'],
            'phone' => $business['phone'],
            'socials' => $business['socials'],
            'edit_button' => true 
        ]
    ]);
} elseif ($businessCount === 2) {
    // Return the names and IDs of two businesses
    $businessData = [];
    foreach ($businesses as $business) {
        $businessData[] = [
            'ID' => $business['ID'],
            'name' => $business['name']
        ];
    }
    echo json_encode(['businesses' => $businessData]);
} else {
    echo json_encode(['error' => 'Multiple businesses found. Access denied.']);
}

// Close database connection
mysqli_close($conn);
ob_end_flush(); // Flush the output buffer
?>
