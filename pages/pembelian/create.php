<?php
session_start();
require '../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}

if (isset($_POST['proses_beli'])) {
    // Robust User ID Fetch (Fallback)
    $user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? null;

    // Validation: Jika user_id tetap tidak ada, paksa login ulang
    if (!$user_id) {
        echo "<script>alert('Sesi habis, silakan login kembali.'); window.location='../../login.php';</script>";
        exit;
    }

    $id_pembelian = 'PB' . date('YmdHis'); // Custom ID dengan prefix PB
    $tanggal      = date('Y-m-d H:i:s');

    $produk_ids   = $_POST['produk_id'];
    $is_news      = $_POST['is_new'];
    $nama_produks = $_POST['nama_produk'];
    $kategori_ids = $_POST['kategori_id'];
    $harga_juals  = $_POST['harga_jual'];
    $harga_belis  = $_POST['harga_beli'];
    $qtys         = $_POST['qty'];

    // Hitung total di server side
    $total = 0;
    for ($i = 0; $i < count($produk_ids); $i++) {
        $total += $harga_belis[$i] * $qtys[$i];
    }

    // Start Transaction
    mysqli_begin_transaction($conn);

    try {
        // 1. Insert ke tabel pembelian
        $stmt = mysqli_prepare($conn, "INSERT INTO pembelian (id, tanggal, user_id, total) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssii", $id_pembelian, $tanggal, $user_id, $total);
        mysqli_stmt_execute($stmt);

        // 2. Loop setiap item
        for ($i = 0; $i < count($produk_ids); $i++) {
            $qty       = (int) $qtys[$i];
            $hrg_beli  = (int) $harga_belis[$i];
            $sub       = $hrg_beli * $qty;

            if ($is_news[$i] == '1') {
                // === PRODUK BARU ===
                $nama_produk = mysqli_real_escape_string($conn, $nama_produks[$i]);
                $kat_id      = (int) $kategori_ids[$i];
                $hrg_jual    = (int) $harga_juals[$i];
                $kode_produk = date('YmdHis');

                // Cek apakah nama produk sudah ada
                $cek = mysqli_query($conn, "SELECT id FROM produk WHERE nama_produk = '$nama_produk'");
                if (mysqli_num_rows($cek) > 0) {
                    // Produk sudah ada — update stok & harga
                    $existing = mysqli_fetch_assoc($cek);
                    $p_id = $existing['id'];
                    mysqli_query($conn, "UPDATE produk SET stok = stok + $qty, harga_beli = '$hrg_beli', harga_jual = '$hrg_jual' WHERE id = '$p_id'");
                } else {
                    // Insert produk baru
                    mysqli_query($conn, "INSERT INTO produk (kode_produk, nama_produk, kategori_id, harga_beli, harga_jual, stok)
                                         VALUES ('$kode_produk', '$nama_produk', '$kat_id', '$hrg_beli', '$hrg_jual', '$qty')");
                    $p_id = mysqli_insert_id($conn);
                }
            } else {
                // === PRODUK LAMA ===
                $p_id = (int) $produk_ids[$i];
                $hrg_jual_baru = (int) $harga_juals[$i];

                // Update stok & harga beli
                // Update harga jual hanya jika > 0 (diisi di form)
                if ($hrg_jual_baru > 0) {
                    mysqli_query($conn, "UPDATE produk SET stok = stok + $qty, harga_beli = '$hrg_beli', harga_jual = '$hrg_jual_baru' WHERE id = '$p_id'");
                } else {
                    mysqli_query($conn, "UPDATE produk SET stok = stok + $qty, harga_beli = '$hrg_beli' WHERE id = '$p_id'");
                }
            }

            // Insert detail pembelian
            mysqli_query($conn, "INSERT INTO pembelian_detail (pembelian_id, produk_id, harga_beli, qty, subtotal) 
                                 VALUES ('$id_pembelian', '$p_id', '$hrg_beli', '$qty', '$sub')");
        }

        mysqli_commit($conn);
        echo "<script>alert('Pembelian Berhasil!'); window.location='index.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Terjadi kesalahan: " . $e->getMessage() . "'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
}
?>