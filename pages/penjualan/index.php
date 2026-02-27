<?php
session_start();
require '../../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../../login.php");
    exit;
}
?>

<?php include '../../layout/header.php'; ?>
<?php include '../../layout/sidebar.php'; ?>

<div class="content p-4">
    <h4>Penjualan Baru</h4>

    <div class="row">
        <!-- FORM PILIH PRODUK -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Produk</label>
                    <select id="select_produk" class="form-control select2">
                        <option value="">-- Cari Produk --</option>
                        <?php
                        $dataProduk = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0");
                        while ($p = mysqli_fetch_assoc($dataProduk)) :
                        ?>
                            <option value="<?= $p['id'] ?>"
                                    data-nama="<?= $p['nama_produk'] ?>"
                                    data-harga="<?= $p['harga_jual'] ?>"
                                    data-stok="<?= $p['stok'] ?>">
                                <?= $p['kode_produk'] ?> - <?= $p['nama_produk'] ?> (Stok: <?= $p['stok'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Harga Jual</label>
                    <input type="text" id="view_harga" class="form-control bg-light" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Beli</label>
                    <input type="number" id="qty_beli" class="form-control" value="1" min="1">
                </div>
                <button type="button" id="btn_tambah" class="btn btn-primary w-100">
                    <i class="fi fi-sr-shopping-cart"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>

        <!-- DAFTAR KERANJANG -->
        <div class="col-md-8">
            <form action="create.php" method="POST">
                <div class="card p-3 shadow-sm border-0">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th width="100">Harga</th>
                                <th width="80">Qty</th>
                                <th>Subtotal</th>
                                <th width="50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart_tbody">
                            <!-- Items inserted here via JS -->
                        </tbody>
                        <tfoot>
                            <tr class="table-light">
                                <th colspan="3" class="text-end">Total Bayar</th>
                                <th colspan="2">
                                    <span id="label_total" class="h5 fw-bold text-primary">Rp 0</span>
                                    <input type="hidden" name="total_bayar" id="input_total" value="0">
                                </th>
                            </tr>
                        </tfoot>
                    </table>

                    <button type="submit" name="bayar" class="btn btn-success w-100 py-2 fw-bold" 
                            id="btn_proses" disabled onclick="return confirm('Proses transaksi sekarang?')">
                        PROSES TRANSAKSI
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- DATA TRANSAKSI -->
    <div class="mt-5">
        <h4>Riwayat Transaksi</h4>
        <div class="card p-3 shadow-sm border-0">
            <table class="table table-bordered table-striped" id="transaksiTable">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th width="150">ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Total</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT transaksi.*, user.username 
                                                FROM transaksi  
                                                JOIN user    ON transaksi.user_id = user.id 
                                                ORDER BY transaksi.id_transaksi DESC");
                    while ($t = mysqli_fetch_assoc($query)) :   
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="badge bg-secondary"><?= $t['id_transaksi']; ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                            <td><?= $t['username']; ?></td>
                            <td class="fw-bold text-primary">Rp <?= number_format($t['total']); ?></td>
                            <td>
                                <a href="detail.php?id=<?= $t['id_transaksi']; ?>" class="btn btn-info btn-sm">Detail</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Init Select2 if not already done globally
        $('#select_produk').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Cari Produk --'
        });

        // Tampilkan harga saat produk dipilih
        $('#select_produk').on('change', function() {
            let harga = $(this).find(':selected').data('harga');
            if (harga) {
                $('#view_harga').val(formatRupiah(harga));
            } else {
                $('#view_harga').val('');
            }
        });

        // Tambah ke keranjang
        $('#btn_tambah').on('click', function() {
            let produkId = $('#select_produk').val();
            let selectedProduk = $('#select_produk option:selected');
            let namaProduk = selectedProduk.data('nama');
            let hargaValue = selectedProduk.data('harga');
            let stokTersedia = selectedProduk.data('stok');
            let qty = parseInt($('#qty_beli').val());

            if (!produkId) {
                alert('Pilih produk dulu!');
                return;
            }

            if (qty > stokTersedia) {
                alert('Stok tidak mencukupi! Stok tersedia: ' + stokTersedia);
                return;
            }

            // Cek jika produk sudah ada di keranjang
            let existingRow = $(`tr[data-id="${produkId}"]`);
            if (existingRow.length > 0) {
                let currentQty = parseInt(existingRow.find('.qty_input').val());
                if (currentQty + qty > stokTersedia) {
                    alert('Gagal menambah! Total di keranjang melebihi stok tersedia.');
                    return;
                }
                updateQty(produkId, currentQty + qty);
            } else {
                let subtotal = hargaValue * qty;
                let html = `
                    <tr data-id="${produkId}">
                        <td>
                            ${namaProduk}
                            <input type="hidden" name="produk_id[]" value="${produkId}">
                        </td>
                        <td>
                            ${formatRupiah(hargaValue)}
                            <input type="hidden" name="harga[]" value="${hargaValue}">
                        </td>
                        <td>
                            <input type="number" name="qty[]" class="form-control qty_input" 
                                   value="${qty}" min="1" max="${stokTersedia}" 
                                   onchange="updateQty('${produkId}', this.value)">
                        </td>
                        <td class="fw-bold">
                            <span class="subtotal_text">${formatRupiah(subtotal)}</span>
                            <input type="hidden" name="subtotal[]" class="subtotal_input" value="${subtotal}">
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">
                                <i class="fi fi-sr-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#cart_tbody').append(html);
            }

            // Reset form
            $('#select_produk').val('').trigger('change');
            $('#qty_beli').val(1);
            calculateTotal();
        });
    });

    function updateQty(id, val) {
        let row = $(`tr[data-id="${id}"]`);
        let qtyInput = row.find('.qty_input');
        let maxStok = parseInt(qtyInput.attr('max'));
        val = parseInt(val) || 1;
        
        if (val > maxStok) {
            alert('Stok tidak mencukupi! Stok tersedia: ' + maxStok);
            val = maxStok;
            qtyInput.val(val);
        } else if (val < 1) {
            val = 1;
            qtyInput.val(val);
        }

        let harga = parseInt(row.find('input[name="harga[]"]').val());
        let newSubtotal = harga * val;
        
        row.find('.qty_input').val(val);
        row.find('.subtotal_text').text(formatRupiah(newSubtotal));
        row.find('.subtotal_input').val(newSubtotal);
        calculateTotal();
    }

    function removeRow(btn) {
        $(btn).closest('tr').remove();
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        $('.subtotal_input').each(function() {
            total += parseInt($(this).val());
        });
        $('#label_total').text(formatRupiah(total));
        $('#input_total').val(total);

        // Enable/Disable btn proses
        if (total > 0) {
            $('#btn_proses').prop('disabled', false);
        } else {
            $('#btn_proses').prop('disabled', true);
        }
    }

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }
</script>

<?php include '../../layout/footer.php'; ?>