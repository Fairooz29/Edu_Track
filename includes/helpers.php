<?php
/**
 * Shared helper functions used across EduTrack pages
 */

/**
 * Return CSS class for priority badge
 */
function priorityClass($priority)
{
    switch (strtolower($priority)) {
        case 'high':   return 'badge-high';
        case 'medium': return 'badge-medium';
        case 'low':    return 'badge-low';
        default:       return '';
    }
}

/**
 * Return CSS class for status badge
 */
function statusClass($status)
{
    switch (strtolower($status)) {
        case 'completed':   return 'badge-completed';
        case 'in progress': return 'badge-inprogress';
        case 'not started': return 'badge-notstarted';
        default:            return 'badge-notstarted';
    }
}

/**
 * Format a date string for display (e.g. Jul 14, 2026)
 */
function formatDate($dateStr)
{
    return date('M j, Y', strtotime($dateStr));
}

/**
 * Check if assignment deadline has passed and is not completed
 */
function isOverdue($deadline, $status)
{
    return ($status !== 'Completed' && strtotime($deadline) < strtotime('today'));
}

/**
 * Human-readable time until deadline
 */
function deadlineLabel($deadline, $status)
{
    if ($status === 'Completed') {
        return 'Completed';
    }

    $today    = strtotime('today');
    $due      = strtotime($deadline);
    $diffDays = (int) round(($due - $today) / 86400);

    if ($diffDays < 0) {
        return 'Overdue by ' . abs($diffDays) . ' day' . (abs($diffDays) !== 1 ? 's' : '');
    }
    if ($diffDays === 0) {
        return 'Due today';
    }
    if ($diffDays === 1) {
        return 'Due tomorrow';
    }
    return 'Due in ' . $diffDays . ' days';
}

/**
 * Icon color class for deadline cards (cycles pink, yellow, blue)
 */
function deadlineIconClass($index)
{
    $classes = ['pink', 'yellow', 'blue'];
    return $classes[$index % 3];
}

/**
 * Icon for deadline cards
 */
function deadlineIcon($index)
{
    $icons = ['bi-eyedropper', 'bi-book', 'bi-code-slash'];
    return $icons[$index % 3];
}

/**
 * Activity dot color based on assignment status
 */
function activityDotClass($status, $isOverdue)
{
    if ($status === 'Completed') {
        return 'blue';
    }
    if ($isOverdue) {
        return 'red';
    }
    if ($status === 'In Progress') {
        return 'orange';
    }
    return 'grey';
}

/**
 * Relative time from created_at timestamp
 */
function timeAgo($datetime)
{
    $time  = strtotime($datetime);
    $diff  = time() - $time;

    if ($diff < 3600) {
        $mins = max(1, floor($diff / 60));
        return $mins . 'm ago';
    }
    if ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . 'h ago';
    }
    if ($diff < 172800) {
        return 'Yesterday';
    }
    return date('M j, Y', $time);
}

/**
 * Sanitize user input
 */
function cleanInput($conn, $value)
{
    return mysqli_real_escape_string($conn, trim($value));
}

/**
 * Compute an urgency score for an assignment, combining priority and
 * how close (or overdue) the deadline is. Higher score = more urgent.
 *
 * Overdue items always outrank non-overdue items. Among overdue items,
 * higher priority and longer overdue time push the score up. Among
 * upcoming items, higher priority and a closer deadline push it up.
 */
function urgencyScore($priority, $deadline, $status)
{
    if ($status === 'Completed') {
        return -1; // never suggest a completed assignment
    }

    $priorityWeight = ['High' => 3, 'Medium' => 2, 'Low' => 1];
    $weight = $priorityWeight[$priority] ?? 1;

    $today    = strtotime('today');
    $due      = strtotime($deadline);
    $diffDays = (int) round(($due - $today) / 86400);

    if ($diffDays < 0) {
        // Overdue: base score of 1000 keeps these above all upcoming items
        $overdueDays = abs($diffDays);
        return 1000 + ($weight * 50) + min($overdueDays, 100);
    }

    // Upcoming: closer deadlines and higher priority score higher.
    // +1 avoids division by zero for items due today.
    return ($weight * 100) / ($diffDays + 1);
}
