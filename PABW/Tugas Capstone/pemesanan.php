
<?php
include 'include/koneksi.php';

// Mengambil data paket wisata
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM paket_wisata ORDER BY nama_paket ASC"
);

// Mengambil ID paket dari halaman utama
$paket_terpilih = isset($_GET['paket_id'])
    ? (int) $_GET['paket_id']
    : 0;

// Memastikan paket tersedia
$cek_paket = mysqli_query(
    $koneksi,
    "SELECT id FROM paket_wisata WHERE id = $paket_terpilih"
);

if ($paket_terpilih > 0 && mysqli_num_rows($cek_paket) == 0) {
    $paket_terpilih = 0;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pemesanan Wisata - Explore Majalengka</title>

    <link rel="stylesheet" href="style.css">

<style>
/* DESAIN FORM PEMESANAN */

.form-section {
    background: #f3f8f5 !important;
    padding: 70px 20px !important;
    min-height: 650px;
}

.form-container {
    width: 100% !important;
    max-width: 650px !important;
    margin: 0 auto !important;
    padding: 40px !important;
    background: #ffffff !important;
    border-radius: 15px !important;
    box-shadow: 0 5px 25px rgba(0,0,0,0.08) !important;
}

.form-container h1 {
    text-align: center !important;
    color: #155b40 !important;
    font-size: 32px !important;
    margin-bottom: 10px !important;
}

.form-container > p {
    text-align: center !important;
    color: #777 !important;
    margin-bottom: 30px !important;
}

.form-container form {
    display: flex !important;
    flex-direction: column !important;
    gap: 10px !important;
}

.form-container label {
    display: block !important;
    font-weight: bold !important;
    color: #333 !important;
    margin-top: 12px !important;
}

.form-container input,
.form-container select,
.form-container textarea {
    display: block !important;
    width: 100% !important;
    padding: 13px 15px !important;
    border: 1px solid #ddd !important;
    border-radius: 7px !important;
    font-size: 15px !important;
    background: white !important;
}

.form-container textarea {
    min-height: 110px !important;
    resize: vertical;
}

.form-container .submit-btn {
    width: 100% !important;
    padding: 15px !important;
    margin-top: 20px !important;
    background: #21865b !important;
    color: white !important;
    border: none !important;
    border-radius: 7px !important;
    font-size: 16px !important;
    font-weight: bold !important;
    cursor: pointer;
}

.form-container .back-btn {
    display: block !important;
    text-align: center !important;
    margin-top: 15px !important;
    color: #21865b !important;
    text-decoration: none !important;
}

@media (max-width: 600px) {
    .form-container {
        padding: 25px 18px !important;
    }

    .form-container h1 {
        font-size: 25px !important;
    }
}
</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<header>

    <nav class="navbar">

        <h2>
            Explore<span>Majalengka.</span>
        </h2>

        <ul>
            <li>
                <a href="index.php">Beranda</a>
            </li>

            <li>
                <a href="index.php#wisata">Paket Wisata</a>
            </li>

            <li>
                <a href="pemesanan.php">Pemesanan</a>
            </li>

            <li>
                <a href="data_pesanan.php">Data Pesanan</a>
            </li>
        </ul>

    </nav>

</header>


<!-- ================= FORM PEMESANAN ================= -->

<section class="form-section">

    <div class="form-container">

        <h1>Form Pemesanan Wisata</h1>

        <p>
            Silakan isi data pemesanan paket wisata Anda
            dengan lengkap dan benar.
        </p>


        <form action="proses_simpan.php" method="POST">

            <!-- NAMA PEMESAN -->

            <label for="nama_pemesan">
                Nama Pemesan
            </label>

            <input
                type="text"
                id="nama_pemesan"
                name="nama_pemesan"
                placeholder="Masukkan nama lengkap"
                maxlength="100"
                required
            >


            <!-- NOMOR HP -->

            <label for="no_hp">
                Nomor HP
            </label>

            <input
                type="tel"
                id="no_hp"
                name="no_hp"
                placeholder="Contoh: 081234567890"
                maxlength="20"
                required
            >


            <!-- PILIH PAKET WISATA -->

            <label for="paket_id">
                Pilih Paket Wisata
            </label>

            <select
                id="paket_id"
                name="paket_id"
                required
            >

                <option value="">
                    -- Pilih Paket Wisata --
                </option>

                <?php while ($paket = mysqli_fetch_assoc($query)): ?>

                    <option
                        value="<?php echo (int)$paket['id']; ?>"
                        <?php
                        echo (
                            $paket_terpilih == $paket['id']
                        ) ? 'selected' : '';
                        ?>
                    >

                        <?php echo htmlspecialchars(
                            $paket['nama_paket']
                        ); ?>

                        - Rp <?php echo number_format(
                            $paket['harga'],
                            0,
                            ',',
                            '.'
                        ); ?>

                    </option>

                <?php endwhile; ?>

            </select>


            <!-- TANGGAL PERJALANAN -->

            <label for="tanggal">
                Tanggal Perjalanan
            </label>

            <input
                type="date"
                id="tanggal"
                name="tanggal"
                min="<?php echo date('Y-m-d'); ?>"
                required
            >


            <!-- JUMLAH PESERTA -->

            <label for="jumlah_peserta">
                Jumlah Peserta
            </label>

            <input
                type="number"
                id="jumlah_peserta"
                name="jumlah_peserta"
                min="1"
                max="100"
                placeholder="Masukkan jumlah peserta"
                required
            >


            <!-- CATATAN -->

            <label for="catatan">
                Catatan Tambahan
            </label>

            <textarea
                id="catatan"
                name="catatan"
                rows="4"
                placeholder="Tambahkan catatan jika diperlukan"
            ></textarea>


            <!-- TOMBOL KIRIM -->

            <button
                type="submit"
                class="submit-btn"
            >
                Kirim Pemesanan
            </button>


            <!-- KEMBALI -->

            <a
                href="index.php"
                class="back-btn"
            >
                ← Kembali ke Beranda
            </a>

        </form>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <h3>Explore Majalengka</h3>

    <p>
        Jelajahi keindahan wisata Kabupaten Majalengka.
    </p>

    <p>
        &copy; 2026 Explore Majalengka.
        All Rights Reserved.
    </p>

</footer>


</body>
</html>
