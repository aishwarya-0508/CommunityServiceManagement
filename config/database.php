<?php
/*
----------------------------------------------------
Community Service Activity Management System
Database Connection
----------------------------------------------------
*/

$host = "localhost";
$username = "root";
$password = "";
$database = "community_service_db";

// Create Connection
$conn = new mysqli($host, $username, $password, $database);

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Set Character Encoding
$conn->set_charset("utf8");

// Set Time Zone
date_default_timezone_set("Asia/Kolkata");
?>