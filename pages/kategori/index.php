<?php
session_start();
include '../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_kategori'];
    
    mysqli_query($conn, "INSERT INTO kategori (kategori) VALUES ('$nama')");
    header("Location: index.php");
    exit;
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM KATEGORI WHERE id='$id'");
    header("Location: index.php");
    exit; 

}
?>  

<?php include '../../layout/header.php'; ?>
<?php include '../../layout/sidebar.php'; ?>
    <a data-bs-toggle="collapse" href="#transaksiMenu">
        <i class="fi fi-sr-shopping-cart"></i> Transaksi
    </a>
    <div class="collapse <?= ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'pembelian')) ||
                                ($currentPage == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'penjualan'))
                                ? 'show' : ''; ?>" id="transaksiMenu">
        <a href="transaksi.php">
            <i class="fi fi-sr-dot-circle"></i> Pembelian
        </a>
        <a href="../pages/penjualan/index.php">
            <i class="fi fi-sr-dot-circle"></i> Penjualan
        </a>
    </div>

<div class="content">
    <div class="container-fluid">
        <div class="row">

            <!-- FORM INPUT -->
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        Tambah Kategori
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" required>
                            </div>
                            <button type="submit" name="simpan" class="btn btn-primary w-100">
                                Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- TABEL -->
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        Data Kategori
                    </div>
                    <div class="card-body">
                        <table id="kategoriTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="10%">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $no = 1;
                                    $query = mysqli_query($conn, "SELECT * FROM kategori");
                                    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);

                                    foreach($data as $row):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row ['kategori'] ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row ['id'] ?>"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <a href="index.php?hapus=<?= $row ['id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin mau hapus data ini?')">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>