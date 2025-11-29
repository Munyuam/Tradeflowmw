<?php
include "../../accessdb/dbtradeflowmw.php"; 


if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if (isset($_GET['id'])) {
    $businessID = intval($_GET['id']); 

    if (!is_numeric($businessID)) {
        echo json_encode(['error' => 'Invalid ID format (must be numeric)']);
        exit;
    }

    $sql = "SELECT * FROM `trd_businessPoststbl` WHERE `businessID` = $businessID ORDER BY `ID` DESC LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $posts = []; 
        while ($row = mysqli_fetch_assoc($result)) {
            $posts[] = [
                'ID' => $row['ID'],
                'businessID' => $row['businessID'],
                'description' => $row['description'],
                'image' => trim($row['image'], "[]'\""),
                'uploaded_time' => $row['uploadedTime'],
            ];
        }
        echo json_encode(['error' => false, 'posts' => $posts]);
    } else {
        echo json_encode(['error' => 'No post found for the provided ID.']);
    }
} else {
    echo json_encode(['error' => 'Post ID is missing in the request.']);
}

?>
