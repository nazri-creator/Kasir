<?php 
session_start();
require '../../config/database.php';

if(!isset($_SESSION['login'])) {
    header('Location: ../../index.php');
    exit;
}

if (isset($_POST['bayar'])) {

    $user_id = $_SESSION['id'] ?? $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        echo "<script>alert('Sesi habis, silahkan login kembali.'); window.location='../../index.php';</script>";
        exit;
    }

    $id_transaksi = date ('YmdHis');
    $tanggal = date('Y-m-d H:i:s');

    $total = 0;
    $produk_ids = $_POST['produk_id'];
    $qtys       = $_POST['qty'];
    $hargas     = $_POST['harga'];

    for ($i = 0; $i < count($produk_ids); $i++) {
        $total += $hargas[$i] * $qtys[$i];
    }

    mysqli_begin_transaction($conn);

    try {

        mysqli_query($conn, "INSERT INTO transaksi 
        (id_transaksi, tanggal, user_id, total) 
        VALUES ('$id_transaksi','$tanggal','$user_id','$total')");

        $produk_ids = $_POST['produk_id'];
        $qtys       = $_POST['qty'];
        $hargas     = $_POST['harga'];

        for ($i = 0; $i < count($produk_ids); $i++) {

            $p_id = $produk_ids[$i];
            $qty  = $qtys[$i];
            $hrg  = $hargas[$i];
            $sub  = $hrg * $qty;

            mysqli_query($conn, "INSERT INTO transaksi_detail 
            (transaksi_id, produk_id, harga, qty, subtotal) 
            VALUES ('$id_transaksi', '$p_id', '$hrg', '$qty', '$sub')");

            mysqli_query($conn, "UPDATE produk 
            SET stok = stok - $qty 
            WHERE id = '$p_id'");
        }

        mysqli_commit($conn);
        echo "<script>alert('Transaksi Berhasil'); window.location='index.php';</script>";
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "<script>alert('Terjadi Kesalahan: " . $e->getMessage() . "'); window.location='index.php';</script>";
    }
}else {
    header("Locatoin: index.php");
}
?>