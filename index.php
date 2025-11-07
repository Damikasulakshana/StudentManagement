<?php
require_once 'includes/config.php';
 $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Include header
include_once 'includes/header.php';

// Include the requested page
switch ($page) {
    case 'dashboard':
        include_once 'pages/dashboard.php';
        break;
    case 'students':
        include_once 'pages/students.php';
        break;
    case 'courses':
        include_once 'pages/courses.php';
        break;
    case 'attendance':
        include_once 'pages/attendance.php';
        break;
    case 'grades':
        include_once 'pages/grades.php';
        break;
    case 'reports':
        include_once 'pages/reports.php';
        break;
    default:
        include_once 'pages/dashboard.php';
}

// Include footer
include_once 'includes/footer.php';
?>