
<?php

// Konfigurasi database
$server = "localhost";
$user = "root";
$password = "12345";
$nama_database = "pendaftaran_siswa";

// Menghubungkan PHP dengan MySQL
$db = mysqli_connect(
    $server,
    $user,
    $password,
    $nama_database
);

// Memeriksa koneksi database
if (!$db) {
    die("Gagal terhubung dengan database: "
        . mysqli_connect_error());
}

// Mengatur karakter database
mysqli_set_charset($db, "utf8mb4");

?>
