<?php
include 'koneksi.php';
include 'header.php';

$query_paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY id_paket ASC");
?>

<div class="beranda-layout" id="daftar-paket">
    <div class="paket-grid">
        <?php while ($row = mysqli_fetch_assoc($query_paket)) : ?>
            <div class="card">
                <img src="<?= htmlspecialchars($row['gambar_url']); ?>" alt="<?= htmlspecialchars($row['nama_paket']); ?>">
                <div class="card-body">
                    <h3><?= htmlspecialchars($row['nama_paket']); ?></h3>
                    <p><?= htmlspecialchars($row['deskripsi']); ?></p>
                    <a href="pemesanan.php?paket=<?= urlencode($row['nama_paket']); ?>" class="btn btn-primary">Daftar Paket</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <aside class="video-sidebar">
        <div class="video-box">
            <h4>Paket Wisata 1</h4>
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/ScMzIvxBSi4" title="Paket Wisata 1" allowfullscreen></iframe>
            </div>
        </div>
        <div class="video-box">
            <h4>Paket Wisata 2</h4>
            <div class="video-wrapper">
                <iframe src="https://www.youtube.com/embed/ysz5S6PUM-U" title="Paket Wisata 2" allowfullscreen></iframe>
            </div>
        </div>
    </aside>
</div>

<?php include 'footer.php'; ?>
