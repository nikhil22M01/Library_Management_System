<?php
/**
 * Database Connection File
 * This file establishes connection to MySQL database
 * Include this file wherever you need database access
 */

// Database configuration
$servername = "localhost";    // XAMPP default server
$username = "root";           // XAMPP default username
$password = "";               // XAMPP default password (empty)
$database = "library_db";     // Our database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character set to utf8 for proper encoding
mysqli_set_charset($conn, "utf8");

// Note: Connection is now available through $conn variable
// Don't close connection here as it's needed in other files
?>
