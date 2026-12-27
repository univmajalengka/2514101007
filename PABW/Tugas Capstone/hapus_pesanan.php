
<?php

include 'include/koneksi.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID pesanan tidak valid.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM pemesanan WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: data_pesanan.php?status=dihapus");
        exit;
    }

    echo "Data pesanan tidak ditemukan.";

} else {

    echo "Gagal menghapus data: " . mysqli_error($koneksi);

}

mysqli_stmt_close($stmt);
?>
