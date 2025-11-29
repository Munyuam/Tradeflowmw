<?php
session_start();

if (isset($_SESSION['user_id'])) {
    session_unset(); 
    session_destroy(); 
} else {
    echo json_encode(['status' => 'error', 'message' => 'No user is currently logged in']);
}

exit;
?>
