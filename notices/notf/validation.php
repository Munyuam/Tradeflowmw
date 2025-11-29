<?php
  session_start();
  include 'conn.php';

  if(isset($_POST['login'])){

    $username = $_POST['email'];
    $password = $_POST['pass'];

    $sql = "SELECT * FROM user WHERE email = '$username' AND password = '$password'";

    // Missing semicolon added at the end of this line
    $result = $conn->query($sql);

    if(!$row = $result->fetch_assoc()) {
      echo "<script> alert('Incorrect username or password');</script>";
    } else {
        $_SESSION['id'] = $row['id'];
        header("Location: users.php");
    }
  }
?>