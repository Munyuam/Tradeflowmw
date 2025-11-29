<?php

include "../../accessdb/dbtradeflowmw.php"; 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$response = [];

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || intval($_GET['id']) <= 0) {
    $response['success'] = false;
    $response['message'] = 'Invalid business ID.';
    echo json_encode($response);
    exit;
}

$businessId = intval($_GET['id']); 

$businessId = mysqli_real_escape_string($conn, $businessId);

$sql = "SELECT * FROM `trd_reviewBusinesstbl` WHERE businessID = $businessId LIMIT 5";
$result = mysqli_query($conn, $sql);

if ($result) {
    $reviews = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $reviews[] = $row; 
    }

    $response['success'] = true;
    $response['reviews'] = $reviews; 
} else {
    $response['success'] = false;
    $response['message'] = 'Database query error: ' . mysqli_error($conn);
}

mysqli_close($conn);

header('Content-Type: application/json');
echo json_encode($response);

?>
