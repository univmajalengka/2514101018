function hitungHarga() {
    let hargaPaket = 0;

    const penginapan = document.getElementById('penginapan');
    const transportasi = document.getElementById('transportasi');
    const makanan = document.getElementById('makanan');

    if (penginapan && penginapan.checked) hargaPaket += 1000000;
    if (transportasi && transportasi.checked) hargaPaket += 1200000;
    if (makanan && makanan.checked) hargaPaket += 500000;

    const hari = parseInt(document.getElementById('jumlah_hari').value) || 0;
    const peserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;

    document.getElementById('harga_paket').value = hargaPaket;
    document.getElementById('jumlah_tagihan').value = hari * peserta * hargaPaket;
}

function validasiForm() {
    const nama = document.getElementById('nama').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const tanggal = document.getElementById('tanggal_pesan').value.trim();
    const hari = parseInt(document.getElementById('jumlah_hari').value) || 0;
    const peserta = parseInt(document.getElementById('jumlah_peserta').value) || 0;

    const penginapan = document.getElementById('penginapan').checked;
    const transportasi = document.getElementById('transportasi').checked;
    const makanan = document.getElementById('makanan').checked;

    if (!nama || !phone || !tanggal || hari <= 0 || peserta <= 0) {
        alert('Data form pemesanan belum terisi lengkap!');
        return false;
    }

    if (!penginapan && !transportasi && !makanan) {
        alert('Pilih minimal satu pelayanan paket perjalanan!');
        return false;
    }

    hitungHarga();
    return true;
}
