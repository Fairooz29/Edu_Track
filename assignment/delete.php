<?php
/**
 * Delete Assignment
 * Removes an assignment from the database
 */

require_once '../includes/session.php';
require_once '../config/db.php';

$userId = (int) $_SESSION['user_id'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    // DELETE only if assignment belongs to the logged-in user
    $sql = "DELETE FROM assignments WHERE id = $id AND user_id = $userId";
    mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) > 0) {
        header('Location: list.php?msg=deleted');
        exit;
    }
}

header('Location: list.php?msg=error');
exit;
