<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru</title>
</head>
<body>
    <header>
        <h3>Formulir Pendaftaran Siswa Baru</h3>
    </header>

    <!-- Menampilkan notifikasi status jika ada parameter status di URL -->
    <?php if (isset($_GET['status'])): ?>
        <p style="color: <?= $_GET['status'] === 'sukses' ? 'green' : 'red'; ?>;">
            <strong>
                <?= $_GET['status'] === 'sukses' 
                    ? 'Pendaftaran siswa baru berhasil!' 
                    : 'Pendaftaran gagal! Silakan periksa kembali data Anda.'; ?>
            </strong>
        </p>
    <?php endif; ?>

    <!-- Best Practice: Nama file action sesuai persis (case-sensitive) dengan file proses -->
    <form action="proses-pendaftaran-2.php" method="POST">
        <fieldset>
            <p>
                <label for="nama">Nama: </label>
                <input type="text" id="nama" name="nama" placeholder="Nama lengkap" required />
            </p>
            <p>
                <label for="alamat">Alamat: </label>
                <textarea id="alamat" name="alamat" required></textarea>
            </p>
            <p>
                <label>Jenis Kelamin: </label>
                <label><input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="perempuan" required> Perempuan</label>
            </p>
            <p>
                <label for="agama">Agama: </label>
                <select id="agama" name="agama" required>
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Katolik">Katolik</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Konghucu">Konghucu</option>
                </select>
            </p>
            <p>
                <label for="sekolah_asal">Sekolah Asal: </label>
                <!-- Best Practice: Atribut name diseragamkan dengan variabel POST di file proses -->
                <input type="text" id="sekolah_asal" name="sekolah_asal" placeholder="Nama sekolah asal" required />
            </p>
            <p>
                <input type="submit" value="Daftar" name="daftar" />
            </p>
        </fieldset>
    </form>
</body>
</html>