<?php
include "../functions/readmydb.php";
include "../functions/config.php";

extract($_POST);

//---------------------------------------------------------
$sql = "SELECT `username`, `email`, `role` FROM `users` WHERE `username` = '$username'";
$myrows = pdoSelectCols($sql);

list($uname, $imelo, $udindo) = $myrows[0];

if ($username === $uname && $email === $imelo && $role === $udindo) {
    $flag = "exist";
    $msg = "User already exists.";
} else {
    $flag = "new";

    //--------------------------------------
    $paswrd = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO `users` (`username`, `email`, `role`, `password`, `dft_password`) 
            VALUES ('$username', '$email', '$role', '$paswrd', '1')";
    $save = pdoQuery($sql);

    if ($save == true) {
        $msg = "$username with password has been registered successfully.<br>";
    } else {
        $msg = "User registration failed.";
    }
}

//---------------------
$info = array('msg' => $msg, 'flag' => $flag);
echo json_encode($info);
exit();
?>
