<?php
session_start();
require '../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: produk.php");
    exit;
}

/* ================================
   UPDATE PRODUK
================================ */
if (isset($_POST['update'])) {

    $nama      = $_POST['nama_produk'];
    $kategori  = $_POST['kategori_id'];
    $hargaBeli = $_POST['harga_beli'];
    $hargaJual = $_POST['harga_jual'];
    $stok      = $_POST['stok'];

    mysqli_query($conn, "UPDATE produk SET
        nama_produk='$nama',
        kategori_id='$kategori',
        harga_beli='$hargaBeli',
        harga_jual='$hargaJual',
        stok='$stok'
        WHERE id='$id'");

    header("Location: index.php");
    exit;
}
?>

<?php include '../../layout/header.php'; ?>
<?php include '../../layout/sidebar.php'; ?>

<div class="content p-4">
    <h4>Edit Produk</h4>

    <div class="card p-4 col-md-6">
        <form method="POST">

            <div class="mb-3">
                <label>Kode Produk</label>
                <input type="text" class="form-control"
                       value="<?= $data['kode_produk']; ?>" readonly>
            </div>

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk"
                       value="<?= $data['nama_produk']; ?>"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control" required>
                    <?php
                    $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                    while ($k = mysqli_fetch_assoc($kategori)) {
                        $selected = ($data['kategori_id'] == $k['id']) ? 'selected' : '';
                        echo "<option value='$k[id]' $selected>$k[kategori]</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Harga Beli</label>
                <input type="number" name="harga_beli"
                       value="<?= $data['harga_beli']; ?>"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual"
                       value="<?= $data['harga_jual']; ?>"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok"
                       value="<?= $data['stok']; ?>"
                       class="form-control" required>
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                Update
            </button>

            <a href="produk.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>