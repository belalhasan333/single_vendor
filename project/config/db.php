<?php
$servername = "localhost";  // usually localhost
$username   = "root";       // default Laragon username
$password   = "";           // default Laragon password is empty
$dbname     = "ecommerce";  // must match the database you created

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
