<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getConnection();
$search = trim($_GET['search'] ?? '');
$params = [];
$sql = 'SELECT kode, nama_mata_kuliah, jumlah_sks FROM MataKuliah';

if ($search !== '') {
    $sql .= ' WHERE kode LIKE :term OR nama_mata_kuliah LIKE :term';
    $params['term'] = '%' . $search . '%';
}

$sql .= ' ORDER BY kode';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$courses = $stmt->fetchAll();

$notice = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - Campus Management</title>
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
        <div class="search-bar">
            <form method="get" action="/courses/index.php" class="search-bar">
                <input type="text" name="search" placeholder="Search courses" value="<?php echo htmlspecialchars($search); ?>">
                <button class="button" type="submit">Search</button>
                <a class="button outline" href="/courses/create.php">Add Course</a>
            </form>
        </div>
    </div>

    <?php if ($notice): ?>
        <div class="notice" style="margin-top:16px;"><?php echo htmlspecialchars($notice); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error" style="margin-top:16px;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card" style="margin-top:16px;">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>Jumlah SKS</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$courses): ?>
                    <tr>
                        <td colspan="4">No courses found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['kode']); ?></td>
                            <td><?php echo htmlspecialchars($course['nama_mata_kuliah']); ?></td>
                            <td><?php echo htmlspecialchars($course['jumlah_sks']); ?></td>
                            <td class="actions">
                                <a class="button outline" href="/courses/edit.php?kode=<?php echo urlencode($course['kode']); ?>">Edit</a>
                                <form action="/courses/delete.php" method="post" onsubmit="return confirm('Delete this course?');">
                                    <input type="hidden" name="kode" value="<?php echo htmlspecialchars($course['kode']); ?>">
                                    <button class="button danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
