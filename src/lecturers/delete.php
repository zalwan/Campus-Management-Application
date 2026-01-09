<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /lecturers/index.php');
    exit;
}

$nip = $_POST['nip'] ?? '';
if ($nip === '') {
    header('Location: /lecturers/index.php?error=Missing NIP.');
    exit;
}

$db = Database::getConnection();
$stmt = $db->prepare('SELECT foto FROM Dosen WHERE nip = :nip');
$stmt->execute(['nip' => $nip]);
$lecturer = $stmt->fetch();

if (!$lecturer) {
    header('Location: /lecturers/index.php?error=Lecturer not found.');
    exit;
}

$delete = $db->prepare('DELETE FROM Dosen WHERE nip = :nip');
$delete->execute(['nip' => $nip]);

if (!empty($lecturer['foto'])) {
    $path = __DIR__ . '/../uploads/' . $lecturer['foto'];
    if (is_file($path)) {
        unlink($path);
    }
}

header('Location: /lecturers/index.php?success=Lecturer deleted successfully.');
exit;
