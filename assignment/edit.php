<?php
/**
 * Edit Assignment Page
 * Updates an existing assignment in the database
 */

require_once '../includes/session.php';
require_once '../config/db.php';
require_once '../includes/helpers.php';

$userId = (int) $_SESSION['user_id'];
$id     = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$errorMessage = '';

// Fetch existing assignment (must belong to logged-in user)
$sql  = "SELECT * FROM assignments WHERE id = $id AND user_id = $userId LIMIT 1";
$result = mysqli_query($conn, $sql);
$assignment = mysqli_fetch_assoc($result);

if (!$assignment) {
    header('Location: list.php?msg=error');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = cleanInput($conn, $_POST['title'] ?? '');
    $subject     = cleanInput($conn, $_POST['subject'] ?? '');
    $description = cleanInput($conn, $_POST['description'] ?? '');
    $deadline    = cleanInput($conn, $_POST['deadline'] ?? '');
    $status      = cleanInput($conn, $_POST['status'] ?? '');
    $priority    = cleanInput($conn, $_POST['priority'] ?? '');

    $allowedStatus   = ['Not Started', 'In Progress', 'Completed'];
    $allowedPriority = ['High', 'Medium', 'Low'];

    if (empty($title) || empty($subject) || empty($deadline) || empty($status) || empty($priority)) {
        $errorMessage = 'Please fill in all required fields.';
    } elseif (!in_array($status, $allowedStatus) || !in_array($priority, $allowedPriority)) {
        $errorMessage = 'Invalid status or priority selected.';
    } else {
        // UPDATE query using prepared statement
        $sql  = "UPDATE assignments
                 SET title = ?, subject = ?, description = ?, deadline = ?, priority = ?, status = ?
                 WHERE id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssssssii', $title, $subject, $description, $deadline, $priority, $status, $id, $userId);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: list.php?msg=updated');
                exit;
            } else {
                $errorMessage = 'Failed to update assignment. Please try again.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $errorMessage = 'Database error. Please try again.';
        }
    }

    // Refresh assignment data after failed submit
    $assignment['title']       = $title;
    $assignment['subject']     = $subject;
    $assignment['description'] = $description;
    $assignment['deadline']    = $deadline;
    $assignment['status']      = $status;
    $assignment['priority']    = $priority;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Assignment | EduTrack</title>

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

        <main class="page-content">

            <!-- Page Header -->
            <div class="mb-4">
                <a href="list.php" class="text-decoration-none text-muted" style="font-size: 0.85rem;">
                    <i class="bi bi-arrow-left"></i> Back to Assignments
                </a>
                <h1 class="page-title mt-2">Edit Assignment</h1>
                <p class="page-subtitle">Update the details below.</p>
            </div>

            <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Edit Form -->
            <div class="form-card">
                <form method="POST" action="edit.php?id=<?php echo $id; ?>">

                    <div class="mb-3">
                        <label for="title" class="form-label">Assignment Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                               value="<?php echo htmlspecialchars($assignment['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject / Course</label>
                        <input type="text" class="form-control" id="subject" name="subject"
                               value="<?php echo htmlspecialchars($assignment['subject']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date" class="form-control" id="deadline" name="deadline"
                               value="<?php echo htmlspecialchars($assignment['deadline']); ?>" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="Not Started" <?php echo $assignment['status'] === 'Not Started' ? 'selected' : ''; ?>>Not Started</option>
                                <option value="In Progress" <?php echo $assignment['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Completed" <?php echo $assignment['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="High" <?php echo $assignment['priority'] === 'High' ? 'selected' : ''; ?>>High</option>
                                <option value="Medium" <?php echo $assignment['priority'] === 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="Low" <?php echo $assignment['priority'] === 'Low' ? 'selected' : ''; ?>>Low</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Description <span class="text-muted">(optional)</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($assignment['description']); ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom text-white">
                            <i class="bi bi-save"></i> Save Changes
                        </button>
                        <a href="list.php" class="btn btn-outline-secondary" style="border-radius: 8px;">Cancel</a>
                    </div>

                </form>
            </div>

        </main>
    </div>

    <?php include '../includes/footer_scripts.php'; ?>
</body>
</html>
