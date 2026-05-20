<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "online_food_blog";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
     die("DB connection failed");
}

?>