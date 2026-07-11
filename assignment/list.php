<?php
/**
 * Assignment List Page
 * Fetches and displays all assignments from the database
 */

require_once '../includes/session.php';
require_once '../config/db.php';
require_once '../includes/helpers.php';

$userId = (int) $_SESSION['user_id'];

// Flash messages from redirect
$successMessage = '';
$errorMessage   = '';
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added')     $successMessage = 'Assignment added successfully!';
    if ($_GET['msg'] === 'updated')   $successMessage = 'Assignment updated successfully!';
    if ($_GET['msg'] === 'deleted')   $successMessage = 'Assignment deleted successfully!';
    if ($_GET['msg'] === 'completed') $successMessage = 'Assignment marked as completed!';
    if ($_GET['msg'] === 'error')     $errorMessage   = 'Something went wrong. Please try again.';
}

// Fetch all assignments for the logged-in user
$sql = "SELECT * FROM assignments WHERE user_id = $userId ORDER BY deadline ASC";
$result      = mysqli_query($conn, $sql);
$assignments = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $assignments[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments | EduTrack</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-wrapper">

        <?php include '../includes/topbar.php'; ?>

        <!-- Main Content -->
        <main class="page-content">

            <!-- Page Header with Add Button -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="page-title mb-0">Assignment Manager</h1>
                    <p class="page-subtitle mb-0">Manage and track all your assignments.</p>
                </div>
                <a href="add.php" class="btn btn-primary-custom text-white">
                    <i class="bi bi-plus-lg"></i> Add Assignment
                </a>
            </div>

            <!-- Success / Error Alerts -->
            <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($successMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Assignments Table -->
            <div class="table-card">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($assignments)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No assignments found. <a href="add.php">Add your first assignment</a>.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($assignments as $assignment): ?>
                            <tr>
                                <!-- Title -->
                                <td class="fw-semibold"><?php echo htmlspecialchars($assignment['title']); ?></td>

                                <!-- Subject -->
                                <td><?php echo htmlspecialchars($assignment['subject']); ?></td>

                                <!-- Deadline -->
                                <td>
                                    <i class="bi bi-calendar3 text-muted"></i>
                                    <?php echo formatDate($assignment['deadline']); ?>
                                </td>

                                <!-- Status -->
                                <td>
                                    <span class="badge-status <?php echo statusClass($assignment['status']); ?>">
                                        <?php echo htmlspecialchars($assignment['status']); ?>
                                    </span>
                                </td>

                                <!-- Priority -->
                                <td>
                                    <span class="badge-priority <?php echo priorityClass($assignment['priority']); ?>">
                                        <?php echo htmlspecialchars($assignment['priority']); ?>
                                    </span>
                                </td>

                                <!-- Actions: Complete, Edit & Delete -->
                                <td class="text-center">
                                    <?php if ($assignment['status'] !== 'Completed'): ?>
                                    <a href="complete.php?id=<?php echo (int) $assignment['id']; ?>"
                                       class="btn btn-outline-success btn-action me-1"
                                       title="Mark as Completed"
                                       onclick="return confirm('Mark this assignment as completed?');">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                    <?php endif; ?>
                                    <a href="edit.php?id=<?php echo (int) $assignment['id']; ?>"
                                       class="btn btn-outline-primary btn-action me-1"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo (int) $assignment['id']; ?>"
                                       class="btn btn-outline-danger btn-action"
                                       title="Delete"
                                       onclick="return confirm('Are you sure you want to delete this assignment?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <?php include '../includes/footer_scripts.php'; ?>
</body>
</html>
