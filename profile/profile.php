<?php
/**
 * Profile Page
 * View and update account details (full name, email) for the logged-in user.
 */

require_once '../includes/session.php';
require_once '../config/db.php';
require_once '../includes/helpers.php';

$userId = (int) $_SESSION['user_id'];

$successMessage = '';
$errorMessage   = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if ($fullName === '' || $email === '') {
        $errorMessage = 'Full name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Please enter a valid email address.';
    } else {
        // Make sure the email isn't already used by another account
        $checkSql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);
        mysqli_stmt_bind_param($checkStmt, 'si', $email, $userId);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $errorMessage = 'That email is already in use by another account.';
        } else {
            $updateSql  = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
            $updateStmt = mysqli_prepare($conn, $updateSql);
            mysqli_stmt_bind_param($updateStmt, 'ssi', $fullName, $email, $userId);

            if (mysqli_stmt_execute($updateStmt)) {
                // Keep session in sync with the new values
                $_SESSION['full_name'] = $fullName;
                $_SESSION['user_name'] = $fullName;
                $_SESSION['email']     = $email;
                $successMessage = 'Profile updated successfully!';
            } else {
                $errorMessage = 'Something went wrong. Please try again.';
            }
            mysqli_stmt_close($updateStmt);
        }
        mysqli_stmt_close($checkStmt);
    }
}

// Fetch current user details
$sql  = "SELECT full_name, student_id, email FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | EduTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main-wrapper">
        <?php include '../includes/topbar.php'; ?>

        <main class="page-content">

            <div class="mb-4">
                <h1 class="page-title mb-0">Profile</h1>
                <p class="page-subtitle mb-0">View and update your account details.</p>
            </div>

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

            <div class="table-card" style="max-width: 520px;">
                <div class="p-4">
                    <form method="POST" action="profile.php">

                        <div class="mb-3">
                            <label class="form-label small text-muted">Student ID</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['student_id']); ?>" disabled>
                            <div class="form-text">Student ID cannot be changed.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Full Name</label>
                            <input type="text" name="full_name" class="form-control"
                                   value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-muted">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary-custom text-white">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <?php include '../includes/footer_scripts.php'; ?>
</body>
</html>
