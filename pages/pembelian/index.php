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
    <h4>Pembelian Baru</h4>

    <div class="row">
        <!-- FORM INPUT PRODUK -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">
                <!-- Toggle Mode -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Mode Input</label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="mode_input" id="mode_lama" value="lama" checked>
                        <label class="btn btn-outline-primary" for="mode_lama">Produk Lama</label>

                        <input type="radio" class="btn-check" name="mode_input" id="mode_baru" value="baru">
                        <label class="btn btn-outline-success" for="mode_baru">Produk Baru</label>
                    </div>
                </div>

                <!-- Mode Produk Lama -->
                <div id="form_produk_lama">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Produk</label>
                        <select id="select_produk" class="form-control select2">
                            <option value="">-- Cari Produk --</option>
                            <?php
                            $dataProduk = mysqli_query($conn, "SELECT * FROM produk");
                            while ($p = mysqli_fetch_assoc($dataProduk)) :
                            ?>
                                <option value="<?= $p['id'] ?>"
                                        data-nama="<?= $p['nama_produk'] ?>"
                                        data-harga-beli="<?= $p['harga_beli'] ?>"
                                    data-harga-jual="<?= $p['harga_jual'] ?>"
                                    data-stok="<?= $p['stok'] ?>">
                                    <?= $p['kode_produk'] ?> - <?= $p['nama_produk'] ?> (Stok: <?= $p['stok'] ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Beli</label>
                        <input type="number" id="input_harga_beli_lama" class="form-control" placeholder="0" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Jual Baru (Opsional)</label>
                        <input type="number" id="input_harga_jual_lama" class="form-control" placeholder="Kosongkan jika tidak berubah" min="0">
                    </div>
                </div>

                <!-- Mode Produk Baru -->
                <div id="form_produk_baru" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" id="input_nama_baru" class="form-control" placeholder="Nama produk baru">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <select id="input_kategori_baru" class="form-control">
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $kategori = mysqli_query($conn, "SELECT * FROM kategori");
                            while ($k = mysqli_fetch_assoc($kategori)) :
                            ?>
                                <option value="<?= $k['id'] ?>"><?= $k['kategori'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Beli</label>
                        <input type="number" id="input_harga_beli_baru" class="form-control" placeholder="0" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Jual</label>
                        <input type="number" id="input_harga_jual_baru" class="form-control" placeholder="0" min="0">
                    </div>
                </div>

                <!-- Shared: Jumlah -->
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
                                <th width="120">Harga Beli</th>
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

                    <button type="submit" name="proses_beli" class="btn btn-success w-100 py-2 fw-bold mt-3" 
                            id="btn_proses" disabled onclick="return confirm('Proses pembelian sekarang?')">
                        PROSES PEMBELIAN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RIWAYAT PEMBELIAN -->
    <div class="mt-5">
        <h4>Riwayat Pembelian</h4>
        <div class="card p-3 shadow-sm border-0">
            <table class="table table-bordered table-striped" id="pembelianTable">
                <thead class="table-dark">
                    <tr>
                        <th width="50">No</th>
                        <th width="150">ID Pembelian</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th>Total</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT pembelian.*, user.username 
                                                FROM pembelian 
                                                JOIN user ON pembelian.user_id = user.id 
                                                ORDER BY pembelian.id DESC");
                    while ($t = mysqli_fetch_assoc($query)) :
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="badge bg-secondary"><?= $t['id']; ?></span></td>
                            <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                            <td><?= $t['username']; ?></td>
                            <td class="fw-bold text-primary">Rp <?= number_format($t['total']); ?></td>
                            <td>
                                <a href="detail.php?id=<?= $t['id']; ?>" class="btn btn-info btn-sm">Detail</a>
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
        // Init Select2
        $('#select_produk').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Cari Produk --'
        });

        // Toggle mode
        $('input[name="mode_input"]').on('change', function() {
            if ($(this).val() === 'lama') {
                $('#form_produk_lama').show();
                $('#form_produk_baru').hide();
            } else {
                $('#form_produk_lama').hide();
                $('#form_produk_baru').show();
            }
        });

        // Tampilkan harga beli & jual saat produk lama dipilih
        $('#select_produk').on('change', function() {
            let selected = $(this).find(':selected');
            let hargaBeli = selected.data('harga-beli');
            let hargaJual = selected.data('harga-jual'); // We need to add this data attribute in PHP
            
            if (hargaBeli) {
                $('#input_harga_beli_lama').val(hargaBeli);
            } else {
                $('#input_harga_beli_lama').val('');
            }
            // Clear harga jual baru by default
            $('#input_harga_jual_lama').val('');
        });

        // Tambah ke keranjang
        $('#btn_tambah').on('click', function() {
            let mode = $('input[name="mode_input"]:checked').val();
            let qty = parseInt($('#qty_beli').val());

            if (qty < 1 || isNaN(qty)) {
                alert('Jumlah beli harus minimal 1!');
                return;
            }

            if (mode === 'lama') {
                tambahProdukLama(qty);
            } else {
                tambahProdukBaru(qty);
            }
        });
    });

    let cartCounter = 0;

    function tambahProdukLama(qty) {
        let produkId = $('#select_produk').val();
        let selectedProduk = $('#select_produk option:selected');
        let namaProduk = selectedProduk.data('nama');
        let hargaBeli = parseInt($('#input_harga_beli_lama').val()) || 0;
        let hargaJual = parseInt($('#input_harga_jual_lama').val()) || 0;

        if (!produkId) {
            alert('Pilih produk dulu!');
            return;
        }

        if (hargaBeli <= 0) {
            alert('Harga beli harus lebih dari 0!');
            return;
        }

        // Cek jika produk sudah ada di keranjang
        let existingRow = $(`tr[data-id="${produkId}"]`);
        if (existingRow.length > 0) {
            // Jika sudah ada, kita update qty dan harganya dengan input terbaru
            let currentQty = parseInt(existingRow.find('.qty_input').val());
            let newQty = currentQty + qty;
            
            existingRow.find('input[name="harga_beli[]"]').val(hargaBeli);
            existingRow.find('input[name="harga_jual[]"]').val(hargaJual);
            existingRow.find('.harga_beli_text').text(formatRupiah(hargaBeli));
            
            updateQty(produkId, newQty);
        } else {
            let subtotal = hargaBeli * qty;
            let html = `
                <tr data-id="${produkId}">
                    <td>
                        ${namaProduk}
                        <input type="hidden" name="produk_id[]" value="${produkId}">
                        <input type="hidden" name="is_new[]" value="0">
                        <input type="hidden" name="nama_produk[]" value="">
                        <input type="hidden" name="kategori_id[]" value="">
                        <input type="hidden" name="harga_jual[]" value="${hargaJual}">
                    </td>
                    <td>
                        <span class="harga_beli_text">${formatRupiah(hargaBeli)}</span>
                        <input type="hidden" name="harga_beli[]" value="${hargaBeli}">
                    </td>
                    <td>
                        <input type="number" name="qty[]" class="form-control qty_input" 
                               value="${qty}" min="1"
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
        $('#input_harga_beli_lama').val('');
        $('#input_harga_jual_lama').val('');
        calculateTotal();
    }

    function tambahProdukBaru(qty) {
        let namaProduk = $('#input_nama_baru').val().trim();
        let kategoriId = $('#input_kategori_baru').val();
        let hargaBeli = parseInt($('#input_harga_beli_baru').val()) || 0;
        let hargaJual = parseInt($('#input_harga_jual_baru').val()) || 0;

        if (!namaProduk) {
            alert('Nama produk harus diisi!');
            return;
        }
        if (!kategoriId) {
            alert('Kategori harus dipilih!');
            return;
        }
        if (hargaBeli <= 0) {
            alert('Harga beli harus lebih dari 0!');
            return;
        }
        if (hargaJual <= 0) {
            alert('Harga jual harus lebih dari 0!');
            return;
        }

        cartCounter++;
        let tempId = 'new_' + cartCounter;
        let subtotal = hargaBeli * qty;
        let kategoriText = $('#input_kategori_baru option:selected').text();

        let html = `
            <tr data-id="${tempId}">
                <td>
                    ${namaProduk} <span class="badge bg-success">Baru</span>
                    <input type="hidden" name="produk_id[]" value="0">
                    <input type="hidden" name="is_new[]" value="1">
                    <input type="hidden" name="nama_produk[]" value="${namaProduk}">
                    <input type="hidden" name="kategori_id[]" value="${kategoriId}">
                    <input type="hidden" name="harga_jual[]" value="${hargaJual}">
                </td>
                <td>
                    ${formatRupiah(hargaBeli)}
                    <input type="hidden" name="harga_beli[]" value="${hargaBeli}">
                </td>
                <td>
                    <input type="number" name="qty[]" class="form-control qty_input" 
                           value="${qty}" min="1"
                           onchange="updateQty('${tempId}', this.value)">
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

        // Reset form produk baru
        $('#input_nama_baru').val('');
        $('#input_kategori_baru').val('');
        $('#input_harga_beli_baru').val('');
        $('#input_harga_jual_baru').val('');
        $('#qty_beli').val(1);
        calculateTotal();
    }

    function updateQty(id, val) {
        let row = $(`tr[data-id="${id}"]`);
        val = parseInt(val) || 1;
        
        if (val < 1) {
            val = 1;
            row.find('.qty_input').val(val);
        }

        let harga = parseInt(row.find('input[name="harga_beli[]"]').val());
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

        // Enable/disable button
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