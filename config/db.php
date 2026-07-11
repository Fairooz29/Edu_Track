<?php
/**
 * Database Connection (mysqli)
 * Include this file on every page that needs database access
 */

// Database credentials — change these to match your local setup
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'edu_track';

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Use UTF-8 for proper character encoding
mysqli_set_charset($conn, 'utf8mb4');
