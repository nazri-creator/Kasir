<?php
session_start();
require '../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data pembelian
$queryPembelian = mysqli_query($conn, "SELECT transaksi.*, user.username 
                                        FROM transaksi 
                                        JOIN user ON transaksi.user_id = user.id 
                                        WHERE transaksi.id_transaksi = '$id'");
$pembelian = mysqli_fetch_assoc($queryPembelian);

if (!$pembelian) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}
?>

<?php include '../../layout/header.php'; ?>
<?php include '../../layout/sidebar.php'; ?>

<div class="content p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Detail Pembelian: <span class="text-primary">#<?= $id ?></span></h4>
        <a href="index.php" class="btn btn-secondary btn-sm">
            <i class="fi fi-sr-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card p-3 shadow-sm border-0">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="150">Tanggal</th>
                        <td>: <?= date('d/m/Y H:i', strtotime($pembelian['tanggal'])) ?></td>
                    </tr>
                    <tr>
                        <th>Petugas</th>
                        <td>: <?= $pembelian['username'] ?></td>
                    </tr>
                    <tr>
                        <th>Total Bayar</th>
                        <td>: <span class="h5 fw-bold text-success">Rp <?= number_format($pembelian['total']) ?></span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mt-3">
        <div class="card-header bg-dark text-white fw-bold">
            Item yang Dibeli
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Produk</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $queryDetail = mysqli_query($conn, "SELECT transaksi_detail.*, produk.nama_produk, produk.harga_beli 
                                                        FROM transaksi_detail 
                                                        JOIN produk ON transaksi_detail.produk_id = produk.id 
                                                        WHERE transaksi_detail.transaksi_id = '$id'");
                    while ($d = mysqli_fetch_assoc($queryDetail)) :
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $d['nama_produk'] ?></td>
                            <td class="text-end">Rp <?= number_format($d['harga_beli']) ?></td>
                            <td class="text-center"><?= $d['qty'] ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format($d['subtotal']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        <th colspan="4" class="text-end">Total Akhir</th>
                        <th class="text-end h5 text-primary">Rp <?= number_format($pembelian['total']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>