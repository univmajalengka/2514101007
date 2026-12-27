
<?php

include 'include/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Permintaan tidak valid.");
}

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama_pemesan'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$paket_id = (int)($_POST['paket_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jumlah = (int)($_POST['jumlah_peserta'] ?? 0);
$catatan = trim($_POST['catatan'] ?? '');

if (
    $id <= 0 ||
    $nama === '' ||
    $no_hp === '' ||
    $paket_id <= 0 ||
    $tanggal === '' ||
    $jumlah < 1 ||
    $jumlah > 100
) {
    die("Data pemesanan belum lengkap atau tidak valid.");
}

$cek = mysqli_prepare(
    $koneksi,
    "SELECT id FROM paket_wisata WHERE id = ?"
);

mysqli_stmt_bind_param($cek, "i", $paket_id);
mysqli_stmt_execute($cek);

if (mysqli_stmt_get_result($cek)->num_rows === 0) {
    die("Paket wisata tidak ditemukan.");
}

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE pemesanan SET
        nama_pemesan = ?,
        no_hp = ?,
        paket_id = ?,
        tanggal = ?,
        jumlah_peserta = ?,
        catatan = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssisisi",
    $nama,
    $no_hp,
    $paket_id,
    $tanggal,
    $jumlah,
    $catatan,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_pesanan.php?status=diubah");
    exit;
}

echo "Gagal memperbarui pesanan: " . mysqli_error($koneksi);

?>
