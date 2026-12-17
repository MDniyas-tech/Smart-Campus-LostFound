<?php
// Database connection
$servername = "localhost"; // XAMPP MySQL server
$username = "root";        // default XAMPP username
$password = "";            // default XAMPP password is empty
$database = "lostfound";   // your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
