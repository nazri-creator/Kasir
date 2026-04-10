<?php
session_start();
require '../../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

// Get filter parameters
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-d');
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-d');

// Fetch data
$query_str = "SELECT t.id_transaksi, t.tanggal, u.username, t.total, 
              (SELECT SUM(qty) FROM transaksi_detail WHERE transaksi_id = t.id_transaksi) as jml_item
              FROM transaksi t
              JOIN user u ON t.user_id = u.id
              WHERE t.tanggal BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'
              ORDER BY t.id_transaksi DESC";

$data_transaksi = mysqli_query($conn, $query_str);

// Summary Data
$summary_q = mysqli_query($conn, "SELECT COUNT(t.id_transaksi) as total_trx, SUM(t.total) as total_rev, 
                                  SUM((SELECT SUM(qty) FROM transaksi_detail WHERE transaksi_id = t.id_transaksi)) as total_items
                                  FROM transaksi t
                                  WHERE t.tanggal BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'");
$summary = mysqli_fetch_assoc($summary_q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - <?= $tgl_mulai ?>_<?= $tgl_selesai ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }
        @page {
            size: A4;
            margin: 20mm;
        }
        .container {
            width: 100%;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            text-transform: uppercase;
            font-size: 18pt;
        }
        .header p {
            margin: 5px 0;
            font-size: 11pt;
        }
        .info {
            margin-bottom: 20px;
        }
        .info table {
            width: auto;
            border: none;
        }
        .info td {
            padding: 2px 5px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table.data th, table.data td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        table.data th {
            background-color: #f2f2f2 !important;
            -webkit-print-color-adjust: exact;
            text-align: center;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .bold { font-weight: bold; }
        
        .footer {
            margin-top: 50px;
            width: 100%;
        }
        .footer table {
            width: 100%;
        }
        .footer td {
            width: 33%;
            text-align: center;
            vertical-align: bottom;
        }
        .signature-box {
            height: 80px;
        }
        
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        <div class="header">
            <h1>LAPORAN PENJUALAN</h1>
            <h1>SISTEM KASIR</h1>
            <p>Jalan Nama Toko No. 123, Kota Anda</p>
            <p>Telp: (021) 1234567 | Email: info@kasir.com</p>
        </div>

        <div class="info">
            <table>
                <tr>
                    <td><strong>Periode</strong></td>
                    <td>:</td>
                    <td><?= date('d M Y', strtotime($tgl_mulai)) ?> s/d <?= date('d M Y', strtotime($tgl_selesai)) ?></td>
                </tr>
                <tr>
                    <td><strong>Tanggal Cetak</strong></td>
                    <td>:</td>
                    <td><?= date('d M Y H:i:s') ?></td>
                </tr>
            </table>
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th width="30">No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Petugas</th>
                    <th>Jml Item</th>
                    <th>Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while ($t = mysqli_fetch_assoc($data_transaksi)) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $t['id_transaksi'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                    <td><?= $t['username'] ?></td>
                    <td class="text-center"><?= number_format($t['jml_item']) ?></td>
                    <td class="text-right">Rp <?= number_format($t['total']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="bold">
                    <td colspan="4" class="text-right">GRAND TOTAL</td>
                    <td class="text-center"><?= number_format($summary['total_items'] ?? 0) ?></td>
                    <td class="text-right">Rp <?= number_format($summary['total_rev'] ?? 0) ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="footer">
            <table>
                <tr>
                    <td>
                        Disetujui Oleh,<br>
                        <strong>Pimpinan</strong>
                        <div class="signature-box"></div>
                        ( ................................. )
                    </td>
                    <td></td>
                    <td>
                        Dicetak Oleh,<br>
                        <strong>Petugas</strong>
                        <div class="signature-box"></div>
                        ( <?= $_SESSION['username'] ?> )
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()">Cetak Ulang</button>
        <button onclick="window.close()">Tutup Tab</button>
    </div>
</body>
</html>