
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'include/koneksi.php';

// Mengambil data paket wisata dari database
$query = mysqli_query($koneksi, "SELECT * FROM paket_wisata ORDER BY id DESC");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Explore Majalengka</title>

    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>

<body>

<!-- NAVBAR -->
<header>
    <nav class="navbar">

        <h2>Explore<span>Majalengka.</span></h2>

        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="#wisata">Paket Wisata</a></li>
            <li><a href="pemesanan.php">Pemesanan</a></li>
            <li><a href="data_pesanan.php">Data Pesanan</a></li>
        </ul>

    </nav>
</header>


<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <p>SELAMAT DATANG DI MAJALENGKA</p>

        <h1>
            Jelajahi Keindahan
            <br>
            Wisata Majalengka
        </h1>

        <p>
            Temukan berbagai paket wisata menarik,
            nikmati keindahan alam, dan pengalaman
            wisata di Kabupaten Majalengka.
        </p>

        <a href="#wisata" class="btn">
            Jelajahi Wisata
        </a>

    </div>

</section>


<!-- DAFTAR PAKET WISATA -->
<section class="wisata" id="wisata">

    <div class="section-title">

        <p>DESTINASI PILIHAN</p>

        <h2>Paket Wisata Majalengka</h2>

        <p>
            Pilih paket wisata favoritmu dan
            nikmati keindahan Majalengka.
        </p>

    </div>


    <div class="wisata-container">

        <?php if (mysqli_num_rows($query) > 0): ?>

            <?php while ($wisata = mysqli_fetch_assoc($query)): ?>

                <div class="card">

                    <img src="assets/images/<?php echo $wisata['gambar']; ?>">"
                        alt="<?php echo e($wisata['nama_paket']); ?>"
                    >

                    <div class="card-content">

                        <h3>
                            <?php echo e($wisata['nama_paket']); ?>
                        </h3>

                        <p>
                            <?php echo e($wisata['deskripsi']); ?>
                        </p>

                        <h4>
                            Rp <?php echo number_format(
                                $wisata['harga'],
                                0,
                                ',',
                                '.'
                            ); ?>
                        </h4>

                       
<?php
$kataKunci = $wisata['nama_paket'] . ' Majalengka';

$youtube = 'https://www.youtube.com/results?search_query=' . urlencode($kataKunci);
?>

<a
    href="<?php echo htmlspecialchars($youtube, ENT_QUOTES, 'UTF-8'); ?>"
    target="_blank"
    rel="noopener noreferrer"
    class="youtube-btn"
>
    Video Promosi
</a>


                        <a
                            href="pemesanan.php?paket_id=<?php echo (int)$wisata['id']; ?>"
                            class="detail-btn"
                        >
                            Pesan Sekarang →
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Belum ada paket wisata yang tersedia.</p>

        <?php endif; ?>

    </div>

</section>




<!-- TENTANG -->
<section class="tentang" id="tentang">

    <h2>Tentang Explore Majalengka</h2>

    <p>
        Explore Majalengka merupakan aplikasi
        berbasis web yang menyediakan informasi
        paket wisata dan layanan pemesanan wisata
        di Kabupaten Majalengka.

        Pengunjung dapat melihat destinasi wisata,
        informasi paket, video promosi, serta
        melakukan pemesanan secara online.
    </p>

</section>


<!-- FOOTER -->
<footer id="kontak">

    <h3>Explore Majalengka</h3>

    <p>
        Jelajahi keindahan wisata
        Kabupaten Majalengka.
    </p>

    <p>
        &copy; 2026 Explore Majalengka.
        All Rights Reserved.
    </p>

</footer>


<script src="script.js"></script>

</body>
</html>
