<?php
session_start();
require '../../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-d');
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-d');

$query_str = "SELECT t.id_transaksi, t.tanggal, u.username, t.total, 
                (SELECT SUM(qty) 
                 FROM transaksi_detail 
                 WHERE transaksi_id = t.id_transaksi) as jml_item 
              FROM transaksi t  
              JOIN user u ON t.user_id = u.id
              WHERE t.tanggal BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'
              ORDER BY t.id_transaksi DESC";

$data_transaksi = mysqli_query($conn, $query_str);

//SUMMARY DATA
$summary_q = mysqli_query($conn, "SELECT COUNT(t.id_transaksi) as total_trx, SUM(t.total) as total_rev, 
                SUM((SELECT SUM(qty) FROM transaksi_detail WHERE transaksi_id = t.id_transaksi)) as total_items
                FROM transaksi t
                WHERE t.tanggal BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'");

$summary = mysqli_fetch_assoc($summary_q);
?>

<?php include '../../../layout/header.php'; ?>
<?php include '../../../layout/sidebar.php'; ?>

<style>
    @media print {
        .no-print {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .content {
            padding: 0 !important;
        }
    }
    .kpi-card {
        transition: transform 0.2s;
        border-left: 5px solid;
    }
    .kpi-card:hover {
        transform: translateY(-5px);
    }
</style>    

<div class="content p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold"><i class="fi fi-sr-stats"></i> Report Penjualan</h4>
        <div class="no-print">
            <a href="print.php?tgl_mulai=<?= $tgl_mulai ?>&tgl_selesai=<?= $tgl_selesai ?>" target="_blank" class="btn btn-outline-primary shadow-sm">
                <i class="fi fi-sr-print"></i> Cetak Report (A4)
            </a>
        </div>
    </div>

    <!-- FILTER SECTION -->
    <div class="card p-4 shadow-sm border-0 mb-4 no-print">
        <form action="" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    <i class="fi fi-sr-filter"></i> Filter
                </button>
                <a href="index.php" class="btn btn-secondary w-100 fw-bold">
                    <i class="fi fi-sr-refresh"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- SUMMARY SECTION -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0 kpi-card" style="border-left-color: #4e73df;">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Transaksi</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($summary['total_trx'] ?? 0) ?> Kali</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0 kpi-card" style="border-left-color: #1cc88a;">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Item</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($summary['total_items'] ?? 0) ?> Pcs</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0 kpi-card" style="border-left-color: #f6c23e;">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pendapatan</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($summary['total_rev'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <!-- DATA TABLE -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-header bg-dark text-white p-3 fw-bold">
            Detail Transaksi:
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" width="50">No</th>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th class="text-center">Jumlah Item</th>
                            <th class="text-end pe-3">Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($data_transaksi) > 0) :
                            while ($t = mysqli_fetch_assoc($data_transaksi)) : ?>
                                <tr>
                                    <td class="ps-3"><?= $no++ ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= $t['id_transaksi'] ?></span></td>
                                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                                    <td><i class="fi fi-sr-user text-muted me-1"></i><?= $t['username'] ?></td>
                                    <td class="text-center"><?= number_format($t['jml_item']) ?></td>
                                    <td class="text-end pe-3 fw-bold">Rp <?= number_format($t['total']) ?></td>
                                </tr>
                            <?php endwhile;
                        else: ?>
                            <tr>
                                <td colspan="6" class="text-center p-5 text-muted">
                                    <i class="fi fi-sr-info display-4 mb-3 d-block"></i>
                                    Tidak ada data transaksi pada periode ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <?php if (mysqli_num_rows($data_transaksi) > 0) : ?>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="4" class="text-end ps-3">GRAND TOTAL:</td>
                                <td class="text-center"><?= number_format($summary['total_items']) ?></td>
                                <td class="text-end pe-3 text-primary h5 fw-bold mb-0">Rp <?= number_format($summary['total_rev']) ?></td>
                            </tr>
                        </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../../../layout/footer.php'; ?>