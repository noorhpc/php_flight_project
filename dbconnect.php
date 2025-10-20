<?php
$servername = "localhost";
$username   = "root";       // apna MySQL username
$password   = "";           // agar password hai to yahan likhen
$dbname     = "flight_db";  // database name

$connection = new mysqli($servername, $username, $password, $dbname);

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);

}
?>
