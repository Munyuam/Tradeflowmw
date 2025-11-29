<?php
include "../functions/readmydb.php";
include "../functions/config.php";
$id = $_POST['id'];
$sql = "SELECT  * FROM `users` WHERE `ID` = '$id'";
$myrows = pdoSelectCols($sql);
$email = $myrows[0]['email'];
$username = $myrows[0]['username'];
$role = $myrows[0]['role'];
$sql = "DELETE FROM `users` WHERE `ID` = '$id' AND `email` = '$email' AND `username` = '$username' AND `role` = '$role'";
$remove = pdoQuery($sql);
if ($remove) {
    $msg = "User deleted successfully.";
} else {
    $msg = "Failed to delete user.";    
}
$info = array('msg' => $msg);
echo json_encode($info);
exit();
