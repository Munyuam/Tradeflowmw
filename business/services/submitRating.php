<?php
include "../DBaccess/DBusers.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$response = ['success' => false, 'message' => 'An error occurred.'];

// Check if the user is logged in
if (empty($_SESSION['username'])) {
    $response['message'] = 'You must be logged in to submit a review.';
    echo json_encode($response);
    exit();
}

// Retrieve input values
$businessId = mysqli_real_escape_string($conn, $_POST['id'] ?? 0);
$rating = mysqli_real_escape_string($conn, $_POST['rating'] ?? 0);
$description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
$username = mysqli_real_escape_string($conn, $_SESSION['username']);
$userID = $_SESSION['user_id'];

// Debugging log
error_log("Business ID: $businessId, Rating: $rating, Description: $description, Username: $username");

// Input validation
if (!is_numeric($businessId) || $businessId <= 0) {
    $response['message'] = 'Invalid Business ID.';
    echo json_encode($response);
    exit();
} elseif (!is_numeric($rating) || $rating <= 0) {
    $response['message'] = 'Invalid rating. Please provide a rating greater than 0.';
    echo json_encode($response);
    exit();
} elseif (empty($description)) {
    $response['message'] = 'Description cannot be empty.';
    echo json_encode($response);
    exit();
}

// Check if the user has already submitted a review for this business
$checkQuery = "SELECT COUNT(*) AS review_count FROM review_table WHERE b_ID = '$businessId' AND user_name = '$username'";
$checkResult = mysqli_query($conn, $checkQuery);

if ($checkResult) {
    $row = mysqli_fetch_assoc($checkResult);
    if ($row['review_count'] > 0) {
        $response['message'] = 'You have already submitted a review for this business.';
        echo json_encode($response);
        exit();
    }
} else {
    $response['message'] = 'Database error while checking existing reviews: ' . mysqli_error($conn);
    echo json_encode($response);
    exit();
}

// Insert review into the database
$query = "INSERT INTO review_table (b_ID, user_name, user_rating, user_review) 
          VALUES ('$businessId', '$username', '$rating', '$description')";
$result = mysqli_query($conn, $query);

if ($result) {
    $response['success'] = true;
    $response['message'] = 'Review submitted successfully.';
} else {
    $response['message'] = 'Database error: ' . mysqli_error($conn);
}

// Return response as JSON
echo json_encode($response);

// Close database connection
mysqli_close($conn);
?>
