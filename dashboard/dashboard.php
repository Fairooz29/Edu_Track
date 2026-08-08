<?php
/**
 * Student Dashboard
 * Fetches real statistics and assignments from the database
 */

require_once '../includes/session.php';
require_once '../config/db.php';
require_once '../includes/helpers.php';

$userId   = (int) $_SESSION['user_id'];
$userName = htmlspecialchars($_SESSION['user_name']);

// ---- Dashboard Statistics ----

// Total assignments
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM assignments WHERE user_id = $userId");
$totalAssignments = (int) mysqli_fetch_assoc($result)['total'];

// Completed assignments
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM assignments WHERE user_id = $userId AND status = 'Completed'");
$completedCount = (int) mysqli_fetch_assoc($result)['total'];

// Pending assignments (Not Started + In Progress)
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM assignments WHERE user_id = $userId AND status IN ('Not Started', 'In Progress')");
$pendingCount = (int) mysqli_fetch_assoc($result)['total'];

// High priority assignments (not completed)
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM assignments WHERE user_id = $userId AND priority = 'High' AND status != 'Completed'");
$highPriorityCount = (int) mysqli_fetch_assoc($result)['total'];

// Monthly goal percentage
$goalPercent = $totalAssignments > 0 ? round(($completedCount / $totalAssignments) * 100) : 0;
$goalDegrees = round($goalPercent * 3.6);

// Assignments due this week (Sunday to Saturday)
$result = mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM assignments
    WHERE user_id = $userId
    AND status != 'Completed'
    AND deadline BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
");
$dueThisWeek = (int) mysqli_fetch_assoc($result)['total'];

// Upcoming deadlines (next 3, not completed, ordered by deadline)
$upcomingResult = mysqli_query($conn, "
    SELECT * FROM assignments
    WHERE user_id = $userId AND status != 'Completed'
    ORDER BY deadline ASC
    LIMIT 3
");
$upcomingDeadlines = [];
while ($row = mysqli_fetch_assoc($upcomingResult)) {
    $upcomingDeadlines[] = $row;
}

// Recent activity (last 4 assignments by created_at)
$activityResult = mysqli_query($conn, "
    SELECT * FROM assignments
    WHERE user_id = $userId
    ORDER BY created_at DESC
    LIMIT 4
");
$recentActivity = [];
while ($row = mysqli_fetch_assoc($activityResult)) {
    $recentActivity[] = $row;
}

// Format today's date for header
$todayFormatted = date('l, F j');

// ---- Start Suggestion Logic ----
// Rank all active (non-completed) assignments by urgency (priority + deadline
// proximity) and surface the single most urgent one as a "start this first" tip.
$activeResult = mysqli_query($conn, "
    SELECT * FROM assignments
    WHERE user_id = $userId AND status != 'Completed'
");
$suggestedAssignment = null;
$topScore = -1;
while ($row = mysqli_fetch_assoc($activeResult)) {
    $score = urgencyScore($row['priority'], $row['deadline'], $row['status']);
    if ($score > $topScore) {
        $topScore = $score;
        $suggestedAssignment = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | EduTrack</title>

    <!-- Bootstrap 5 -->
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

            <!-- ===== Welcome Header ===== -->
            <div class="welcome-row">
                <div>
                    <h1 class="page-title">Welcome back, <?php echo $userName; ?></h1>
                    <p class="page-subtitle">You have <?php echo $dueThisWeek; ?> assignment<?php echo $dueThisWeek !== 1 ? 's' : ''; ?> due this week. Stay focused!</p>
                </div>
                <span class="welcome-date"><?php echo $todayFormatted; ?></span>
            </div>

            <!-- ===== Start This First Suggestion ===== -->
            <?php if ($suggestedAssignment): ?>
            <?php
                $sugOverdue = isOverdue($suggestedAssignment['deadline'], $suggestedAssignment['status']);
            ?>
            <div class="dashboard-card suggestion-card mb-4">
                <div class="suggestion-icon <?php echo $sugOverdue ? 'overdue' : ''; ?>">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
                <div class="suggestion-body">
                    <div class="suggestion-label">Start This First</div>
                    <h6 class="suggestion-title"><?php echo htmlspecialchars($suggestedAssignment['title']); ?></h6>
                    <p class="suggestion-desc">
                        <?php echo htmlspecialchars($suggestedAssignment['subject']); ?> &bull;
                        <span class="badge-priority-inline <?php echo strtolower($suggestedAssignment['priority']); ?>">
                            <?php echo strtoupper($suggestedAssignment['priority']); ?>
                        </span> priority &bull;
                        <?php echo deadlineLabel($suggestedAssignment['deadline'], $suggestedAssignment['status']); ?>
                    </p>
                </div>
                <a href="../assignment/edit.php?id=<?php echo $suggestedAssignment['id']; ?>" class="btn btn-primary-custom text-white suggestion-btn">
                    Work on it
                </a>
            </div>
            <?php endif; ?>

            <!-- ===== Stat Cards Row ===== -->
            <div class="row g-3 mb-4">

                <!-- High Priority -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card priority-stat-card">
                        <span class="priority-label high">High</span>
                        <div class="stat-icon-wrap high">
                            <i class="bi bi-exclamation-circle-fill"></i>
                        </div>
                        <div class="stat-number"><?php echo str_pad($highPriorityCount, 2, '0', STR_PAD_LEFT); ?></div>
                        <div class="stat-desc">Critical Deadlines</div>
                        <div class="stat-bar high"></div>
                    </div>
                </div>

                <!-- Pending (shown in Medium card) -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card priority-stat-card">
                        <span class="priority-label medium">Medium</span>
                        <div class="stat-icon-wrap medium">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="stat-number"><?php echo str_pad($pendingCount, 2, '0', STR_PAD_LEFT); ?></div>
                        <div class="stat-desc">Pending Review</div>
                        <div class="stat-bar medium"></div>
                    </div>
                </div>

                <!-- Total assignments (shown in Low card) -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card priority-stat-card">
                        <span class="priority-label low">Low</span>
                        <div class="stat-icon-wrap low">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="stat-number"><?php echo str_pad($totalAssignments, 2, '0', STR_PAD_LEFT); ?></div>
                        <div class="stat-desc">Total Assignments</div>
                        <div class="stat-bar low"></div>
                    </div>
                </div>

                <!-- Monthly Goal (completed / total) -->
                <div class="col-sm-6 col-xl-3">
                    <div class="dashboard-card goal-card">
                        <div class="progress-circle" style="background: conic-gradient(#1d4ed8 0deg <?php echo $goalDegrees; ?>deg, #e2e8f0 <?php echo $goalDegrees; ?>deg 360deg);">
                            <div class="progress-circle-inner">
                                <span class="progress-value"><?php echo $goalPercent; ?>%</span>
                                <span class="progress-sub">DONE</span>
                            </div>
                        </div>
                        <div>
                            <div class="goal-title">Monthly Goal</div>
                            <p class="goal-desc"><?php echo $completedCount; ?> of <?php echo $totalAssignments; ?> tasks completed</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- ===== Bottom Row: Deadlines + Activity ===== -->
            <div class="row g-3">

                <!-- Upcoming Deadlines -->
                <div class="col-lg-7">
                    <div class="dashboard-card">
                        <div class="section-header">
                            <h5 class="section-title">Upcoming Deadlines</h5>
                            <a href="../assignment/list.php" class="section-link">View All</a>
                        </div>

                        <?php if (empty($upcomingDeadlines)): ?>
                        <p class="text-muted mb-0" style="font-size: 0.85rem;">No upcoming deadlines. You're all caught up!</p>
                        <?php else: ?>
                        <?php foreach ($upcomingDeadlines as $index => $item): ?>
                        <?php
                            $overdue = isOverdue($item['deadline'], $item['status']);
                            $dueSoon = !$overdue && strtotime($item['deadline']) <= strtotime('+2 days');
                        ?>
                        <div class="deadline-card">
                            <div class="deadline-icon <?php echo deadlineIconClass($index); ?>">
                                <i class="bi <?php echo deadlineIcon($index); ?>"></i>
                            </div>
                            <div class="deadline-info">
                                <h6><?php echo htmlspecialchars($item['title']); ?></h6>
                                <small><?php echo htmlspecialchars($item['subject']); ?> &bull; <?php echo deadlineLabel($item['deadline'], $item['status']); ?></small>
                            </div>
                            <div class="deadline-action">
                                <?php if ($overdue): ?>
                                <span class="badge-overdue">OVERDUE</span>
                                <?php elseif ($dueSoon): ?>
                                <span class="badge-soon">SOON</span>
                                <?php else: ?>
                                <div class="deadline-mini-bar">
                                    <div class="fill" style="width: <?php echo $item['status'] === 'In Progress' ? '50' : '20'; ?>%;"></div>
                                </div>
                                <?php endif; ?>
                                <button class="deadline-menu" aria-label="More options">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="col-lg-5">
                    <div class="dashboard-card h-100">
                        <div class="section-header">
                            <h5 class="section-title">Recent Activity</h5>
                        </div>

                        <div class="activity-timeline">

                            <?php if (empty($recentActivity)): ?>
                            <p class="text-muted" style="font-size: 0.85rem;">No recent activity yet.</p>
                            <?php else: ?>
                            <?php foreach ($recentActivity as $item): ?>
                            <?php
                                $overdue   = isOverdue($item['deadline'], $item['status']);
                                $dotClass  = activityDotClass($item['status'], $overdue);
                                $actTitle  = $item['status'] === 'Completed' ? 'Assignment Completed' : 'Assignment Added';
                            ?>
                            <div class="activity-item">
                                <div class="activity-dot <?php echo $dotClass; ?>"></div>
                                <div class="activity-title"><?php echo $actTitle; ?></div>
                                <p class="activity-desc"><?php echo htmlspecialchars($item['title']); ?> &bull; <?php echo timeAgo($item['created_at']); ?></p>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>

                        </div>

                        <!-- Study Group Active (static UI element from design) -->
                        <div class="study-group">
                            <div class="study-group-label">Study Group Active</div>
                            <div class="study-group-avatars">
                                <div class="avatar a1">J</div>
                                <div class="avatar a2">M</div>
                                <div class="avatar a3">S</div>
                                <div class="avatar a4">K</div>
                                <div class="avatar avatar-more">+4</div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </main>
    </div>

    <?php include '../includes/footer_scripts.php'; ?>
</body>
</html>
