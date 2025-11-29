<?php
ob_start(); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../../accessdb/dbtradeflowmw.php";  

if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if (isset($_GET['id'])) {
    $profileId = mysqli_real_escape_string($conn, $_GET['id']); 

    $query = "SELECT userrating, COUNT(*) AS count FROM `trd_reviewBusinesstbl` WHERE `businessID` = '$profileId' GROUP BY userrating ORDER BY userrating DESC";
    $resultset = mysqli_query($conn, $query);

    $ratings = [];
    $totalReviews = 0;

    if ($resultset) {
        while ($row = mysqli_fetch_assoc($resultset)) {
            $ratings[$row['userrating']] = $row['count'];
            $totalReviews += $row['count'];
        }
    }

    if ($totalReviews > 0) {
        echo json_encode([
            'ratings' => $ratings,
            'totalReviews' => $totalReviews
        ]);
    } else {
        echo json_encode(['ratings' => [], 'totalReviews' => 0]);
    }
} else {
    echo json_encode(['error' => 'Invalid request. ID not provided.']);
}

mysqli_close($conn);

ob_end_flush(); 
?>
