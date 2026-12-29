<?php
include 'koneksi.php';
include 'header.php';

$pesan_error = "";
$pesan_sukses = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $nama           = trim($_POST['nama'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $tanggal_pesan  = trim($_POST['tanggal_pesan'] ?? '');
    $jumlah_hari    = intval($_POST['jumlah_hari'] ?? 0);
    $jumlah_peserta = intval($_POST['jumlah_peserta'] ?? 0);

    $penginapan   = isset($_POST['penginapan']) ? 'Y' : 'N';
    $transportasi = isset($_POST['transportasi']) ? 'Y' : 'N';
    $makanan      = isset($_POST['makanan']) ? 'Y' : 'N';

    if (empty($nama) || empty($phone) || empty($tanggal_pesan) || $jumlah_hari <= 0 || $jumlah_peserta <= 0) {
        $pesan_error = "Data form pemesanan belum lengkap. Pastikan semua field terisi dengan benar!";
    } elseif ($penginapan === 'N' && $transportasi === 'N' && $makanan === 'N') {
        $pesan_error = "Pilih minimal satu pelayanan paket perjalanan!";
    } else {
        $harga_paket = 0;
        if ($penginapan === 'Y') $harga_paket += 1000000;
        if ($transportasi === 'Y') $harga_paket += 1200000;
        if ($makanan === 'Y') $harga_paket += 500000;

        $total_tagihan = $jumlah_hari * $jumlah_peserta * $harga_paket;

        $stmt = mysqli_prepare($conn, "INSERT INTO pesanan (nama, phone, tanggal_pesan, jumlah_hari, jumlah_peserta, penginapan, transportasi, makanan, harga_paket, total_tagihan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssiisssii", $nama, $phone, $tanggal_pesan, $jumlah_hari, $jumlah_peserta, $penginapan, $transportasi, $makanan, $harga_paket, $total_tagihan);

        if (mysqli_stmt_execute($stmt)) {
            $pesan_sukses = "Pesanan berhasil disimpan! Silakan cek di menu Modifikasi Pesanan.";
        } else {
            $pesan_error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<div class="form-container">
    <h2>Form Pemesanan Paket Wisata</h2>

    <?php if (!empty($pesan_error)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($pesan_error); ?></div>
    <?php endif; ?>
    <?php if (!empty($pesan_sukses)) : ?>
        <div class="alert alert-success"><?= htmlspecialchars($pesan_sukses); ?> <a href="modifikasi_pesanan.php">Lihat Daftar Pesanan</a></div>
    <?php endif; ?>

    <form action="pemesanan.php" method="POST" id="formPemesanan" onsubmit="return validasiForm()">
        <div class="form-group">
            <label for="nama">Nama Pemesan:</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap">
        </div>

        <div class="form-group">
            <label for="phone">Nomor HP/Telp:</label>
            <input type="text" id="phone" name="phone" placeholder="Contoh: 081234567890">
        </div>

        <div class="form-group">
            <label for="tanggal_pesan">Tanggal Pesan:</label>
            <input type="date" id="tanggal_pesan" name="tanggal_pesan">
        </div>

        <div class="form-group">
            <label for="jumlah_hari">Waktu Pelaksanaan Perjalanan (Hari):</label>
            <input type="number" id="jumlah_hari" name="jumlah_hari" min="1" placeholder="Contoh: 2">
        </div>

        <div class="form-group">
            <label>Pelayanan Paket Perjalanan:</label>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" id="penginapan" name="penginapan" value="1000000" onchange="hitungHarga()">
                    Penginapan (Rp 1.000.000)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" id="transportasi" name="transportasi" value="1200000" onchange="hitungHarga()">
                    Transportasi (Rp 1.200.000)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" id="makanan" name="makanan" value="500000" onchange="hitungHarga()">
                    Servis/Makan (Rp 500.000)
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="jumlah_peserta">Jumlah Peserta:</label>
            <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" placeholder="Contoh: 2">
        </div>

        <div class="form-group">
            <label for="harga_paket">Harga Paket Perjalanan (Rp):</label>
            <input type="number" id="harga_paket" name="harga_paket" readonly placeholder="0">
        </div>

        <div class="form-group">
            <label for="jumlah_tagihan">Jumlah Tagihan (Rp):</label>
            <input type="number" id="jumlah_tagihan" name="jumlah_tagihan" readonly placeholder="0">
        </div>

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-primary" onclick="hitungHarga()">Hitung</button>
            <button type="reset" class="btn btn-danger">Reset</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
