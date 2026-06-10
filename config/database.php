<?php
$host = "localhost";
$user = "root";
$password = "";        // XAMPP/WAMP default is empty; change if yours is different
$database = "crud_app";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
