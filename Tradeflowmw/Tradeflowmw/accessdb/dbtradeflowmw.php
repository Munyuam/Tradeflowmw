<?php
$servername = "localhost";
$username = "root";
$password = "";
$database ="tradeflowmw";

try{
    $conn = mysqli_connect($servername, $username, $password,$database);

    if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
    }
}catch(Exception $e){
    echo "An Error Occurred While Connecting to Database".$e->getLine()."<br>".$e->getMessage();
}

?>