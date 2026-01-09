<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getConnection();
$kode = $_GET['kode'] ?? '';

$stmt = $db->prepare('SELECT kode, nama_mata_kuliah, jumlah_sks FROM MataKuliah WHERE kode = :kode');
$stmt->execute(['kode' => $kode]);
$course = $stmt->fetch();

if (!$course) {
    header('Location: /courses/index.php?error=Mata kuliah not found.');
    exit;
}

$errors = [];
$values = $course;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['nama_mata_kuliah'] = trim($_POST['nama_mata_kuliah'] ?? '');
    $values['jumlah_sks'] = trim($_POST['jumlah_sks'] ?? '');

    if ($values['nama_mata_kuliah'] === '') {
        $errors[] = 'Nama mata kuliah is required.';
    }
    if ($values['jumlah_sks'] === '' || !ctype_digit($values['jumlah_sks'])) {
        $errors[] = 'Jumlah SKS must be a number.';
    }

    if (!$errors) {
        $update = $db->prepare('UPDATE MataKuliah SET nama_mata_kuliah = :nama, jumlah_sks = :sks WHERE kode = :kode');
        $update->execute([
            'nama' => $values['nama_mata_kuliah'],
            'sks' => (int) $values['jumlah_sks'],
            'kode' => $course['kode'],
        ]);
        header('Location: /courses/index.php?success=Mata kuliah updated successfully.');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Campus Management</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container">
    <div class="navbar">
        <div class="brand">Campus Management</div>
        <div class="links">
            <a href="/index.php">Dashboard</a>
            <a href="/courses/index.php">Courses</a>
            <a href="/auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="card" style="max-width:600px;">
        <h2>Edit Course</h2>
        <?php if ($errors): ?>
            <div class="error">
                <?php echo htmlspecialchars(implode(' ', $errors)); ?>
            </div>
        <?php endif; ?>
        <form method="post" action="/courses/edit.php?kode=<?php echo urlencode($course['kode']); ?>">
            <div class="form-group">
                <label>Kode Mata Kuliah</label>
                <input type="text" value="<?php echo htmlspecialchars($course['kode']); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="nama_mata_kuliah">Nama Mata Kuliah</label>
                <input type="text" id="nama_mata_kuliah" name="nama_mata_kuliah" value="<?php echo htmlspecialchars($values['nama_mata_kuliah']); ?>" required>
            </div>
            <div class="form-group">
                <label for="jumlah_sks">Jumlah SKS</label>
                <input type="number" id="jumlah_sks" name="jumlah_sks" value="<?php echo htmlspecialchars($values['jumlah_sks']); ?>" required min="1" max="6">
            </div>
            <div class="actions">
                <button class="button" type="submit">Update</button>
                <a class="button outline" href="/courses/index.php">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
