<?php

// This piece of code will check if the user is loggin or not....
// ============================================================================
session_start();

$userId = $_SESSION['user_id'];
$email  = $_SESSION['email'];

if(empty($userId) && empty($email)){echo json_encode(['status' => 'error', 'message' => 'false']);
exit;
}else{echo json_encode(['status' => 'error', 'message'=> 'true']);}
 
// Algorithm by Mwiza codes.
?>