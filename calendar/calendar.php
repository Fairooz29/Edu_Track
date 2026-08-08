<?php
/**
 * Calendar Page
 * Shows a monthly calendar with assignment deadlines from the database
 */

require_once '../includes/session.php';
require_once '../config/db.php';
require_once '../includes/helpers.php';

$userId = (int) $_SESSION['user_id'];

// Get month and year from URL (default: current month)
$month = isset($_GET['month']) ? (int) $_GET['month'] : (int) date('n');
$year  = isset($_GET['year'])  ? (int) $_GET['year']  : (int) date('Y');

// Validate month/year range
if ($month < 1)  { $month = 12; $year--; }
if ($month > 12) { $month = 1;  $year++; }

// Previous and next month links
$prevMonth = $month - 1;
$prevYear  = $year;
if ($prevMonth < 1) { $prevMonth = 12; $prevYear--; }

$nextMonth = $month + 1;
$nextYear  = $year;
if ($nextMonth > 12) { $nextMonth = 1; $nextYear++; }

// Calendar calculations
$firstDay     = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth  = (int) date('t', $firstDay);
$startWeekday = (int) date('w', $firstDay); // 0 = Sunday
$monthName    = date('F Y', $firstDay);

// Fetch all assignments for this month
$startDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
$endDate   = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-" . $daysInMonth;

$sql = "SELECT id, title, deadline, priority, status
        FROM assignments
        WHERE user_id = $userId
        AND deadline BETWEEN '$startDate' AND '$endDate'
        ORDER BY deadline ASC";
$result = mysqli_query($conn, $sql);

// Group assignments by day number
$assignmentsByDay = [];
while ($row = mysqli_fetch_assoc($result)) {
    $day = (int) date('j', strtotime($row['deadline']));
    $assignmentsByDay[$day][] = $row;
}

$today     = (int) date('j');
$isCurrent = ((int) date('n') === $month && (int) date('Y') === $year);

$dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendar | EduTrack</title>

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

            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="page-title">Assignment Calendar</h1>
                <p class="page-subtitle">View all your assignment deadlines by month.</p>
            </div>

            <!-- Calendar Card -->
            <div class="dashboard-card">

                <!-- Calendar Navigation + Legend -->
                <div class="calendar-header">
                    <div class="calendar-nav">
                        <a href="calendar.php?month=<?php echo $prevMonth; ?>&year=<?php echo $prevYear; ?>" class="btn-nav">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                        <h2><?php echo $monthName; ?></h2>
                        <a href="calendar.php?month=<?php echo $nextMonth; ?>&year=<?php echo $nextYear; ?>" class="btn-nav">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                        <?php if (!$isCurrent): ?>
                        <a href="calendar.php" class="btn btn-sm btn-outline-primary ms-2" style="border-radius:8px;font-size:0.78rem;">Today</a>
                        <?php endif; ?>
                    </div>
                    <div class="calendar-legend">
                        <span><span class="legend-dot high"></span> High</span>
                        <span><span class="legend-dot medium"></span> Medium</span>
                        <span><span class="legend-dot low"></span> Low</span>
                    </div>
                </div>

                <!-- Calendar Grid -->
                <div class="calendar-grid">

                    <!-- Day name headers -->
                    <?php foreach ($dayNames as $name): ?>
                    <div class="calendar-day-name"><?php echo $name; ?></div>
                    <?php endforeach; ?>

                    <!-- Empty cells before first day -->
                    <?php for ($i = 0; $i < $startWeekday; $i++): ?>
                    <div class="calendar-day empty"></div>
                    <?php endfor; ?>

                    <!-- Day cells -->
                    <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                    <?php
                        $isToday = $isCurrent && ($day === $today);
                        $dayClass = 'calendar-day' . ($isToday ? ' today' : '');
                    ?>
                    <div class="<?php echo $dayClass; ?>">
                        <div class="day-number"><?php echo $day; ?></div>

                        <!-- Assignment events on this day -->
                        <?php if (isset($assignmentsByDay[$day])): ?>
                        <?php foreach ($assignmentsByDay[$day] as $event): ?>
                        <a href="../assignment/edit.php?id=<?php echo (int) $event['id']; ?>"
                           class="calendar-event <?php echo strtolower($event['priority']); ?>"
                           title="<?php echo htmlspecialchars($event['title']); ?>">
                            <?php echo htmlspecialchars($event['title']); ?>
                        </a>
                        <?php endforeach; ?>
                        <?php endif; ?>

                    </div>
                    <?php endfor; ?>

                    <!-- Empty cells after last day to fill grid -->
                    <?php
                    $totalCells = $startWeekday + $daysInMonth;
                    $remaining  = (7 - ($totalCells % 7)) % 7;
                    for ($i = 0; $i < $remaining; $i++):
                    ?>
                    <div class="calendar-day empty"></div>
                    <?php endfor; ?>

                </div>
            </div>

        </main>
    </div>

    <?php include '../includes/footer_scripts.php'; ?>
</body>
</html>
