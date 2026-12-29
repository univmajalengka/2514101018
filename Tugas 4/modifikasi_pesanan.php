<?php
include 'koneksi.php';
include 'header.php';

$query = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
?>

<div class="table-container">
    <h2>Daftar Pesanan</h2>

    <?php if (isset($_GET['status'])) : ?>
        <?php if ($_GET['status'] === 'updated') : ?>
            <div class="alert alert-success">Data pesanan berhasil diperbarui!</div>
        <?php elseif ($_GET['status'] === 'deleted') : ?>
            <div class="alert alert-success">Data pesanan berhasil dihapus!</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Phone</th>
                    <th>Jumlah Peserta</th>
                    <th>Jumlah Hari</th>
                    <th>Akomodasi</th>
                    <th>Transportasi</th>
                    <th>Service/Makanan</th>
                    <th>Harga Paket</th>
                    <th>Total Tagihan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0) : ?>
                    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama']); ?></td>
                            <td><?= htmlspecialchars($row['phone']); ?></td>
                            <td><?= intval($row['jumlah_peserta']); ?></td>
                            <td><?= intval($row['jumlah_hari']); ?></td>
                            <td><?= htmlspecialchars($row['penginapan']); ?></td>
                            <td><?= htmlspecialchars($row['transportasi']); ?></td>
                            <td><?= htmlspecialchars($row['makanan']); ?></td>
                            <td><?= number_format($row['harga_paket'], 0, '.', ','); ?></td>
                            <td><?= number_format($row['total_tagihan'], 0, '.', ','); ?></td>
                            <td class="aksi-cell">
                                <a href="edit_pesanan.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="hapus_pesanan.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin akan hapus?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="10" style="text-align:center;">Belum ada data pesanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
