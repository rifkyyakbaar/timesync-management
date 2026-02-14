<?php
require_once dirname(__DIR__, 2) . '/libraries/fpdf/fpdf.php';
require_once dirname(__DIR__, 2) . '/config/config.php';

if (!isset($_GET['ukm_id'])) {
    echo "UKM tidak ditemukan.";
    exit;
}

$ukm_id = intval($_GET['ukm_id']);

// Ambil data pengurus dari 7 hari terakhir
$sql = "
    SELECT u.nama, u.email, u.username, p.created_at, s.jabatan, s.divisi, 
           p.periode_kepengurusan, p.plaintext_password
    FROM pengurus_ukm p
    JOIN user u ON p.user_id = u.user_id
    JOIN struktur_kepengurusan s ON p.pengurus_id = s.pengurus_id
    WHERE p.ukm_id = ? AND p.created_at >= (NOW() - INTERVAL 7 DAY)
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ukm_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Tidak ada data pengurus baru dalam 7 hari terakhir untuk UKM ini.";
    exit;
}

// Buat PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Daftar Akun Pengurus UKM', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Ln(2);
$pdf->Cell(0, 6, 'UKM ID: ' . $ukm_id, 0, 1);
$pdf->Cell(0, 6, 'Tanggal Cetak: ' . date('d-m-Y H:i:s'), 0, 1);
$pdf->Ln(5);

// Header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Nama', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Email', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Username', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Password', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Jabatan', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Divisi', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Periode', 1, 1, 'C', true);

// Isi tabel
$pdf->SetFont('Arial', '', 9);
$no = 1;
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 8, $no++, 1);
    $pdf->Cell(30, 8, $row['nama'], 1);
    $pdf->Cell(35, 8, $row['email'], 1);
    $pdf->Cell(25, 8, $row['username'], 1);
    $pdf->Cell(25, 8, $row['plaintext_password'] ?? '-', 1);
    $pdf->Cell(25, 8, $row['jabatan'], 1);
    $pdf->Cell(25, 8, $row['divisi'], 1);
    $pdf->Cell(20, 8, $row['periode_kepengurusan'], 1);
    $pdf->Ln();
}

$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 9);
$pdf->MultiCell(0, 6, "Catatan:\nPDF ini hanya dapat diunduh jika data pengurus ditambahkan dalam 7 hari terakhir.\nHarap simpan informasi login dengan baik dan rahasiakan password.");

$pdf->Output('I', 'pengurus_ukm_' . $ukm_id . '.pdf');
exit;
