<?php
/**
 * Add Assignment Page
 * Inserts a new assignment into the database
 */

require_once '../includes/session.php';
require_once '../config/db.php';
require_once '../includes/helpers.php';

$userId         = (int) $_SESSION['user_id'];
$successMessage = '';
$errorMessage   = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect and validate form data
    $title       = cleanInput($conn, $_POST['title'] ?? '');
    $subject     = cleanInput($conn, $_POST['subject'] ?? '');
    $description = cleanInput($conn, $_POST['description'] ?? '');
    $deadline    = cleanInput($conn, $_POST['deadline'] ?? '');
    $status      = cleanInput($conn, $_POST['status'] ?? '');
    $priority    = cleanInput($conn, $_POST['priority'] ?? '');

    // Allowed values for ENUM fields
    $allowedStatus   = ['Not Started', 'In Progress', 'Completed'];
    $allowedPriority = ['High', 'Medium', 'Low'];

    // Basic validation
    if (empty($title) || empty($subject) || empty($deadline) || empty($status) || empty($priority)) {
        $errorMessage = 'Please fill in all required fields.';
    } elseif (!in_array($status, $allowedStatus) || !in_array($priority, $allowedPriority)) {
        $errorMessage = 'Invalid status or priority selected.';
    } else {
        // INSERT query using prepared statement
        $sql  = "INSERT INTO assignments (user_id, title, subject, description, deadline, priority, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'issssss', $userId, $title, $subject, $description, $deadline, $priority, $status);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: list.php?msg=added');
                exit;
            } else {
                $errorMessage = 'Failed to save assignment. Please try again.';
            }
            mysqli_stmt_close($stmt);
        } else {
            $errorMessage = 'Database error. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Assignment | EduTrack</title>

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

            <!-- Page Header -->
            <div class="mb-4">
                <a href="list.php" class="text-decoration-none text-muted" style="font-size: 0.85rem;">
                    <i class="bi bi-arrow-left"></i> Back to Assignments
                </a>
                <h1 class="page-title mt-2">Add New Assignment</h1>
                <p class="page-subtitle">Fill in the details below to create a new assignment.</p>
            </div>

            <!-- Error Alert -->
            <?php if ($errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($errorMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Add Assignment Form -->
            <div class="form-card">
                <form method="POST" action="add.php">

                    <!-- Assignment Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Assignment Title</label>
                        <input type="text"
                               class="form-control"
                               id="title"
                               name="title"
                               placeholder="e.g. Database Design Report"
                               value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                               required>
                    </div>

                    <!-- Subject -->
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject / Course</label>
                        <input type="text"
                               class="form-control"
                               id="subject"
                               name="subject"
                               placeholder="e.g. CSE 430"
                               value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>"
                               required>
                    </div>

                    <!-- Deadline -->
                    <div class="mb-3">
                        <label for="deadline" class="form-label">Deadline</label>
                        <input type="date"
                               class="form-control"
                               id="deadline"
                               name="deadline"
                               value="<?php echo htmlspecialchars($_POST['deadline'] ?? ''); ?>"
                               required>
                    </div>

                    <!-- Status & Priority (side by side) -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="" disabled <?php echo empty($_POST['status']) ? 'selected' : ''; ?>>Select status</option>
                                <option value="Not Started" <?php echo (($_POST['status'] ?? '') === 'Not Started') ? 'selected' : ''; ?>>Not Started</option>
                                <option value="In Progress" <?php echo (($_POST['status'] ?? '') === 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Completed" <?php echo (($_POST['status'] ?? '') === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Priority</label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="" disabled <?php echo empty($_POST['priority']) ? 'selected' : ''; ?>>Select priority</option>
                                <option value="High" <?php echo (($_POST['priority'] ?? '') === 'High') ? 'selected' : ''; ?>>High</option>
                                <option value="Medium" <?php echo (($_POST['priority'] ?? '') === 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                <option value="Low" <?php echo (($_POST['priority'] ?? '') === 'Low') ? 'selected' : ''; ?>>Low</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description (optional) -->
                    <div class="mb-4">
                        <label for="description" class="form-label">Description <span class="text-muted">(optional)</span></label>
                        <textarea class="form-control"
                                  id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Add any notes or details about this assignment..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>

                    <!-- Form Buttons -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-custom text-white">
                            <i class="bi bi-plus-lg"></i> Add Assignment
                        </button>
                        <a href="list.php" class="btn btn-outline-secondary" style="border-radius: 8px;">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

        </main>
    </div>

    <?php include '../includes/footer_scripts.php'; ?>
</body>
</html>
