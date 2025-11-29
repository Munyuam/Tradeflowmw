<?php
session_start();

$timeout_duration = 3600; 

if (isset($_SESSION['last_activity'])) {
    $session_lifetime = time() - $_SESSION['last_activity'];
    
    if ($session_lifetime > $timeout_duration) {
        session_unset();
        session_destroy();
        echo json_encode(['expired' => true]); 
        exit;
    }
}

$_SESSION['last_activity'] = time();

echo json_encode(['expired' => false]);
?>
