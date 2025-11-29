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

    $query = "SELECT COUNT(*) AS total_reviews FROM `trd_reviewBusinesstbl` WHERE `businessID` = '$profileId'";
    $resultset = mysqli_query($conn, $query);
    $ratingCount = 0;

    if ($resultset) {
        $row = mysqli_fetch_assoc($resultset);
        $ratingCount = isset($row['total_reviews']) ? $row['total_reviews'] : 0;
    }

    if ($ratingCount > 0) {
        $sql = "SELECT SUM(user_rating) AS total_rating FROM `trd_reviewBusinesstbl` WHERE `businessID` = '$profileId'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            $row = mysqli_fetch_assoc($result);
            $totalRating = isset($row['total_rating']) ? $row['total_rating'] : 0.0;
            $averageRating = $totalRating / $ratingCount;

            echo json_encode([
                'totalReviews' => $ratingCount,
                'averageRating' => number_format($averageRating, 1) 
            ]);
        } else {
            echo json_encode(['error' => 'Failed to calculate total rating']);
        }
    } else {
        echo json_encode(['totalReviews' => 0, 'averageRating' => 0.0]);
    }
} else {
    echo json_encode(['error' => 'Invalid request. ID not provided.']);
}

mysqli_close($conn);

ob_end_flush(); 
?>
