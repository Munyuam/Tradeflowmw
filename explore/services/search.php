<?php 
include "../../accessdb/dbtradeflowmw.php"; 

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['query'])) {
    $searchQuery = mysqli_real_escape_string($conn, $_POST['query']); 
    $businesses = [];

    if (isset($_POST['latitude']) && isset($_POST['longitude']) && is_numeric($_POST['latitude']) && is_numeric($_POST['longitude'])) {
        // Query with distance calculation
        $userLat = $_POST['latitude'];  
        $userLng = $_POST['longitude'];  
        $radius = 6371;  
        $maxDistance = 15;  

        $sql = "
        SELECT 
            ID,
            businessname,
            businessdescription,
            businesscategory,
            latitude,
            longitude,
            URLS,
            businessLogo,
            ($radius * ACOS(COS(RADIANS($userLat)) * COS(RADIANS(latitude)) * COS(RADIANS($userLng) - RADIANS(longitude)) + SIN(RADIANS($userLat)) * SIN(RADIANS(latitude)))) AS distance
        FROM trd_businessestbl
        WHERE businessname LIKE '%$searchQuery%' 
           OR businessdescription LIKE '%$searchQuery%' 
           OR businesscategory LIKE '%$searchQuery%' 
        HAVING distance <= $maxDistance
        ";
    } else {
        // Query without distance calculation
        $sql = "
        SELECT 
            ID,
            businessname,
            businessdescription,
            businesscategory,
            latitude,
            longitude,
            URLS,
            businessLogo
        FROM trd_businessestbl
        WHERE businessname LIKE '%$searchQuery%' 
           OR businessdescription LIKE '%$searchQuery%' 
           OR businesscategory LIKE '%$searchQuery%' 
        ";
    }

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode(["error" => mysqli_error($conn)]);
        exit;
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $businesses[] = $row;
    }

    mysqli_free_result($result);
    mysqli_close($conn);

    echo json_encode($businesses);
} else {
    echo json_encode(["error" => "No query provided"]);
}
?>