<?php
session_start();
include '../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama_kategori'];
    
    mysqli_query($conn, "UPDATE kategori SET kategori='$nama' WHERE id='$id'");
    header("Location: index.php");
    exit;
}
?>

<?php include '../../layout/header.php'; ?>
<?php include '../../layout/sidebar.php'; ?>

<div class="content">
    <div class="container">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                Edit Kategori
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" 
                               class="form-control"
                               value="<?= $row['kategori'] ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-warning">
                        Update
                    </button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>