<?php
$conn = mysqli_connect("localhost", "root", "", "store data");
header("Content-Type: application/json; charset=UTF-8");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}