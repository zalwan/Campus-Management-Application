<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/fpdf.php';

$db = Database::getConnection();
$stmt = $db->query('SELECT l.nip, l.nama, l.kota, l.no_telepon, l.jenis_kelamin, l.tanggal_lahir, c.nama_mata_kuliah
    FROM Dosen l
    JOIN MataKuliah c ON l.kode_mata_kuliah = c.kode
    ORDER BY l.nama');
$lecturers = $stmt->fetchAll();

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Lecturer Report', 0, 1, 'C');
$pdf->Ln(2);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(230, 240, 240);
$pdf->Cell(30, 8, 'NIP', 1, 0, 'L', true);
$pdf->Cell(45, 8, 'Nama', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Kota', 1, 0, 'L', true);
$pdf->Cell(35, 8, 'No Telepon', 1, 0, 'L', true);
$pdf->Cell(22, 8, 'Jenis Kelamin', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Tanggal Lahir', 1, 0, 'L', true);
$pdf->Cell(60, 8, 'Mata Kuliah', 1, 1, 'L', true);

$pdf->SetFont('Arial', '', 9);
foreach ($lecturers as $lecturer) {
    $pdf->Cell(30, 7, $lecturer['nip'], 1);
    $pdf->Cell(45, 7, $lecturer['nama'], 1);
    $pdf->Cell(30, 7, $lecturer['kota'], 1);
    $pdf->Cell(35, 7, $lecturer['no_telepon'], 1);
    $pdf->Cell(22, 7, $lecturer['jenis_kelamin'], 1);
    $pdf->Cell(30, 7, $lecturer['tanggal_lahir'], 1);
    $pdf->Cell(60, 7, $lecturer['nama_mata_kuliah'], 1, 1);
}

$pdf->Output('I', 'lecturer_report.pdf');
exit;
