<?php
/**
 * Session guard
 * Starts the session and redirects to login if the user isn't authenticated.
 * Include this at the top of every protected page (dashboard, assignment, calendar).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: /Edu_Track/login.php');
    exit();
}
