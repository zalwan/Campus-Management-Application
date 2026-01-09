<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getConnection();
$search = trim($_GET['search'] ?? '');
$params = [];
$sql = 'SELECT l.nip, l.nama, l.kota, l.no_telepon, l.jenis_kelamin, l.tanggal_lahir, l.foto, c.nama_mata_kuliah, c.kode
        FROM Dosen l
        JOIN MataKuliah c ON l.kode_mata_kuliah = c.kode';

if ($search !== '') {
    $sql .= ' WHERE l.nip LIKE :term OR l.nama LIKE :term OR l.kota LIKE :term OR c.nama_mata_kuliah LIKE :term';
    $params['term'] = '%' . $search . '%';
}

$sql .= ' ORDER BY l.nama';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$lecturers = $stmt->fetchAll();

$notice = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturers - Campus Management</title>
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
        <form method="get" action="/lecturers/index.php" class="search-bar">
            <input type="text" name="search" placeholder="Search lecturers" value="<?php echo htmlspecialchars($search); ?>">
            <button class="button" type="submit">Search</button>
            <a class="button outline" href="/lecturers/create.php">Add Lecturer</a>
        </form>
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
                    <th>Foto</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Kota</th>
                    <th>No Telepon</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Mata Kuliah</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$lecturers): ?>
                    <tr>
                        <td colspan="9">No lecturers found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lecturers as $lecturer): ?>
                        <tr>
                            <td>
                                <?php if (!empty($lecturer['foto'])): ?>
                                    <img class="photo-thumb" src="/uploads/<?php echo htmlspecialchars($lecturer['foto']); ?>" alt="Photo">
                                <?php else: ?>
                                    <span class="small">No photo</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($lecturer['nip']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['nama']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['kota']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['no_telepon']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['jenis_kelamin']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['tanggal_lahir']); ?></td>
                            <td><?php echo htmlspecialchars($lecturer['nama_mata_kuliah']); ?></td>
                            <td class="actions">
                                <a class="button outline" href="/lecturers/edit.php?nip=<?php echo urlencode($lecturer['nip']); ?>">Edit</a>
                                <form action="/lecturers/delete.php" method="post" onsubmit="return confirm('Delete this lecturer?');">
                                    <input type="hidden" name="nip" value="<?php echo htmlspecialchars($lecturer['nip']); ?>">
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
