<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../../accessdb/dbtradeflowmw.php"; 


if (!$conn) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . mysqli_connect_error()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $description = isset($_POST['post-description']) ? mysqli_real_escape_string($conn, $_POST['post-description']) : '';
    $businessId = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';



    if (empty($description) || empty($businessId)) {
        echo json_encode(['success' => false, 'error' => 'Description or Business ID cannot be empty.']);
        exit;
    }

    if (isset($_FILES['post-images']) && $_FILES['post-images']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../postuploads/';
        $fileTmpPath = $_FILES['post-images']['tmp_name'];
        $fileName = basename($_FILES['post-images']['name']);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $newFileName = time() . '_' . bin2hex(random_bytes(10)) . '.' . $fileExtension;
        $relativePath = $uploadDir . $newFileName; 
        $absolutePath = realpath($uploadDir) . '/' . $newFileName; 

        if (move_uploaded_file($fileTmpPath, $absolutePath)) {
            $currentDateTime = date('Y-m-d h:i:s');
            $query = "INSERT INTO `trd_businessPoststbl` (`businessID`, `description`, `image`, `uploadedTime`) 
                      VALUES ('$businessId', '$description', '$relativePath', '$currentDateTime')";

            if (mysqli_query($conn, $query)) {

                echo json_encode([
                    'success' => true,
                    'message' => 'Post created successfully!',
                    'imagePath' => $relativePath 
                ]);

                // header("Location: ../../notifications/services/alertFollowers.php?businessId=$businessId");

            } else {
                echo json_encode(['success' => false, 'error' => 'Database error', 'details' => mysqli_error($conn)]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to move the uploaded file.']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Image file is missing or invalid.']);
    }
}
 else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
}

mysqli_close($conn);

?>

