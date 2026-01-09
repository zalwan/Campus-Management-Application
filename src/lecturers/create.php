<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

$db = Database::getConnection();
$courses = $db->query('SELECT kode, nama_mata_kuliah FROM MataKuliah ORDER BY nama_mata_kuliah')->fetchAll();

$errors = [];
$values = [
    'nip' => '',
    'nama' => '',
    'alamat' => '',
    'kota' => '',
    'no_telepon' => '',
    'jenis_kelamin' => '',
    'tanggal_lahir' => '',
    'kode_mata_kuliah' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    if ($values['nip'] === '') {
        $errors[] = 'NIP is required.';
    }
    if ($values['nama'] === '') {
        $errors[] = 'Nama is required.';
    }
    if ($values['alamat'] === '') {
        $errors[] = 'Alamat is required.';
    }
    if ($values['kota'] === '') {
        $errors[] = 'Kota is required.';
    }
    if ($values['no_telepon'] === '') {
        $errors[] = 'No telepon is required.';
    }
    if (!in_array($values['jenis_kelamin'], ['Male', 'Female'], true)) {
        $errors[] = 'Jenis kelamin is required.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $values['tanggal_lahir']);
    if (!$date || $date->format('Y-m-d') !== $values['tanggal_lahir']) {
        $errors[] = 'Tanggal lahir is invalid.';
    }
    if ($values['kode_mata_kuliah'] === '') {
        $errors[] = 'Mata kuliah is required.';
    }

    $fotoName = null;
    if (!empty($_FILES['foto']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $fileInfo = pathinfo($_FILES['foto']['name']);
        $ext = strtolower($fileInfo['extension'] ?? '');
        if (!in_array($ext, $allowed, true)) {
            $errors[] = 'Foto must be JPG or PNG.';
        } elseif ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Foto upload failed.';
        } else {
            $check = getimagesize($_FILES['foto']['tmp_name']);
            if ($check === false) {
                $errors[] = 'Uploaded file is not a valid image.';
            }
        }
    }

    if (!$errors) {
        if (!empty($_FILES['foto']['name'])) {
            $uploadDir = __DIR__ . '/../uploads/';
            $fotoName = uniqid('dosen_', true) . '.' . $ext;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $uploadDir . $fotoName)) {
                $errors[] = 'Unable to save foto.';
            }
        }
    }

    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO Dosen (nip, nama, alamat, kota, no_telepon, jenis_kelamin, tanggal_lahir, kode_mata_kuliah, foto)
            VALUES (:nip, :nama, :alamat, :kota, :no_telepon, :jenis_kelamin, :tanggal_lahir, :kode_mata_kuliah, :foto)');
        try {
            $stmt->execute([
                'nip' => $values['nip'],
                'nama' => $values['nama'],
                'alamat' => $values['alamat'],
                'kota' => $values['kota'],
                'no_telepon' => $values['no_telepon'],
                'jenis_kelamin' => $values['jenis_kelamin'],
                'tanggal_lahir' => $values['tanggal_lahir'],
                'kode_mata_kuliah' => $values['kode_mata_kuliah'],
                'foto' => $fotoName,
            ]);
            header('Location: /lecturers/index.php?success=Lecturer created successfully.');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'NIP already exists.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Lecturer - Campus Management</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="container">
    <div class="navbar">
        <div class="brand">Campus Management</div>
        <div class="links">
            <a href="/index.php">Dashboard</a>
            <a href="/lecturers/index.php">Lecturers</a>
            <a href="/auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="card" style="max-width:700px;">
        <h2>Add Lecturer</h2>
        <?php if ($errors): ?>
            <div class="error">
                <?php echo htmlspecialchars(implode(' ', $errors)); ?>
            </div>
        <?php endif; ?>
        <form method="post" action="/lecturers/create.php" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nip">NIP</label>
                <input type="text" id="nip" name="nip" value="<?php echo htmlspecialchars($values['nip']); ?>" required>
            </div>
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($values['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($values['alamat']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="kota">Kota</label>
                <input type="text" id="kota" name="kota" value="<?php echo htmlspecialchars($values['kota']); ?>" required>
            </div>
            <div class="form-group">
                <label for="no_telepon">No Telepon</label>
                <input type="text" id="no_telepon" name="no_telepon" value="<?php echo htmlspecialchars($values['no_telepon']); ?>" required>
            </div>
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">Select gender</option>
                    <option value="Male" <?php echo $values['jenis_kelamin'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo $values['jenis_kelamin'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($values['tanggal_lahir']); ?>" required>
            </div>
            <div class="form-group">
                <label for="kode_mata_kuliah">Mata Kuliah</label>
                <select id="kode_mata_kuliah" name="kode_mata_kuliah" required>
                    <option value="">Select course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo htmlspecialchars($course['kode']); ?>" <?php echo $values['kode_mata_kuliah'] === $course['kode'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['nama_mata_kuliah']); ?> (<?php echo htmlspecialchars($course['kode']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="foto">Foto (JPG/PNG)</label>
                <input type="file" id="foto" name="foto" accept="image/*">
            </div>
            <div class="actions">
                <button class="button" type="submit">Save</button>
                <a class="button outline" href="/lecturers/index.php">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
