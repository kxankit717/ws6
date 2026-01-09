<?php
$host = "localhost";
$dbname = "np03CS4S250096";
$username = "np03CS4S250096";     // change if needed
$password = "jm32GnPzvk";         // change if needed

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Database connected successfully";
} 
catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

