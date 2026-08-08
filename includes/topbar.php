<?php
/**
 * Top Navbar Component
 * Notification bell (upcoming/overdue assignments) + user avatar dropdown
 * Requires $conn (config/db.php) and an active session to already be loaded.
 */

$userId = (int) $_SESSION['user_id'];

// Fetch assignments that are overdue or due within the next 3 days, not completed
$notifSql = "SELECT id, title, deadline, status
             FROM assignments
             WHERE user_id = ?
               AND status != 'Completed'
               AND deadline <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
             ORDER BY deadline ASC
             LIMIT 8";
$notifStmt = mysqli_prepare($conn, $notifSql);
mysqli_stmt_bind_param($notifStmt, 'i', $userId);
mysqli_stmt_execute($notifStmt);
$notifResult = mysqli_stmt_get_result($notifStmt);

$notifications = [];
while ($row = mysqli_fetch_assoc($notifResult)) {
    $notifications[] = $row;
}
mysqli_stmt_close($notifStmt);

$notifCount = count($notifications);

// Initials for the avatar (e.g. "Fairooz Maliha" -> "FM")
$displayName = $_SESSION['full_name'] ?? ($_SESSION['user_name'] ?? 'User');
$nameParts   = preg_split('/\s+/', trim($displayName));
$initials    = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
?>

<!-- Top Navbar -->
<header class="top-navbar">

    <!-- Mobile sidebar toggle -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Right side: bell + avatar -->
    <div class="top-navbar-right">

        <!-- Notifications -->
        <div class="dropdown">
            <button class="btn-notification" type="button" id="notifDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <?php if ($notifCount > 0): ?>
                <span class="notif-badge"><?php echo $notifCount; ?></span>
                <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end notif-dropdown" aria-labelledby="notifDropdown">
                <li><h6 class="dropdown-header">Notifications</h6></li>
                <?php if (empty($notifications)): ?>
                <li><span class="dropdown-item-text text-muted small">You're all caught up — nothing due soon.</span></li>
                <?php else: ?>
                    <?php foreach ($notifications as $n): ?>
                    <li>
                        <a class="dropdown-item notif-item" href="../assignment/list.php">
                            <span class="fw-semibold d-block"><?php echo htmlspecialchars($n['title']); ?></span>
                            <span class="small <?php echo isOverdue($n['deadline'], $n['status']) ? 'text-danger' : 'text-muted'; ?>">
                                <?php echo deadlineLabel($n['deadline'], $n['status']); ?>
                            </span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center small" href="../assignment/list.php">View all assignments</a></li>
            </ul>
        </div>

        <!-- User avatar -->
        <div class="dropdown">
            <div class="top-avatar-placeholder" id="avatarDropdown" role="button"
                 data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo htmlspecialchars($displayName); ?>">
                <?php echo htmlspecialchars($initials); ?>
            </div>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="avatarDropdown">
                <li class="px-3 py-2">
                    <span class="fw-semibold d-block"><?php echo htmlspecialchars($displayName); ?></span>
                    <span class="small text-muted"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="../profile/profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>

    </div>

</header>
