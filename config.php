<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "tutorial";

$con = mysqli_connect($host, $user, $password, $dbname);

if (!$con) {
    die("Database connection failed.");
}

mysqli_set_charset($con, "utf8mb4");
