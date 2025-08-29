<?php
$conn = mysqli_connect('localhost', 'root', '', 'portfolio2') or die('connection failed');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>