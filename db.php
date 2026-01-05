<?php
$conn = new mysqli("localhost", "np03cs4s240101", "ri7FJXd6EI", "np03cs4s240101");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
