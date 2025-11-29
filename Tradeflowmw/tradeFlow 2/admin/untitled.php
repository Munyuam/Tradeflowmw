<?php 
include '../DBAccess/DBusers.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['query']) && isset($_POST['latitude']) && isset($_POST['longitude'])) {
    $searchQuery = mysqli_real_escape_string($conn, $_POST['query']); 
    $userLat = $_POST['latitude'];  // Get latitude from POST
    $userLng = $_POST['longitude'];  // Get longitude from POST

    $radius = 6371;  // Earth radius in kilometers
    $maxDistance = 15;  // Maximum search distance in kilometers

    // SQL query to search businesses within the specified radius
    $sql = "
    SELECT CONCAT('bID', ID) AS ID, name, description, owner, category, phone, email, latitude, longitude, profilePhoto, 
           NULL AS roomNumber, NULL AS hostelName, NULL AS school, 
           ($radius * ACOS(COS(RADIANS($userLat)) * COS(RADIANS(latitude)) * COS(RADIANS($userLng) - RADIANS(longitude)) + SIN(RADIANS($userLat)) * SIN(RADIANS(latitude)))) AS distance
    FROM b_registration
    WHERE name LIKE '%$searchQuery%' 
       OR description LIKE '%$searchQuery%' 
       OR category LIKE '%$searchQuery%' 
       OR owner LIKE '%$searchQuery%' 
       OR email LIKE '%$searchQuery%' 
    HAVING distance <= $maxDistance

    UNION ALL

    SELECT CONCAT('sID', ID) AS ID, BusinessName AS name, description, roomNumber, hostelName, owner, category, latitude, longitude, profilePhoto, 
           NULL AS roomNumber, NULL AS hostelName, NULL AS school, 
           ($radius * ACOS(COS(RADIANS($userLat)) * COS(RADIANS(latitude)) * COS(RADIANS($userLng) - RADIANS(longitude)) + SIN(RADIANS($userLat)) * SIN(RADIANS(latitude)))) AS distance
    FROM student_businesses
    WHERE BusinessName LIKE '%$searchQuery%' 
       OR description LIKE '%$searchQuery%' 
       OR category LIKE '%$searchQuery%' 
       OR roomNumber LIKE '%$searchQuery%' 
       OR hostelName LIKE '%$searchQuery%' 
       OR owner LIKE '%$searchQuery%'
    HAVING distance <= $maxDistance
    ORDER BY distance ASC
    LIMIT 24;
";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode(["error" => mysqli_error($conn)]);
        exit;
    }

    $businesses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $businesses[] = $row;
    }

    mysqli_free_result($result);
    mysqli_close($conn);

    if (!empty($businesses)) {
        echo json_encode($businesses);
    } else {
        echo json_encode(["message" => "No Businesses found near you. Please check your location settings or try reloading."]);

    }
} else {
    echo json_encode(["error" => "Invalid search query or coordinates."]);
}
?>
