<?php
// Include database connection
include "../DBaccess/DBusers.php";

// Display errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "Starting the script...<br>";

// Get the BID value from the URL or default to 'not provided'
$Bidvalue = isset($_GET['g']) ? $_GET['g'] : 'not provided';
echo "BID value: $Bidvalue<br>";

// Check if the form is submitted
if (isset($_POST['upload'])) {   
    echo "Form submitted successfully.<br>";

    // Debug: Show the contents of $_FILES array
    echo "Files uploaded: <br>";
    var_dump($_FILES);

    // Check if a file is uploaded and it's an array
    if (isset($_FILES['profilePhoto']) && $_FILES['profilePhoto']['error'] == 0) {
        echo "File structure is valid.<br>";

        $imageName = $_FILES['profilePhoto']['name'];
        $imageTmpName = $_FILES['profilePhoto']['tmp_name'];
        $imageSize = $_FILES['profilePhoto']['size'];
        $imageError = $_FILES['profilePhoto']['error'];
        $imageType = $_FILES['profilePhoto']['type'];

        // Debug: Show extracted file details
        echo "File name: $imageName<br>";
        echo "Temp name: $imageTmpName<br>";
        echo "File size: $imageSize<br>";
        echo "File error: $imageError<br>";
        echo "File MIME type: $imageType<br>";

        // Define allowed MIME types
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];

        // Check if the MIME type is allowed
        if (in_array($imageType, $allowedMimeTypes)) {
            // Create a unique file name using timestamp and move the file to the upload directory
            $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/onemarket/public/images/';
            $extension = pathinfo($imageName, PATHINFO_EXTENSION);
            $newFileName = time() . '_' . uniqid() . '.' . $extension;
            $uploadFilePath = $uploadDir . $newFileName;

            echo "New file path: $uploadFilePath<br>";  // Debug: Show the new file path

            // Move the file to the target directory
            if (move_uploaded_file($imageTmpName, $uploadFilePath)) {
                echo "File uploaded successfully as $newFileName.<br>";
                
                // Update the database with the new image path without prepared statements
                $sql = "UPDATE `b_registration` SET profilePhoto = '$newFileName' WHERE ID = '$Bidvalue'";
                echo "Executing query: $sql<br>";  // Debug: Show the SQL query

                if (mysqli_query($conn, $sql)) {
                    echo "Database updated successfully with new image.<br>";
                    header("Location: ../?id=$Bidvalue");
                } else {
                    echo "Error updating the database: " . mysqli_error($conn) . "<br>";
                }
            } else {
                echo "Error moving the file.<br>";
            }
        } else {
            echo "File type not allowed. Please upload a JPEG, PNG, or GIF image.<br>";
        }
    } else {
        echo "No file uploaded or there was an error in the file structure.<br>";
        var_dump($_FILES['profilePhoto']);
    }
} else {
    echo "Upload button not pressed.<br>";
}

// Close the database connection
mysqli_close($conn);
?>
