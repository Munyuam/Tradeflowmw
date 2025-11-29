<?php
// Enable error reporting
error_reporting(E_ALL); // Report all PHP errors
ini_set('display_errors', 1); // Display errors on the screen
ini_set('log_errors', 1); // Log errors to a file
ini_set('error_log', __DIR__ . '/error_log.txt'); // Specify the error log file

// Database connection
include "../DBaccess/DBusers.php";

// Debugging: Check if the connection is established
if (!$conn) {
    $errorMessage = "Connection failed: " . mysqli_connect_error();
    error_log($errorMessage, 3, __DIR__ . '/error_log.txt'); // Log error message to the specified file
    echo json_encode(['status' => 'error', 'message' => $errorMessage]);
    exit;
}

// Initialize response array
$response = ['status' => 'error', 'message' => 'Unknown error occurred.'];

// Check if the specific form field is set
if (isset($_POST['businessname'])) {

    // Debugging: Check if form data is being received correctly
    error_log("Form submitted. POST data: " . json_encode($_POST), 3, __DIR__ . '/error_log.txt');

    // Escape and sanitize inputs
    $businessName = mysqli_real_escape_string($conn, $_POST['businessname']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner']);
    $Scategory = mysqli_real_escape_string($conn, $_POST['schoolCategory']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $school = mysqli_real_escape_string($conn, $_POST['school']);
    $hostelName = mysqli_real_escape_string($conn, $_POST['hostelName']);
    $roomNumber = mysqli_real_escape_string($conn, $_POST['roomNumber']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $socialMediaLinks = mysqli_real_escape_string($conn, $_POST['socialMediaLinks']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $website = mysqli_real_escape_string($conn, $_POST['website_url']);
    $userID = 3; // Static value for now, should be dynamic based on logged-in user

    // Debugging: Check if variables are properly assigned
    error_log("Assigned variables: owner: $owner, email: $email, school: $school, hostelName: $hostelName, roomNumber: $roomNumber, location: $location, socialMediaLinks: $socialMediaLinks, description: $description", 3, __DIR__ . '/error_log.txt');

    // Prepare SQL query
    $sql = "INSERT INTO student_businesses (
        `UserID`, `category`,`owner`, `BusinessName`, `school`, `hostelName`, `roomNumber`, `location`, `socialMediaLinks`, `website_url`, `description`, `phone`, `email`
    ) 
    VALUES (
        '$userID','$Scategory', '$owner', '$businessName', '$school', '$hostelName', '$roomNumber', '$location', '$socialMediaLinks', '$website', '$description', '$phone', '$email'
    )";

    // Debugging: Log the SQL query
    error_log("SQL Query: $sql", 3, __DIR__ . '/error_log.txt');

    // Attempt to execute the query
    if (mysqli_query($conn, $sql)) {
        $response = ['status' => 'success', 'message' => 'Business Registered Successfully'];
    } else {
        // Log error message
        $errorMessage = "Error executing query: " . mysqli_error($conn);
        error_log($errorMessage, 3, __DIR__ . '/error_log.txt'); // Log error message to the specified file
        $response = ['status' => 'error', 'message' => $errorMessage];
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    $errorMessage = 'Submit button was not clicked. Failed to register business.';
    error_log($errorMessage, 3, __DIR__ . '/error_log.txt'); // Log error message to the specified file
    $response = ['status' => 'error', 'message' => $errorMessage];
}

// Send the JSON response
header('Content-Type: application/json');
echo json_encode($response);
?>
