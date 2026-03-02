<?php
$conn = new mysqli("localhost", "root", "", "market_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>