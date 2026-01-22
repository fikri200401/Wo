<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wedding_organizer');

// Create connection
function getConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        
        // Set timezone MySQL ke WIB (GMT+7)
        $conn->query("SET time_zone = '+07:00'");
    }
    
    return $conn;
}

// Close connection
function closeConnection() {
    $conn = getConnection();
    if ($conn) {
        $conn->close();
    }
}
?>
