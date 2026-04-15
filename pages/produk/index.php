    <?php
    session_start();
    include '../../config/database.php';

    if (!isset($_SESSION['login'])) {
        header("Location: ../../login.php");
        exit;
    }

    if(isset($_POST['simpan'])){
        $kode_produk = $_POST['kode_produk'];
        $nama_produk = $_POST['nama_produk'];
        $kategori = $_POST['kategori_id'];
        $harga_beli = $_POST['harga_beli'];
        $harga_jual = $_POST['harga_jual'];
        $stok = $_POST['stok'];
        
        mysqli_query($conn, "INSERT INTO produk (kode_produk, nama_produk, kategori_id, harga_beli, harga_jual, stok) VALUES ('$kode_produk', '$nama_produk', '$kategori', '$harga_beli','$harga_jual', '$stok')");
        header("Location: index.php");
        exit;
    }

    if(isset($_GET['hapus'])){
        $id = $_GET['hapus'];
        mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
        header("Location: index.php");
        exit; 
    }
    ?>

    <?php include '../../layout/header.php'; ?>
    <?php include '../../layout/sidebar.php'; ?>

    <div class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- FORM INPUT -->
                <div class="col-md-4">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            Tambah Produk
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label>Kode Produk</label>
                                    <input type="text" name="kode_produk" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Nama Produk</label>
                                    <input type="text" name="nama_produk" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Kategori</label>
                                    <select name="kategori_id" class="form-control select2" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php
                                        $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                                        while ($k = mysqli_fetch_assoc($kategori)) {
                                            $selected = ($editData['kategori_id'] ?? '') == $k['id'] ? 'selected' : '';
                                            echo "<option value='$k[id]' $selected>$k[kategori]</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Harga Beli</label>
                                    <input type="text" name="harga_beli" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Harga Jual</label>
                                    <input type="text" name="harga_jual" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Stok</label>
                                    <input type="text" name="stok" class="form-control" required>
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
                            Data Produk
                        </div>
                        <div class="card-body">
                            <table id="produkTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="10%">No</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Kategori</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                        <th>Aksi</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $no = 1;
                                        $query = mysqli_query($conn, "SELECT * FROM produk");
                                        $data = mysqli_fetch_all($query, MYSQLI_ASSOC);

                                        foreach($data as $row):
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row ['kode_produk'] ?></td>
                                        <td><?= $row ['nama_produk'] ?></td>
                                        <td><?= $row ['kategori_id'] ?></td>
                                        <td><?= $row ['harga_beli'] ?></td>
                                        <td><?= $row ['harga_jual'] ?></td>
                                        <td><?= $row ['stok'] ?></td>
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