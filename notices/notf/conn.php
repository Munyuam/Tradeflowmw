<?php
  $conn = mysqli_connect("localhost","root","","comments");
  if(! $conn ) {
      die('Could not connect: ' . mysqli_error());
   }
?>