<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start(); // Start output buffering

include "../DBaccess/DBusers.php";

if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit;
}

$response = []; // Initialize an array to store the response data

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Retrieve form data
    $businessID = isset($_POST['businessID']) ? $_POST['businessID'] : '';
    $businessName = isset($_POST['businessName']) ? mysqli_real_escape_string($conn, $_POST['businessName']) : '';
    $description = isset($_POST['description']) ? mysqli_real_escape_string($conn, $_POST['description']) : '';
    $websiteUrl = isset($_POST['websiteUrl']) ? mysqli_real_escape_string($conn, $_POST['websiteUrl']) : '';
    $whatsappNumber = isset($_POST['whatsappNumber']) ? mysqli_real_escape_string($conn, $_POST['whatsappNumber']) : '';

    // Check if necessary data is provided
    if (empty($businessID) || empty($businessName)) {
        $response = ['success' => false, 'error' => 'Business ID or Business Name is missing.'];
        echo json_encode($response);
        exit;
    }

    // Prepare to update business information
    $query = "UPDATE `b_registration` 
              SET `name` = '$businessName',
                  `description` = '$description',
                  website_url = '$websiteUrl',
                  phone = '$whatsappNumber' 
              WHERE ID = '$businessID'";

    // Check if file is uploaded
    if (isset($_FILES['profilePic']) && $_FILES['profilePic']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../public/images';
        if (!is_dir($uploadDir)) {
            $response = ['success' => false, 'error' => 'Directory does not exist: ' . realpath($uploadDir)];
            echo json_encode($response);
            exit;
        }

        if (!is_writable($uploadDir)) {
            $response = ['success' => false, 'error' => 'Directory is not writable: ' . realpath($uploadDir)];
            echo json_encode($response);
            exit;
        }

        $fileTmpPath = $_FILES['profilePic']['tmp_name'];
        $fileName = basename($_FILES['profilePic']['name']);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $uniqueId = time();
        $randomString = bin2hex(random_bytes(10));

        $newFileName = $uniqueId . '_' . $randomString . '.' . $fileExtension;
        $destination = $uploadDir . '/' . $newFileName;

        if (move_uploaded_file($fileTmpPath, $destination)) {
            $query = "UPDATE `b_registration` 
                      SET `name` = '$businessName',
                          `description` = '$description',
                          website_url = '$websiteUrl',
                          phone = '$whatsappNumber',
                          profilePhoto = '$destination'
                      WHERE ID = '$businessID'";
        } else {
            $response = ['success' => false, 'error' => 'Failed to move the uploaded file.'];
            echo json_encode($response);
            exit;
        }
    }

    // Execute the update query
    if (mysqli_query($conn, $query)) {
        $response['profileUpdated'] = [
            'success' => true,
            'message' => 'Profile updated successfully!',
            'businessID' => $businessID,
            'businessName' => $businessName,
            'filePath' => isset($destination) ? $destination : null
        ];
    } else {
        $response = ['success' => false, 'error' => 'Database error: ' . mysqli_error($conn)];
    }
} else {
    $response = ['success' => false, 'error' => 'Invalid request method. Only POST is allowed.'];
}

// Ensure no additional output before sending JSON
ob_end_clean();
echo json_encode($response);

mysqli_close($conn);
?>
