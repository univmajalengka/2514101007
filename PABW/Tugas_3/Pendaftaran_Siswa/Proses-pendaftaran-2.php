
<?php

include("Koneksi.php");

// Memeriksa apakah formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['daftar'])) {

    // Mengambil data dari formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    // Validasi data
    if (
        $nama == '' ||
        $alamat == '' ||
        $jk == '' ||
        $agama == '' ||
        $sekolah == ''
    ) {
        die("Error: Semua data wajib diisi!");
    }

    // Membuat query menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    if (!$stmt) {
        die("Gagal menyiapkan query: " . mysqli_error($db));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    if (mysqli_stmt_execute($stmt)) {
        echo "Pendaftaran berhasil disimpan!";
    } else {
        echo "Pendaftaran gagal: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);

} else {
    die("Akses dilarang!");
}

?>
