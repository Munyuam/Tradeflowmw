<?php
include "../../accessdb/dbtradeflowmw.php"; 
header('Content-Type: application/json');

$sql = "
    SELECT
        ID,
        businessname,
        businessdescription,
        businesscategory,
        businessLogo,
        NULL AS latitude,
        NULL AS longitude
     FROM trd_businessestbl
     LIMIT 4
";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $businesses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $businesses[] = [
            'ID' => $row['ID'], 
            'businessname' => $row['businessname'],
            'businessLogo' => $row['businessLogo'],
            'businessdescription' => $row['businessdescription'],
            'businesscategory' => $row['businesscategory'],
        ];
    }
    echo json_encode(['data' => $businesses]);
} 
else {
    echo json_encode(['error' => 'Error[220]:Server Error: ']); 
}

mysqli_free_result($result);
mysqli_close($conn);
?>
