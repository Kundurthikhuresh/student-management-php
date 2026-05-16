<?php

$host = "localhost";
$user = "root";
$password = "Khuresh@1234";
$database = "student_management";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>