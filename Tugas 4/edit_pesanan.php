<?php
include 'koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: modifikasi_pesanan.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $nama           = trim($_POST['nama'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $tanggal_pesan  = trim($_POST['tanggal_pesan'] ?? '');
    $jumlah_hari    = intval($_POST['jumlah_hari'] ?? 0);
    $jumlah_peserta = intval($_POST['jumlah_peserta'] ?? 0);

    $penginapan   = isset($_POST['penginapan']) ? 'Y' : 'N';
    $transportasi = isset($_POST['transportasi']) ? 'Y' : 'N';
    $makanan      = isset($_POST['makanan']) ? 'Y' : 'N';

    $harga_paket = 0;
    if ($penginapan === 'Y') $harga_paket += 1000000;
    if ($transportasi === 'Y') $harga_paket += 1200000;
    if ($makanan === 'Y') $harga_paket += 500000;

    $total_tagihan = $jumlah_hari * $jumlah_peserta * $harga_paket;

    $stmt = mysqli_prepare($conn, "UPDATE pesanan SET nama=?, phone=?, tanggal_pesan=?, jumlah_hari=?, jumlah_peserta=?, penginapan=?, transportasi=?, makanan=?, harga_paket=?, total_tagihan=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssiisssiii", $nama, $phone, $tanggal_pesan, $jumlah_hari, $jumlah_peserta, $penginapan, $transportasi, $makanan, $harga_paket, $total_tagihan, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: modifikasi_pesanan.php?status=updated");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = $id");
$data = mysqli_fetch_assoc($result);
if (!$data) {
    header("Location: modifikasi_pesanan.php");
    exit;
}

include 'header.php';
?>

<div class="form-container">
    <h2>Edit Form Pemesanan Paket Wisata</h2>

    <form action="edit_pesanan.php?id=<?= $data['id']; ?>" method="POST" id="formPemesanan" onsubmit="return validasiForm()">
        <div class="form-group">
            <label for="nama">Nama Pemesan:</label>
            <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']); ?>">
        </div>

        <div class="form-group">
            <label for="phone">Nomor HP/Telp:</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($data['phone']); ?>">
        </div>

        <div class="form-group">
            <label for="tanggal_pesan">Tanggal Pesan:</label>
            <input type="date" id="tanggal_pesan" name="tanggal_pesan" value="<?= htmlspecialchars($data['tanggal_pesan']); ?>">
        </div>

        <div class="form-group">
            <label for="jumlah_hari">Waktu Pelaksanaan Perjalanan (Hari):</label>
            <input type="number" id="jumlah_hari" name="jumlah_hari" min="1" value="<?= intval($data['jumlah_hari']); ?>">
        </div>

        <div class="form-group">
            <label>Pelayanan Paket Perjalanan:</label>
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" id="penginapan" name="penginapan" value="1000000" <?= $data['penginapan'] === 'Y' ? 'checked' : ''; ?> onchange="hitungHarga()">
                    Penginapan (Rp 1.000.000)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" id="transportasi" name="transportasi" value="1200000" <?= $data['transportasi'] === 'Y' ? 'checked' : ''; ?> onchange="hitungHarga()">
                    Transportasi (Rp 1.200.000)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" id="makanan" name="makanan" value="500000" <?= $data['makanan'] === 'Y' ? 'checked' : ''; ?> onchange="hitungHarga()">
                    Servis/Makan (Rp 500.000)
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="jumlah_peserta">Jumlah Peserta:</label>
            <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" value="<?= intval($data['jumlah_peserta']); ?>">
        </div>

        <div class="form-group">
            <label for="harga_paket">Harga Paket Perjalanan (Rp):</label>
            <input type="number" id="harga_paket" name="harga_paket" readonly value="<?= $data['harga_paket']; ?>">
        </div>

        <div class="form-group">
            <label for="jumlah_tagihan">Jumlah Tagihan (Rp):</label>
            <input type="number" id="jumlah_tagihan" name="jumlah_tagihan" readonly value="<?= $data['total_tagihan']; ?>">
        </div>

        <div class="form-actions">
            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
            <button type="button" class="btn btn-primary" onclick="hitungHarga()">Hitung</button>
            <a href="modifikasi_pesanan.php" class="btn btn-danger">Batal</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
