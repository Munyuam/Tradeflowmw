<?php
session_start();

header('Content-Type: application/json');

$response = [];

if (isset($_SESSION['username'])) {
    $profileName = $_SESSION['username'];
    $firstLetter = substr($profileName, 0, 1);
    $response['firstLetter'] = $firstLetter; 
} else {
    $response['firstLetter'] = ''; 
}

echo json_encode($response);
?>
