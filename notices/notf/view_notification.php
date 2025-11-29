<?php
$conn = new mysqli("localhost","root","","comments");
if (isset($_SESSION['id'])) {

	$id = $_SESSION['id'];
	
$sql="SELECT * FROM comments WHERE rid='$id'";
$result=mysqli_query($conn, $sql);

$response='';
while($row=mysqli_fetch_array($result)) {
	$response = $response . "<div class='notification-item'>" .
	"<div class='notification-subject'>".$row["notif"]."</div>" . 
	"</div>";
}
if(!empty($response)) {
	print $response;
}
}

?>