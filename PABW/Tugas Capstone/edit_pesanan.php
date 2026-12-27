
<?php
include 'include/koneksi.php';

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("ID pesanan tidak valid.");
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare($koneksi, "
    SELECT * FROM pemesanan WHERE id = ?
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pesanan tidak ditemukan.");
}

$paket_query = mysqli_query(
    $koneksi,
    "SELECT * FROM paket_wisata ORDER BY nama_paket ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - Explore Majalengka</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .edit-section {
            background: #f3f8f5;
            padding: 60px 20px;
            min-height: 650px;
        }

        .edit-container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        .edit-container h1 {
            text-align: center;
            color: #155b40;
        }

        .edit-container p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .edit-container form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .edit-container label {
            font-weight: bold;
            margin-top: 12px;
        }

        .edit-container input,
        .edit-container select,
        .edit-container textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .update-btn {
            background: #21865b;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 7px;
            margin-top: 20px;
            cursor: pointer;
            font-size: 16px;
        }

        .back-btn {
            text-align: center;
            color: #21865b;
            text-decoration: none;
            margin-top: 12px;
        }
    </style>
</head>

<body>

<header>
    <nav class="navbar">
        <h2>Explore<span>Majalengka.</span></h2>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="index.php#wisata">Paket Wisata</a></li>
            <li><a href="pemesanan.php">Pemesanan</a></li>
            <li><a href="data_pesanan.php">Data Pesanan</a></li>
        </ul>
    </nav>
</header>

<section class="edit-section">

    <div class="edit-container">

        <h1>Edit Pemesanan</h1>

        <p>Silakan ubah data pemesanan Anda.</p>

        <form action="update_pesanan.php" method="POST">

            <input type="hidden" name="id"
                   value="<?php echo $id; ?>">

            <label>Nama Pemesan</label>

            <input type="text"
                   name="nama_pemesan"
                   value="<?php echo e($data['nama_pemesan']); ?>"
                   required>

            <label>Nomor HP</label>

            <input type="tel"
                   name="no_hp"
                   value="<?php echo e($data['no_hp']); ?>"
                   required>

            <label>Pilih Paket Wisata</label>

            <select name="paket_id" required>

                <?php while ($paket = mysqli_fetch_assoc($paket_query)): ?>

                    <option value="<?php echo (int)$paket['id']; ?>"
                        <?php echo ($data['paket_id'] == $paket['id']) ? 'selected' : ''; ?>>

                        <?php echo e($paket['nama_paket']); ?>

                    </option>

                <?php endwhile; ?>

            </select>

            <label>Tanggal Perjalanan</label>

            <input type="date"
                   name="tanggal"
                   value="<?php echo e($data['tanggal']); ?>"
                   required>

            <label>Jumlah Peserta</label>

            <input type="number"
                   name="jumlah_peserta"
                   min="1"
                   max="100"
                   value="<?php echo (int)$data['jumlah_peserta']; ?>"
                   required>

            <label>Catatan Tambahan</label>

            <textarea name="catatan"
                      rows="4"><?php echo e($data['catatan']); ?></textarea>

            <button type="submit" class="update-btn">
                Simpan Perubahan
            </button>

            <a href="data_pesanan.php" class="back-btn">
                Kembali ke Data Pesanan
            </a>

        </form>

    </div>

</section>

<footer>
    <h3>Explore Majalengka</h3>
    <p>Jelajahi keindahan wisata Kabupaten Majalengka.</p>
    <p>&copy; 2026 Explore Majalengka.</p>
</footer>

</body>
</html>
