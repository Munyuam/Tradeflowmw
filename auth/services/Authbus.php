<?php
include "../../accessdb/dbtradeflowmw.php"; 
session_start();

$message = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $slogan = mysqli_real_escape_string($conn, $_POST['slogan']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $weurl = mysqli_real_escape_string($conn, $_POST['websiteURL']);
    $sourl = mysqli_real_escape_string($conn, $_POST['media_url']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../public/uploaded_img/' . $image;

    // Get userID from session
    $userID = $_SESSION['user_id'];

    $sql = "INSERT INTO `trd_businessPoststbl` (`userID`, `name`, `email`, `phone`, `slogan`, `description`,`category`, `website_url`, `socialmedia_url`, `profilePhoto`, `latitude`, `longitude`) 
    VALUES ('$userID', '$name', '$email', '$phone', '$slogan', '$description','$category', '$weurl', '$sourl', '$image', '$latitude', '$longitude')";
        $result = mysqli_query($conn, $sql);



    if ($result) {
        move_uploaded_file($image_tmp_name, $image_folder);

        // Fetch username associated with userID
        $fetch_user_sql = "SELECT `username` FROM `users` WHERE `ID` = '$userID'";
        $user_result = mysqli_query($conn, $fetch_user_sql);
        $row = mysqli_fetch_assoc($user_result);
        $username = isset($row['username']) ? $row['username'] : '';

        // Display success message with username
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <span>Business registered successfully<a href="#" class="alert-link">Read about</a> registration</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <span>Failed to register business</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>'. mysqli_error($conn);
    }
}
?>


