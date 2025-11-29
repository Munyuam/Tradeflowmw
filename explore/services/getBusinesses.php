<?php
include "../../accessdb/dbtradeflowmw.php"; 
error_reporting(E_ALL); 
ini_set('display_errors', 1); 

// Get the JSON input
$input = file_get_contents('php://input'); // Read the input data from the request
$data = json_decode($input, true); // Decode the JSON input into an associative array

if (!isset($data['latitude']) || !isset($data['longitude'])) {
    http_response_code(400); 
    echo json_encode(['error' => 'Error[210]: server error.']); 
    exit;
}

$userLat = $data['latitude']; 
$userLng = $data['longitude']; 

$radius = 6371; // Earth radius in km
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
        ($radius * ACOS(
            COS(RADIANS($userLat)) * COS(RADIANS(latitude)) * COS(RADIANS($userLng) - RADIANS(longitude)) + 
            SIN(RADIANS($userLat)) * SIN(RADIANS(latitude))
        )) AS distance
    FROM 
    trd_businessestbl
    HAVING 
        distance <= $maxDistance
    ORDER BY 
        distance ASC
    ";
$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500); 
    echo json_encode(['error' => 'Error[220]:Server Error: ']); 
    exit;
}

$businesses = []; 

while ($row = mysqli_fetch_assoc($result)) {
    $businesses[] = $row;
}

if (empty($businesses)) {
    http_response_code(404);
    echo json_encode(['error' => 'Erro[220]:Server error']);
} else {
    header('Content-Type: application/json'); 
    echo json_encode($businesses); // Return the list of businesses as a JSON response
}

mysqli_free_result($result); 
mysqli_close($conn); 
?>
