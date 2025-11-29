<?php
include "../../accessdb/dbtradeflowmw.php"; 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST["email"];
    $password = $_POST["password"];

    try {
        $sql = "SELECT * FROM `trd_security_usertbl` WHERE `email` = '$email'";
        
        $result = mysqli_query($conn, $sql);

        if ($result === false) {
            error_log("MySQL Error: " . mysqli_error($conn));
            echo '<div class="alert alert-danger"><i class="fa fa-times" style="font-size: 24px;"></i> Query failed</div>';
            exit();
        }

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            $hash = $row['password'];
            if (password_verify($password, $hash)) {
                $_SESSION['user_id'] = $row['ID'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['email'] = $row['email'];

                echo '<div class="alert alert-success"><i class="fa fa-check" style="font-size: 24px;"></i> Login success</div>';
            } else {
                echo '<div class="alert alert-danger"><i class="fa fa-times" style="font-size: 24px;"></i> Email or password incorrect</div>';
            }
        } else {
            echo '<div class="alert alert-danger"><i class="fa fa-times" style="font-size: 24px;"></i> Email or password incorrect</div>';
        }
    } catch (Exception $e) {
        echo '<div class="alert alert-danger"><i class="fa fa-times" style="font-size: 24px;"></i> Failed processing data: ' . $e->getMessage() . '</div>';
    }
}
?>
