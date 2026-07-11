<?php
/**
 * Top Navbar Component
 * Search bar, notification bell, and user avatar
 */
?>

<!-- Top Navbar -->
<header class="top-navbar">

    <!-- Mobile sidebar toggle -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Search Bar -->
    <div class="search-bar">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search tasks...">
    </div>

    <!-- Right side: bell + avatar -->
    <div class="top-navbar-right">
        <button class="btn-notification" aria-label="Notifications">
            <i class="bi bi-bell"></i>
        </button>
        <!-- User avatar (replace src with real image later) -->
        <div class="top-avatar-placeholder" title="Alex">A</div>
    </div>

</header>
