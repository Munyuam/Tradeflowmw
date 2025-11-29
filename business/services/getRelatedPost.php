<?php
include "../../accessdb/dbtradeflowmw.php"; 
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
session_start();

if (!isset($_GET['businessID'])) {
    echo json_encode(['success' => false, 'message' => 'Missing business ID']);
    exit;
}

$businessID = (int)$_GET['businessID'];

$sql = "SELECT image FROM trd_businessPoststbl WHERE businessID = $businessID ORDER BY uploadedTime ASC LIMIT 6";
$result = mysqli_query($conn, $sql);

$images = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $images[] = htmlspecialchars($row['image']);
    }
    echo json_encode(['success' => true, 'images' => $images]);
} else {
    echo json_encode(['success' => false, 'message' => 'No images found']);
}

mysqli_close($conn);
