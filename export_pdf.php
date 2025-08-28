<?php
include 'koneksi.php';
require('fpdf/fpdf.php');

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Keuangan', 0, 1, 'C');
$pdf->Ln(5);

// Tabel Restock (Pengeluaran)
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Pengeluaran (Restock)', 0, 1);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(60, 8, 'Nama Barang', 1);
$pdf->Cell(40, 8, 'Jumlah', 1);
$pdf->Cell(40, 8, 'Harga', 1);
$pdf->Cell(40, 8, 'Tanggal', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);
$restock = $conn->query("SELECT * FROM restock");
$total_pengeluaran = 0;
while ($r = $restock->fetch_assoc()) {
    $pdf->Cell(60, 8, $r['nama_barang'], 1);
    $pdf->Cell(40, 8, $r['jumlah'], 1);
    $pdf->Cell(40, 8, 'Rp '.number_format($r['harga']), 1);
    $pdf->Cell(40, 8, $r['tanggal'], 1);
    $pdf->Ln();
    $total_pengeluaran += $r['jumlah'] * $r['harga'];
}
$pdf->Cell(140, 8, 'Total Pengeluaran', 1);
$pdf->Cell(40, 8, 'Rp '.number_format($total_pengeluaran), 1);
$pdf->Ln(15);

// Tabel Penjualan (Pemasukan)
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Pemasukan (Penjualan)', 0, 1);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(60, 8, 'Nama Barang', 1);
$pdf->Cell(40, 8, 'Jumlah', 1);
$pdf->Cell(40, 8, 'Harga', 1);
$pdf->Cell(40, 8, 'Tanggal', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);
$penjualan = $conn->query("SELECT * FROM penjualan");
$total_pemasukan = 0;
while ($p = $penjualan->fetch_assoc()) {
    $pdf->Cell(60, 8, $p['nama_barang'], 1);
    $pdf->Cell(40, 8, $p['jumlah'], 1);
    $pdf->Cell(40, 8, 'Rp '.number_format($p['harga']), 1);
    $pdf->Cell(40, 8, $p['tanggal'], 1);
    $pdf->Ln();
    $total_pemasukan += $p['jumlah'] * $p['harga'];
}
$pdf->Cell(140, 8, 'Total Pemasukan', 1);
$pdf->Cell(40, 8, 'Rp '.number_format($total_pemasukan), 1);
$pdf->Ln(15);

// Laba / Rugi Bersih
$pdf->SetFont('Arial', 'B', 12);
$laba_bersih = $total_pemasukan - $total_pengeluaran;
$hasil = $laba_bersih >= 0 ? "Laba Bersih" : "Rugi Bersih";
$pdf->Cell(140, 8, $hasil, 1);
$pdf->Cell(40, 8, 'Rp '.number_format($laba_bersih), 1);

$pdf->Output('D', 'laporan_keuangan.pdf');
?>
