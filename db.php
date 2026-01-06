<?php
$conn = new mysqli("localhost", "root", "", "emergency_db");

if ($conn->connect_error) {
    die("Database Connection Failed");
}
?>