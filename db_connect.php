<?php
// Database connection parameters
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'hustle_d13_admin'); // CHANGE THIS
define('DB_PASSWORD', 'Thanamahalver2*');     // CHANGE THIS
define('DB_NAME', 'hustle_d13_snehasall'); // CHANGE THIS



// Attempt to connect to MySQL database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if($conn === false){
    die("ERROR: Could not connect. " . $conn->connect_error);
}
?>