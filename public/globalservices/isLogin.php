<?php

$response;

if($_SESSION['user_id'] && $_SESSION['email']){
    $response = [
        'status' => 'success',
         'message' => 'user is online'
        ];
    echo json_encode($response);
}
else{
    $response =[
        'status' => 'error',
        'message' => 'no user found, please login'
    ];
    echo json_encode($response);
}


?>