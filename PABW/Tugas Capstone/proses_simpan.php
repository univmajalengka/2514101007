
<?php

include 'include/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: pemesanan.php");
    exit;
}

$nama = trim($_POST['nama_pemesan'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$paket_id = (int)($_POST['paket_id'] ?? 0);
$tanggal = $_POST['tanggal'] ?? '';
$jumlah = (int)($_POST['jumlah_peserta'] ?? 0);
$catatan = trim($_POST['catatan'] ?? '');

if (
    $nama === '' ||
    $no_hp === '' ||
    $paket_id <= 0 ||
    $jumlah < 1 ||
    $jumlah > 100
) {
    die("Data pemesanan tidak valid. Silakan kembali dan periksa formulir.");
}

// Validasi tanggal
$date = DateTime::createFromFormat('Y-m-d', $tanggal);

if (
    !$date ||
    $date->format('Y-m-d') !== $tanggal ||
    $tanggal < date('Y-m-d')
) {
    die("Tanggal perjalanan tidak valid.");
}

// Pastikan paket wisata tersedia
$cek = mysqli_prepare(
    $koneksi,
    "SELECT id FROM paket_wisata WHERE id = ?"
);

mysqli_stmt_bind_param($cek, "i", $paket_id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) === 0) {
    die("Paket wisata tidak ditemukan.");
}

mysqli_stmt_close($cek);

// Simpan pemesanan
$sql = "INSERT INTO pemesanan
        (nama_pemesan, no_hp, paket_id, tanggal, jumlah_peserta, catatan)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssisis",
    $nama,
    $no_hp,
    $paket_id,
    $tanggal,
    $jumlah,
    $catatan
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data_pesanan.php?status=berhasil");
    exit;
} else {
    echo "Gagal menyimpan pemesanan: " .
         htmlspecialchars(mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
?>
