<?php
session_start();

// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>Student Management
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=dashboard">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=students">
                            <i class="fas fa-user-graduate me-1"></i>Students
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=courses">
                            <i class="fas fa-book me-1"></i>Courses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=attendance">
                            <i class="fas fa-calendar-check me-1"></i>Attendance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=grades">
                            <i class="fas fa-chart-line me-1"></i>Grades
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=reports">
                            <i class="fas fa-file-alt me-1"></i>Reports
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i><?php echo $_SESSION['user_name']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-2">
                <div class="list-group">
                    <a href="index.php?page=dashboard" class="list-group-item list-group-item-action <?php echo ($_GET['page'] == 'dashboard') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="index.php?page=students" class="list-group-item list-group-item-action <?php echo ($_GET['page'] == 'students') ? 'active' : ''; ?>">
                        <i class="fas fa-user-graduate me-2"></i>Students
                    </a>
                    <a href="index.php?page=courses" class="list-group-item list-group-item-action <?php echo ($_GET['page'] == 'courses') ? 'active' : ''; ?>">
                        <i class="fas fa-book me-2"></i>Courses
                    </a>
                    <a href="index.php?page=attendance" class="list-group-item list-group-item-action <?php echo ($_GET['page'] == 'attendance') ? 'active' : ''; ?>">
                        <i class="fas fa-calendar-check me-2"></i>Attendance
                    </a>
                    <a href="index.php?page=grades" class="list-group-item list-group-item-action <?php echo ($_GET['page'] == 'grades') ? 'active' : ''; ?>">
                        <i class="fas fa-chart-line me-2"></i>Grades
                    </a>
                    <a href="index.php?page=reports" class="list-group-item list-group-item-action <?php echo ($_GET['page'] == 'reports') ? 'active' : ''; ?>">
                        <i class="fas fa-file-alt me-2"></i>Reports
                    </a>
                </div>
            </div>
            <div class="col-md-10">