<?php
include "../../accessdb/dbtradeflowmw.php";
session_start();

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

$response = ['isOwner' => false];

if (!$conn) {
    http_response_code(500);
    $response['error'] = 'Database connection failed';
    echo json_encode($response);
    exit;
}

if (!isset($_SESSION['user_id'], $_GET['business_id'])) {
    http_response_code(400);
    $response['error'] = 'Missing user or business ID';
    echo json_encode($response);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$businessId = (int)$_GET['business_id'];

if ($userId <= 0 || $businessId <= 0) {
    http_response_code(400);
    $response['error'] = 'Invalid IDs';
    echo json_encode($response);
    exit;
}

$query = "SELECT 1 FROM trd_businessestbl WHERE ID = $businessId AND businessownerID = $userId LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        $response['isOwner'] = true;
    }
    mysqli_free_result($result);
} else {
    http_response_code(500);
    $response['error'] = 'Query failed';
}

mysqli_close($conn);
echo json_encode($response);
?>
