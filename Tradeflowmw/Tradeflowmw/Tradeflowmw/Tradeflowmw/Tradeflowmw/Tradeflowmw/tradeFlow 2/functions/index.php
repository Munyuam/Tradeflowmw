<?php
include ("config.php");
include ("newreadmydb.php");

$sql = "SELECT `username` FROM `users` WHERE `id` = 1";
$myrows = pdoSelectCols($sql);

print_r($myrows);

?>