<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tienda_mvc";

$conn = mysqli_connect($servername, $username, $password, $dbname);
$mysql = new mysqli($servername, $username, $password, $dbname);

if (!$conn) {
    echo("Error: " . mysqli_connect_error());
}
?>