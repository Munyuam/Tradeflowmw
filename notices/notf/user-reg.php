<?php
  session_start();
  include 'conn.php';


    $full=$_POST['fname'];
    $email = $_POST['email'];
    $password =  $_POST['pass'];
    $sql = "INSERT INTO user( fullname,	password,	email	)
    values('$full','$password','$email')";
    $result = $conn->query($sql);

    header("Location: login.html");
?>