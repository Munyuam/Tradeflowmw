<?php
$servername = "localhost";
$username = "root";
$password = "";
$database ="dbreactions";


// Create connection
try{
    $conn = mysqli_connect($servername, $username, $password,$database);

    // Check connection
    if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
    }
    // echo "Connected successfully";
}catch(Exception $e){
    echo "An Error Occurred While Connecting to Database".$e->getLine()."<br>".$e->getMessage();
}



?>