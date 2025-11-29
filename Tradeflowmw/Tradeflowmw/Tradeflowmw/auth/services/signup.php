<?php
include "../../accessdb/dbtradeflowmw.php"; 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$response = [
    'success' => false,
    'errors' => []
];

try {
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['fullname'])) {
        $response['errors']['fullname'] = 'Full name is required.';
    }
    if (empty($data['email'])) {
        $response['errors']['email'] = 'Email is required.';
    }
    if (empty($data['password'])) {
        $response['errors']['password'] = 'Password is required.';
    }
    if (empty($data['confirmpassword'])) {
        $response['errors']['confirmpassword'] = 'Confirm password is required.';
    }

    if (!empty($response['errors'])) {
        throw new Exception("Form data validation failed.");
    }

    $username = mysqli_real_escape_string($conn, $data['fullname']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $password = mysqli_real_escape_string($conn, $data['password']);
    $confirmPassword = mysqli_real_escape_string($conn, $data['confirmpassword']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['errors']['email'] = 'Invalid email format.';
        throw new Exception("Email validation failed.");
    }

    $checkUserQuery = "SELECT * FROM `trd_security_usertbl` WHERE `email` = '$email'";
    $checkUserResult = mysqli_query($conn, $checkUserQuery);

    if (mysqli_num_rows($checkUserResult) > 0) {
        $response['errors']['email'] = 'A user with this email already exists.';
        throw new Exception("User existence check failed.");
    }
    
    if ($password !== $confirmPassword) {
        $response['errors']['confirmpassword'] = 'Passwords do not match.';
        throw new Exception("Password matching failed.");
    }

    $joinDate = date('Y-m-d');

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO `trd_security_usertbl` (`email`, `username`,`password`, `joinedOn`) VALUES ('$email', '$username', '$hash', '$joinDate')";

    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Failed to insert data into the database: " . mysqli_error($conn));
    }

    $response['success'] = true;
    $response['message'] = 'Data successfully inserted into the database.';

} catch (Exception $e) {
    $response['status'] = 'error';
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
