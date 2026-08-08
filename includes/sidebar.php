<?php
/**
 * Sidebar Navigation Component
 * Light-themed sidebar matching EduTrack dashboard design
 */

// Highlight active nav link based on current page
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Left Sidebar -->
<aside class="sidebar" id="sidebar">

    <!-- Brand + Tagline -->
    <div class="sidebar-brand">
        <div class="sidebar-brand-top">
            <div class="sidebar-brand-icon">
                <i class="bi bi-book-fill"></i>
            </div>
            <span class="sidebar-brand-name">EduTrack</span>
        </div>
        <p class="sidebar-tagline">
            EduTrack represents an organized system for tracking and managing student assignments.
        </p>
    </div>

    <!-- Navigation Links -->
    <nav class="sidebar-nav">
        <a href="../dashboard/dashboard.php"
           class="nav-link <?php echo ($currentPage === 'dashboard.php') ? 'active' : ''; ?>">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="../assignment/list.php"
           class="nav-link <?php echo in_array($currentPage, ['list.php', 'add.php', 'edit.php']) ? 'active' : ''; ?>">
            <i class="bi bi-journal-text"></i> Assignments
        </a>
        <a href="../calendar/calendar.php"
           class="nav-link <?php echo ($currentPage === 'calendar.php') ? 'active' : ''; ?>">
            <i class="bi bi-calendar3"></i> Calendar
        </a>
        <a href="../profile/profile.php" class="nav-link <?php echo ($currentPage === 'profile.php') ? 'active' : ''; ?>">
            <i class="bi bi-person"></i> Profile
        </a>
    </nav>

    <!-- New Assignment Button -->
    <div class="sidebar-footer">
        <a href="../assignment/add.php" class="btn-new-assignment">
            <i class="bi bi-plus-lg"></i> New Assignment
        </a>
    </div>

</aside>
