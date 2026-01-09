<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /courses/index.php');
    exit;
}

$kode = $_POST['kode'] ?? '';
if ($kode === '') {
    header('Location: /courses/index.php?error=Missing kode mata kuliah.');
    exit;
}

$db = Database::getConnection();
try {
    $stmt = $db->prepare('DELETE FROM MataKuliah WHERE kode = :kode');
    $stmt->execute(['kode' => $kode]);
    header('Location: /courses/index.php?success=Mata kuliah deleted successfully.');
    exit;
} catch (PDOException $e) {
    header('Location: /courses/index.php?error=Unable to delete mata kuliah. It may be linked to lecturers.');
    exit;
}
