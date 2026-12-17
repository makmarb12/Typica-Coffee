<?php
function getDBConnection() {
    $host = 'localhost';
    $user = 'root';
    $pass = ''; // እንደ ኮምፒውተርህ ሊለያይ ይችላል
    $db   = 'typica_coffee_db';

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Database error: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>