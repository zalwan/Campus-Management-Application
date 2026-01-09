<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/database.php';

$db = Database::getConnection();
$lecturersCount = (int) $db->query('SELECT COUNT(*) FROM Dosen')->fetchColumn();
$coursesCount = (int) $db->query('SELECT COUNT(*) FROM MataKuliah')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Campus Management</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container">
    <div class="navbar">
        <div class="brand">Campus Management</div>
        <div class="links">
            <a href="/index.php">Dashboard</a>
            <a href="/lecturers/index.php">Lecturers</a>
            <a href="/courses/index.php">Courses</a>
            <a href="/reports/lecturer_report_pdf.php">PDF Report</a>
            <a href="/auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="card">
        <div class="hero">
            <div>
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user']['username']); ?></h1>
                <p>Manage lecturers, courses, and reports in one place.</p>
            </div>
        </div>
    </div>

    <div class="grid two" style="margin-top:20px;">
        <div class="card">
            <h2>Lecturers</h2>
            <p class="small">Total lecturers: <?php echo $lecturersCount; ?></p>
            <div class="actions" style="margin-top:12px;">
                <a class="button" href="/lecturers/index.php">View Lecturers</a>
                <a class="button outline" href="/lecturers/create.php">Add Lecturer</a>
            </div>
        </div>
        <div class="card">
            <h2>Courses</h2>
            <p class="small">Total courses: <?php echo $coursesCount; ?></p>
            <div class="actions" style="margin-top:12px;">
                <a class="button" href="/courses/index.php">View Courses</a>
                <a class="button outline" href="/courses/create.php">Add Course</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
